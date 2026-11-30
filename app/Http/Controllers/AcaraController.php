<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Acara;

class AcaraController extends Controller {
    public function index(Request $request) {
        $cari = $request->cari;

        if($cari) {
            $acaras = Acara::where('nama_acara', 'like', '%' . $cari . '%')->get();
        } else {
            $acaras = Acara::all();
        }

        return view('acara.index', ['acaras' => $acaras]);

    }

    public function tambah() {
        return view('acara.tambah');
    }

    public function simpan(Request $request) {
        $request->validate([
            'nama_acara' => 'required|max:100',
            'sisa_tiket' => 'required|integer|min:0',
            'tempat' => 'required|max:100'
        ], [
            'nama_acara.required' => 'Nama barang wajib diisi!',
            'nama_acara.max' => 'Nama barang maksimal 100 karakter',
            'sisa_tiket.required' => 'sisanya isi',
            'sisa_tiket.integer' => 'isi fdengan angka',
            'sisa_tiket.min' => 'sisa harus bilangan positif bulat',
            'tempat.required' => 'tempat isi!',
            'tempat.max' => 'tempat kepanjangan bang, sehat selalu ya'
            ]);

            $acara = new Acara();

            $acara->nama_acara = $request->nama_acara;
            $acara->sisa_tiket = $request->sisa_tiket;
            $acara->tempat = $request->tempat;

            $acara->save();

            return redirect('acara')->with('sukses', 'Acara Berhasil Ditambahkan');
    }

    public function ubah($id) {
        $acara = Acara::find($id);

        return view('acara.ubah', ['acara' => $acara]);
    }

    public function perbarui(Request $request, $id) {
        $acara = Acara::find($id);

        $acara->nama_acara = $request->nama_acara;
        $acara->sisa_tiket = $request->sisa_tiket;
        $acara->tempat = $request->tempat;
        $acara->save();

        return redirect('/acara');
    }

    public function hapus($id) {
        $acara = Acara::find($id);
        $acara->delete();

        return redirect('/acara');
    }
}
