<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Daftar acara</title>
</head>
<body>
    <h1>Daftar acara</h1>

    <form action="/acara" method="GET">
        <input type="text" name="cari" placeholder="cari acara..." value="{{ request('cari') }}">
        <button type="submit">Cari</button>
    </form>

    <select name="status" class="form-control">
    <option value="">-- Pilih Status --</option>
    <option value="aktif">Aktif</option>
    <option value="nonaktif">Nonaktif</option>
    <option value="pending">Pending</option>
    </select>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama acara</th>
            <th>sisa_tiket</th>
            <th>tempat</th>
            <th>Aksi</th>
        </tr>
        @foreach ($acaras as $acara)
        <tr>
            <td>{{ $acara['id'] }}</td>
            <td>{{ $acara['nama_acara'] }}</td>
            <td>{{ $acara['sisa_tiket'] }}</td>
            <td>{{ $acara['tempat'] }}</td>
            <td>
                <a href="/acara/{{ $acara->id }}/ubah">ubah</a>
                <form action="/acara/{{ $acara->id }}/hapus" method="post">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
    <a href="acara/tambah">tambah</a>
</body>
</html>
