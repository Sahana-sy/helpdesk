@extends('layout')

@section('title', 'Dashboard')

@section('content')
    <h1>Help Desk Dashboard</h1>
    <p>Signed in as {{ $user['name'] }} ({{ config('helpdesk.roles')[$user['role']] }}).</p>


    @if (session('message'))
        <p class="message" role="status">{{ session('message') }}</p>
    @endif

    @if ($errors->any())
        <ul class="error" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @if ($user['role'] === 'analyst')
        <h2>Create ticket</h2>
        <form method="POST" action="{{ route('tickets.store') }}">
            @csrf
            <label for="ticket-title">Issue title</label>
            <input id="ticket-title" name="title" value="{{ old('title') }}" maxlength="120" required>
            <p><button type="submit">Create ticket</button></p>
        </form>
    @endif

    <h2>Tickets</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th scope="col">Issue</th>
                    <th scope="col">Status</th>
                    <th scope="col">Assigned to</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tickets as $id => $ticket)
                    <tr>
                        <td>#{{ $id }} {{ $ticket['title'] }}</td>
                        <td>{{ $ticket['status'] }}</td>
                        <td>{{ $agents[$ticket['assigned_to']]['name'] ?? 'Unassigned' }}</td>
                        <td>
                            @if ($user['role'] === 'officer' && $ticket['status'] === 'Open')
                                <form method="POST" action="{{ route('tickets.assign', $id) }}">
                                    @csrf
                                    <select name="agent" aria-label="Assignee for ticket {{ $id }}" required>
                                        <option value="">Choose an agent</option>
                                        @foreach ($agents as $username => $agent)
                                            <option value="{{ $username }}">{{ $agent['name'] }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit">Assign</button>
                                </form>
                            @elseif ($user['role'] === 'agent' && $ticket['status'] === 'Assigned')
                                <form method="POST" action="{{ route('tickets.resolve', $id) }}">
                                    @csrf
                                    <button type="submit">Mark resolved</button>
                                </form>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">No tickets to show.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($user['role'] === 'analyst')
        <h2 id="activity-log">Activity log</h2>
        <p>Read-only history of dashboard visits, sign-ins, sign-outs, and ticket changes.</p>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Time (Sri Lanka)</th>
                        <th scope="col">Username</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activity as $entry)
                        <tr>
                            <td>{{ $entry['time'] }}</td>
                            <td>{{ $entry['user'] }}</td>
                            <td>{{ $entry['action'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3">No activity recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
@endsection
