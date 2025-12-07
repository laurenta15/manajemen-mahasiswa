<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Mahasiswa & Prodi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    {{-- HEADER --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">🎓 Sistem Manajemen Mahasiswa & Prodi</a>
        </div>
    </nav>

    {{-- NAVBAR / MENU --}}
    <div class="container mb-4">
        <nav class="nav nav-pills">
            <a class="nav-link {{ request()->is('prodi*') ? 'active' : '' }}" href="/prodi">Prodi</a>
            <a class="nav-link {{ request()->is('mahasiswa*') ? 'active' : '' }}" href="/mahasiswa">Mahasiswa</a>
        </nav>
    </div>

    {{-- KONTEN DINAMIS --}}
    <div class="container">
        @yield('content')
    </div>

    <footer class="text-center py-3 mt-4 bg-white border-top">
        <small>© {{ date('Y') }} Sistem Manajemen Mahasiswa & Prodi</small>
    </footer>

</body>
</html>
