@extends('layouts.app')
@section('content')

    <h2>Ubah KONTOL kalian</h2>
    <form action="/acara/{{ $acara->id }}/perbarui" method="post">

        <p>nama_acara<br><input type="text" name="nama_acara" value="{{ $acara->nama_acara }}" required></p>
        <p>sisa tiket<br><input type="number" name="sisa_tiket" value="{{ $acara->sisa_tiket }}" required></p>
        <p>tempat<br><input type="text" name="tempat" value="{{ $acara->tempat }}" required></p>

        <button type="submit">Perbarui</button>
        <a href="/acara">Batal</a>
    </form>
@endsection
