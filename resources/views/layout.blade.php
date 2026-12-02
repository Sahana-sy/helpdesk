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
        main {
            max-width: 860px;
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
    <main>
        @yield('content')
    </main>
</body>
</html>