<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | IT Centre Help Desk</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #f3f6fa;
            color: #17263a;
            font: 16px/1.5 system-ui, sans-serif;
        }
        .site-header {
            background: #fff;
            border-bottom: 1px solid #dce4ed;
            border-top: 4px solid #522343;
        }
        .header-inner {
            max-width: 1050px;
            margin: auto;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: .75rem 1.5rem;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: .75rem;
            color: #522343;
            text-decoration: none;
            line-height: 1.3;
        }
        .brand strong, .brand small { display: block; }
        .brand small { color: #4c596d; }
        .site-nav { display: flex; align-items: center; flex-wrap: wrap; gap: .25rem; }
        .site-nav a, .site-nav button {
            display: inline-block;
            padding: .45rem .7rem;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: #522343;
            text-decoration: none;
            font-weight: 600;
        }
        .site-nav a:hover, .site-nav button:hover, .site-nav a[aria-current="page"] {
            background: #f3eaf0;
        }
        main {
            max-width: 1050px;
            margin: 3rem auto;
            padding: 1.75rem;
            background: white;
            border-radius: 12px;
        }
        h1, h2 { line-height: 1.2; }
        label { display: block; margin-top: .75rem; }
        input, select, button, .button {
            padding: .55rem .8rem;
            font: inherit;
            border: 1px solid #9aabbb;
            border-radius: 6px;
        }
        input { width: 100%; max-width: 340px; display: block; }
        button, .button {
            display: inline-block;
            background: #174b79;
            color: white;
            border-color: #174b79;
            text-decoration: none;
            cursor: pointer;
        }
        table { width: 100%; border-collapse: collapse; }
        td, th { text-align: left; border-bottom: 1px solid #dce4ed; padding: .6rem; }
        .table-wrap { overflow-x: auto; }
        .error { color: #9a241e; }
        .message { color: #14633c; }
        @media (max-width: 900px) { main { margin: 1rem; } }
    </style>
</head>
<body>
    @php
        $signedInUser = session('helpdesk_user');
        $isAnalyst = config('helpdesk.users.' . $signedInUser . '.role') === 'analyst';
    @endphp

    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('landing') }}">
                <img src="{{ asset('university-of-vavuniya.png') }}" alt="" width="54" height="54">
                <span>
                    <strong>University of Vavuniya</strong>
                    <small>IT Centre Help Desk</small>
                </span>
            </a>
            <nav class="site-nav" aria-label="Main menu">
                <a href="{{ route('landing') }}" @if (request()->routeIs('landing')) aria-current="page" @endif>Home</a>
                @if ($signedInUser)
                    <a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>Tickets</a>
                    @if ($isAnalyst)
                        <a href="{{ route('dashboard') }}#activity-log">Activity log</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Sign out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif>Staff sign in</a>
                @endif
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>