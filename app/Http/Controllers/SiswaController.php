<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();
        $artikels = Artikel::where('id_user', Auth::user()->id_user)->latest()->get();
        return view('dashboard.siswa', compact('kategoris', 'artikels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'kategori' => 'required',
            'isi' => 'required',
            'gambar' => 'nullable|image|max:2048'
        ]);

        $foto = 'default.jpg';
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $foto = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img/magazine'), $foto);
        }

        Artikel::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tanggal' => now()->format('Y-m-d'),
            'id_kategori' => $request->kategori,
            'id_user' => Auth::user()->id_user,
            'foto' => $foto,
            'status' => 'pending',
            'likes' => 0
        ]);

        return redirect()->route('siswa.dashboard')->with('success', 'Artikel berhasil dikirim dan menunggu persetujuan admin');
    }

    public function update(Request $request, $id)
    {
        $artikel = Artikel::where('id_artikel', $id)->firstOrFail();
        
        $request->validate([
            'judul' => 'required',
            'kategori' => 'required',
            'isi' => 'required',
            'gambar' => 'nullable|image|max:2048'
        ]);

        $foto = $artikel->foto;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $foto = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img/magazine'), $foto);
        }

        $artikel->update([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'id_kategori' => $request->kategori,
            'foto' => $foto
        ]);

        return redirect()->route('siswa.dashboard')->with('success', 'Artikel berhasil diupdate');
    }

    public function delete($id)
    {
        $artikel = Artikel::where('id_artikel', $id)->firstOrFail();
        $artikel->delete();
        return redirect()->route('siswa.dashboard')->with('success', 'Artikel berhasil dihapus');
    }
}
