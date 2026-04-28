<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'API Posts - Activitat')</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #1a1a2e;
            color: #e0e0e0;
            min-height: 100vh;
        }
        nav {
            background: #16213e;
            padding: 1rem 2rem;
            display: flex;
            gap: 1.5rem;
            align-items: center;
            border-bottom: 2px solid #0f3460;
        }
        nav a {
            color: #e94560;
            text-decoration: none;
            font-weight: 600;
            padding: 0.4rem 0.8rem;
            border-radius: 4px;
            transition: background 0.2s;
        }
        nav a:hover { background: #0f3460; }
        nav .brand {
            color: #e94560;
            font-size: 1.3rem;
            font-weight: 700;
            margin-right: auto;
        }
        .container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }
        h1 { color: #e94560; margin-bottom: 1.5rem; }
        .alert {
            padding: 0.8rem 1.2rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            font-weight: 500;
        }
        .alert-success { background: #0a3d2a; color: #4ade80; border: 1px solid #166534; }
        .alert-warning { background: #3d2a0a; color: #fbbf24; border: 1px solid #92400e; }
        .card {
            background: #16213e;
            border: 1px solid #0f3460;
            border-radius: 8px;
            padding: 1.2rem;
            margin-bottom: 1rem;
            transition: transform 0.15s;
        }
        .card:hover { transform: translateY(-2px); }
        .card h3 { color: #e94560; margin-bottom: 0.5rem; font-size: 1.05rem; }
        .card p { color: #b0b0c0; line-height: 1.5; font-size: 0.95rem; }
        .card .meta { color: #666; font-size: 0.85rem; margin-top: 0.5rem; }
        .btn {
            display: inline-block;
            padding: 0.45rem 1rem;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: opacity 0.2s;
        }
        .btn:hover { opacity: 0.85; }
        .btn-fav   { background: #e94560; color: #fff; }
        .btn-del   { background: #dc2626; color: #fff; }
        .btn-info  { background: #0f3460; color: #e0e0e0; }
        .btn-sm    { padding: 0.3rem 0.7rem; font-size: 0.8rem; }
        .actions { display: flex; gap: 0.5rem; margin-top: 0.8rem; }
        .tag {
            display: inline-block;
            background: #0f3460;
            color: #e94560;
            padding: 0.2rem 0.6rem;
            border-radius: 3px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .tag-fav { background: #e94560; color: #fff; }
        .filters { margin-bottom: 1.5rem; display: flex; gap: 0.5rem; }
        .filters a {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            color: #b0b0c0;
            background: #16213e;
            border: 1px solid #0f3460;
        }
        .filters a.active { background: #e94560; color: #fff; border-color: #e94560; }
    </style>
</head>
<body>
    <nav>
        <span class="brand">API Posts</span>
        <a href="{{ route('posts.index') }}">Posts (Part 2)</a>
        <a href="{{ route('favorits.index') }}">Favorits (Part 3)</a>
        <a href="{{ route('favorits.llista') }}">Només Favorits</a>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
