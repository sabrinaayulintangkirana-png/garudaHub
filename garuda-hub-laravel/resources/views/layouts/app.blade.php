<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Garuda-Hub')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
            color: #333;
        }

        header {
            background: #17365d;
            color: white;
            padding: 18px 7%;
        }

        header h1 {
            margin: 0 0 15px;
            font-size: 25px;
        }

        nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .user-info {
            margin-left: auto;
            font-size: 14px;
        }

        .logout-button {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 13px;
            border-radius: 5px;
            cursor: pointer;
        }

        main {
            width: 86%;
            max-width: 1200px;
            min-height: 400px;
            margin: 30px auto;
            background: white;
            padding: 28px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        h2 {
            margin-top: 0;
            color: #17365d;
        }

        h3, h4 {
            color: #17365d;
        }

        a {
            color: #1756a9;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin: 7px 0 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-family: inherit;
            font-size: 14px;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #1756a9;
        }

        button, .button {
            display: inline-block;
            padding: 9px 14px;
            border: none;
            border-radius: 5px;
            background: #17365d;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        button:hover, .button:hover {
            opacity: 0.9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #eaf0f7;
            color: #17365d;
        }

        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .alert-error {
            background: #f8d7da;
            color: #842029;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .alert-error ul {
            margin-bottom: 0;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #777;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            header {
                padding: 18px 5%;
            }

            nav {
                gap: 12px;
            }

            .user-info {
                width: 100%;
                margin-left: 0;
            }

            main {
                width: 94%;
                margin: 18px auto;
                padding: 18px;
            }

            table {
                min-width: 700px;
            }
        }

        @yield('styles')
    </style>
</head>
<body>

    <header>
        <h1>Garuda-Hub</h1>

        @auth
            <nav>
                <a href="{{ route('projects.index') }}">Project</a>
                <a href="{{ route('bids.index') }}">Penawaran</a>

                @if(in_array(auth()->user()->role, ['admin', 'klien']))
                    <a href="{{ route('projects.create') }}">Tambah Project</a>
                @endif

                @if(in_array(auth()->user()->role, ['admin', 'developer']))
                    <a href="{{ route('bids.create') }}">Tambah Penawaran</a>
                @endif

                <span class="user-info">
                    {{ auth()->user()->nama }}
                    ({{ ucfirst(auth()->user()->role) }})
                </span>

                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="logout-button">Logout</button>
                </form>
            </nav>
        @endauth
    </header>

    <main>
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} Garuda-Hub. Platform Penghubung Klien dan Developer.
    </footer>

    @yield('scripts')

</body>
</html>
