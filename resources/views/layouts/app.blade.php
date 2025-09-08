<!DOCTYPE html>
<html>
<head>
    <title>Perpustakaan SMKN 2 Magelang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('buku.index') }}">📚 Perpustakaan SMKN 2 Magelang</a>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>