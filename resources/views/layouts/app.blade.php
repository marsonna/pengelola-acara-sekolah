<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acara Sekolah</title>
</head>
<body>
    <h1>Selamat Datang di Acara Sekolah</h1>
    <hr>
    @if(session('sukses'))
        <p>{{ session('sukes') }}</p>
    @endif
    @yield('content')
</body>
</html>
