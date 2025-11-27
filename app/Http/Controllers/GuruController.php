<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Artikel;
use App\Models\Komentar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();
        $artikels = Artikel::where('id_user', Auth::user()->id_user)->with(['kategori'])->latest()->get();
        
        $artikelSiswaPending = Artikel::where('status', 'pending')
            ->whereHas('user', function($q) {
                $q->where('role', 'siswa');
            })
            ->with(['user', 'kategori'])
            ->latest()
            ->get();
        
        $komentarTerbaru = Komentar::whereHas('artikel', function($q) {
                $q->where('id_user', Auth::user()->id_user);
            })
            ->with(['user', 'artikel'])
            ->latest()
            ->take(5)
            ->get();
        
        $totalArtikel = $artikels->count();
        $totalKomentar = Komentar::whereHas('artikel', function($q) {
                $q->where('id_user', Auth::user()->id_user);
            })->count();
        
        return view('dashboard.guru', compact('kategoris', 'artikels', 'artikelSiswaPending', 'komentarTerbaru', 'totalArtikel', 'totalKomentar'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'kategori' => 'required',
            'isi' => 'required',
            'gambar' => 'nullable|image|max:2048'
        ]);
        
        $foto = 'article-1.jpg';
        if($request->hasFile('gambar')) {
            $foto = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('img/magazine'), $foto);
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
        
        return back()->with('success', 'Artikel berhasil dikirim dan menunggu persetujuan admin');
    }
    
    public function update(Request $request, $id)
    {
        $artikel = Artikel::where('id_artikel', $id)->where('id_user', Auth::user()->id_user)->firstOrFail();
        
        $request->validate([
            'judul' => 'required',
            'kategori' => 'required',
            'isi' => 'required',
            'gambar' => 'nullable|image|max:2048'
        ]);
        
        $data = [
            'judul' => $request->judul,
            'isi' => $request->isi,
            'id_kategori' => $request->kategori
        ];
        
        if($request->hasFile('gambar')) {
            $foto = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('img/magazine'), $foto);
            $data['foto'] = $foto;
        }
        
        $artikel->update($data);
        return back()->with('success', 'Artikel berhasil diupdate');
    }
    
    public function delete($id)
    {
        Artikel::where('id_artikel', $id)->where('id_user', Auth::user()->id_user)->delete();
        return back()->with('success', 'Artikel berhasil dihapus');
    }
}
