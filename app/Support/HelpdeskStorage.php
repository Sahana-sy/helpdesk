<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class HelpdeskStorage
{
    public static function legacyState(): array
    {
        $path = self::filePath();
        $state = File::exists($path)
            ? json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR)
            : Cache::get('it-centre-helpdesk.state', ['tickets' => [], 'activity' => []]);

        $state['tickets'] += config('helpdesk.tickets');
        ksort($state['tickets']);

        return $state;
    }

    public static function state(): array
    {
        if (!config('helpdesk.use_database')) {
            return self::legacyState();
        }

        $tickets = DB::table('helpdesk_tickets')->orderBy('id')
            ->get()->mapWithKeys(fn ($row) => [
                $row->id => [
                    'title' => $row->title,
                    'status' => $row->status,
                    'assigned_to' => $row->assigned_to,
                ],
            ])->all();

        $activity = DB::table('helpdesk_activity')->orderBy('id')
            ->get(['time', 'user', 'action'])->map(fn ($row) => (array) $row)->all();

        return ['tickets' => $tickets, 'activity' => $activity];
    }

    public static function saveActivity(array $state, array $entry, ?int $ticketId = null): array
    {
        $state['activity'][] = $entry;

        if (config('helpdesk.use_database')) {
            DB::transaction(function () use ($state, $entry, $ticketId) {
                if ($ticketId !== null) {
                    DB::table('helpdesk_tickets')->updateOrInsert(
                        ['id' => $ticketId],
                        $state['tickets'][$ticketId],
                    );
                }

                DB::table('helpdesk_activity')->insert($entry);
            });
        } else {
            $path = self::filePath();
            File::ensureDirectoryExists(dirname($path));
            File::replace($path, json_encode($state, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR) . PHP_EOL, 0600);
        }

        return $state;
    }

    private static function filePath(): string
    {
        return storage_path('app/private/helpdesk-state.json');
    }
}
