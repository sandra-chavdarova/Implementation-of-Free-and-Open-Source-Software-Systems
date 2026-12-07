<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Admin Dashboard</title>
    <style>
        table {
            border-collapse: collapse;
            padding: 15px;
            margin-top: 15px;
            margin-left: 15px;
            width: 80%;
            table-layout: fixed;
        }

        th, td, input, a, form {
            padding: 10px;
            overflow-wrap: break-word;
        }

        body {
            padding: 10px;
        }
    </style>
</head>
<body>
<header>
    <h1>Welcome to the Admin Dashboard</h1>
    <nav>
        <ul>
            <li><a href="{{ route('theaters.index') }}">Theaters</a></li>
            <li><a href="{{ route('plays.index') }}">Plays</a></li>
        </ul>
    </nav>
</header>

<main>
    @if(session('success'))
        <div>
            {{ session('success') }}
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>
