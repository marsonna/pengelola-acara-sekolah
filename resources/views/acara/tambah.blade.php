@extends('layouts.app')
@section('content')
    <h2>Tambah Data</h2>

    {{-- @if($errors->any())
        <div>
            <ul>
                @foreach ($errors->any() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif --}}

    <form action="/simpan" method="post">
        <p>nama_acara<br><input type="text" name="nama_acara" required></p>
        <p>sisa tiket<br><input type="number" name="sisa_tiket" required></p>
        <p>tempat<br><input type="text" name="tempat" required></p>
        <button type="submit">Simpan</button>
        <a href="/acara">Batal</a>
    </form>
