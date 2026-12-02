<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::all();
        return view('berita.index', compact('beritas'));
    }
    public function create()
    {
        return view('berita.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'judul_berita'    => 'required',
            'isi_berita'      => 'required',
            'kategori_berita' => 'required',
        ]);
        Berita::create($request->all());
        return redirect('/berita')->with('success', 'Data berhasil ditambahkan');
    }
}
