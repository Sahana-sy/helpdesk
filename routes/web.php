<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

function helpdeskState(): array
{
    $path = helpdeskStatePath();
    // Import existing tickets and activity on the first save after upgrading.
    $state = File::exists($path)
        ? json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR)
        : Cache::get('it-centre-helpdesk.state', ['tickets' => [], 'activity' => []]);

    // Include newly added demo tickets while keeping existing assignments and statuses.
    $state['tickets'] = $state['tickets'] + config('helpdesk.tickets');
    ksort($state['tickets']);

    return $state;
}

function helpdeskStatePath(): string
{
    return storage_path('app/private/helpdesk-state.json');
}

function withHelpdeskStateLock(Closure $action)
{
    $locks = Cache::build([
        'driver' => 'file',
        'path' => storage_path('app/private/helpdesk-locks'),
    ]);

    return $locks->lock('it-centre-helpdesk.state.lock', 10)->block(5, $action);
}

function recordHelpdeskActivity(array $state, string $username, string $action): array
{
    $state['activity'][] = [
        'time' => now('Asia/Colombo')->format('Y-m-d H:i:s'),
        'user' => $username,
        'action' => $action,
    ];

    $path = helpdeskStatePath();
    File::ensureDirectoryExists(dirname($path));
    File::replace($path, json_encode($state, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR) . PHP_EOL, 0600);

    return $state;
}

Route::view('/', 'landing')->name('landing');
Route::view('/login', 'login')->name('login');

Route::post('/login', function (Request $request) {
    $data = $request->validate([
        'username' => ['required', 'string', 'max:30'],
        'password' => ['required', 'string', 'max:100'],
    ]);

    $users = config('helpdesk.users');
    $username = $data['username'];

    if (!isset($users[$username]) ||
        !hash_equals(config('helpdesk.demo_password'), $data['password'])) {
        return back()
            ->withErrors(['username' => 'The username or password is incorrect.'])
            ->withInput($request->only('username'));
    }

    $request->session()->regenerate();
    $request->session()->put('helpdesk_user', $username);

    withHelpdeskStateLock(fn () => recordHelpdeskActivity(helpdeskState(), $username, 'Signed in'));

    return redirect()->route('dashboard');
})->middleware('throttle:10,1')->name('login.submit');

Route::get('/dashboard', function (Request $request) {
    $username = $request->session()->get('helpdesk_user');

    if (!$username) {
        return redirect()->route('login');
    }

    $users = config('helpdesk.users');
    $user = $users[$username];
    $state = withHelpdeskStateLock(
        fn () => recordHelpdeskActivity(helpdeskState(), $username, 'Viewed dashboard')
    );

    $agents = array_filter($users, fn ($account) => $account['role'] === 'agent');
    $tickets = $state['tickets'];

    if ($user['role'] === 'agent') {
        $tickets = array_filter(
            $tickets,
            fn ($ticket) => $ticket['assigned_to'] === $username
        );
    }

    return view('dashboard', [
        'user' => $user,
        'tickets' => $tickets,
        'agents' => $agents,
        'activity' => $user['role'] === 'analyst'
            ? array_reverse($state['activity'])
            : [],
    ]);
})->name('dashboard');

Route::post('/tickets', function (Request $request) {
    $username = $request->session()->get('helpdesk_user');

    if (!$username) {
        return redirect()->route('login');
    }

    abort_unless(config('helpdesk.users.' . $username . '.role') === 'analyst', 403);

    $data = $request->validate([
        'title' => ['required', 'string', 'max:120'],
    ]);

    return withHelpdeskStateLock(function () use ($username, $data) {
        $state = helpdeskState();
        $id = $state['tickets'] ? max(array_keys($state['tickets'])) + 1 : 1;
        $state['tickets'][$id] = [
            'title' => $data['title'],
            'status' => 'Open',
            'assigned_to' => null,
        ];

        recordHelpdeskActivity($state, $username, "Created ticket #{$id}");

        return redirect()->route('dashboard')->with('message', "Ticket #{$id} created.");
    });
})->name('tickets.store');

Route::post('/tickets/{id}/assign', function (Request $request, int $id) {
    $username = $request->session()->get('helpdesk_user');

    if (!$username) {
        return redirect()->route('login');
    }

    $users = config('helpdesk.users');
    abort_unless($users[$username]['role'] === 'officer', 403);

    $data = $request->validate([
        'agent' => ['required', 'string'],
    ]);

    $agent = $data['agent'];

    if (($users[$agent]['role'] ?? null) !== 'agent') {
        return back()->withErrors(['agent' => 'Choose one of the three agents.']);
    }

    return withHelpdeskStateLock(function () use ($username, $id, $agent) {
        $state = helpdeskState();
        abort_unless(isset($state['tickets'][$id]), 404);

        if ($state['tickets'][$id]['status'] !== 'Open') {
            return back()->withErrors(['ticket' => 'Only open tickets can be assigned.']);
        }

        $state['tickets'][$id]['status'] = 'Assigned';
        $state['tickets'][$id]['assigned_to'] = $agent;

        recordHelpdeskActivity($state, $username, "Assigned ticket #{$id} to {$agent}");

        return redirect()->route('dashboard')->with('message', 'Ticket assigned.');
    });
})->whereNumber('id')->name('tickets.assign');

Route::post('/tickets/{id}/resolve', function (Request $request, int $id) {
    $username = $request->session()->get('helpdesk_user');

    if (!$username) {
        return redirect()->route('login');
    }

    $users = config('helpdesk.users');
    abort_unless($users[$username]['role'] === 'agent', 403);

    return withHelpdeskStateLock(function () use ($username, $id) {
        $state = helpdeskState();
        abort_unless(isset($state['tickets'][$id]), 404);
        abort_unless($state['tickets'][$id]['assigned_to'] === $username, 403);

        if ($state['tickets'][$id]['status'] !== 'Assigned') {
            return back()->withErrors(['ticket' => 'Only assigned tickets can be resolved.']);
        }

        $state['tickets'][$id]['status'] = 'Resolved';

        recordHelpdeskActivity($state, $username, "Resolved ticket #{$id}");

        return redirect()->route('dashboard')->with('message', 'Ticket resolved.');
    });
})->whereNumber('id')->name('tickets.resolve');

Route::post('/logout', function (Request $request) {
    $username = $request->session()->get('helpdesk_user');

    if ($username) {
        withHelpdeskStateLock(fn () => recordHelpdeskActivity(helpdeskState(), $username, 'Signed out'));
    }

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('landing');
})->name('logout');
