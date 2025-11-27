<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\Komentar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ArtikelController extends Controller
{
    public function like($id_artikel)
    {
        $artikel = Artikel::where('id_artikel', $id_artikel)->firstOrFail();
        
        if (Auth::check()) {
            $userId = Auth::user()->id_user;
            
            $exists = DB::table('likes')
                ->where('id_artikel', $id_artikel)
                ->where('id_user', $userId)
                ->exists();
            
            if ($exists) {
                DB::table('likes')
                    ->where('id_artikel', $id_artikel)
                    ->where('id_user', $userId)
                    ->delete();
                $artikel->decrement('likes');
            } else {
                DB::table('likes')->insert([
                    'id_artikel' => $id_artikel,
                    'id_user' => $userId,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $artikel->increment('likes');
            }
        } else {
            $sessionKey = 'liked_artikel_' . $id_artikel;
            
            if (session()->has($sessionKey)) {
                session()->forget($sessionKey);
                $artikel->decrement('likes');
            } else {
                session()->put($sessionKey, true);
                $artikel->increment('likes');
            }
        }
        
        return back();
    }
    
    public function komentar(Request $request, $id)
    {
        $request->validate([
            'isi_komentar' => 'required'
        ]);
        
        Komentar::create([
            'id_artikel' => $id,
            'id_user' => Auth::user()->id_user,
            'isi_komentar' => $request->isi_komentar
        ]);
        
        return back()->with('success', 'Komentar berhasil ditambahkan');
    }
    
    public function hapusKomentar($id)
    {
        $komentar = Komentar::findOrFail($id);
        
        if (Auth::user()->role == 'admin' || Auth::user()->role == 'guru' || $komentar->id_user == Auth::user()->id_user) {
            $komentar->delete();
            return back()->with('success', 'Komentar berhasil dihapus');
        }
        
        return back()->with('error', 'Tidak memiliki akses');
    }
    
    public function show($id_artikel)
    {
        $artikel = Artikel::with(['user', 'kategori'])->where('id_artikel', $id_artikel)->firstOrFail();
        
        $artikelTerkait = Artikel::where('status', 'publish')
            ->where('id_kategori', $artikel->id_kategori)
            ->where('id_artikel', '!=', $id_artikel)
            ->take(2)
            ->get();
        
        return view('artikel-detail', compact('artikel', 'artikelTerkait'));
    }
    
    public function kategori($id)
    {
        $kategori = \App\Models\Kategori::findOrFail($id);
        
        $artikels = Artikel::where('status', 'publish')
            ->where('id_kategori', $id)
            ->with(['user', 'kategori'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('kategori', compact('kategori', 'artikels'));
    }
    
    public function downloadPdf($id_artikel)
    {
        $artikel = Artikel::with(['user', 'kategori'])->where('id_artikel', $id_artikel)->firstOrFail();
        
        $html = '<style>body{font-family: Arial, sans-serif;} img{max-width: 100%; height: auto;}</style>';
        $html .= '<h1>' . $artikel->judul . '</h1>';
        
        if($artikel->foto) {
            $imagePath = public_path('img/magazine/' . $artikel->foto);
            if(file_exists($imagePath)) {
                $imageData = base64_encode(file_get_contents($imagePath));
                $imageType = pathinfo($imagePath, PATHINFO_EXTENSION);
                $html .= '<div style="text-align: center; margin: 20px 0;">';
                $html .= '<img src="data:image/' . $imageType . ';base64,' . $imageData . '" style="max-width: 400px; height: auto;">';
                $html .= '</div>';
            }
        }
        
        $html .= '<p><strong>Penulis:</strong> ' . $artikel->user->nama . '</p>';
        $html .= '<p><strong>Kategori:</strong> ' . $artikel->kategori->nama_kategori . '</p>';
        $html .= '<p><strong>Tanggal:</strong> ' . $artikel->created_at->format('d M Y') . '</p>';
        $html .= '<hr><div>' . nl2br(htmlspecialchars($artikel->isi)) . '</div>';
        
        $pdf = Pdf::loadHTML($html);
        return $pdf->download('artikel_' . $artikel->id_artikel . '.pdf');
    }
    
    public function downloadAll()
    {
        $artikels = Artikel::where('status', 'publish')->with(['user', 'kategori'])->get();
        
        $html = '<style>body{font-family: Arial, sans-serif;} img{max-width: 100%; height: auto;}</style>';
        $html .= '<h1>Kumpulan Artikel E-Mading</h1>';
        
        foreach($artikels as $index => $artikel) {
            if($index > 0) $html .= '<div style="page-break-before: always;"></div>';
            
            $html .= '<h2>' . $artikel->judul . '</h2>';
            
            if($artikel->foto) {
                $imagePath = public_path('img/magazine/' . $artikel->foto);
                if(file_exists($imagePath)) {
                    $imageData = base64_encode(file_get_contents($imagePath));
                    $imageType = pathinfo($imagePath, PATHINFO_EXTENSION);
                    $html .= '<div style="text-align: center; margin: 15px 0;">';
                    $html .= '<img src="data:image/' . $imageType . ';base64,' . $imageData . '" style="max-width: 300px; height: auto;">';
                    $html .= '</div>';
                }
            }
            
            $html .= '<p><strong>Penulis:</strong> ' . $artikel->user->nama . '</p>';
            $html .= '<p><strong>Kategori:</strong> ' . $artikel->kategori->nama_kategori . '</p>';
            $html .= '<div>' . nl2br(htmlspecialchars($artikel->isi)) . '</div>';
        }
        
        $pdf = Pdf::loadHTML($html);
        return $pdf->download('semua_artikel.pdf');
    }
    
    public function showImage($filename)
    {
        $path = public_path('img/magazine/' . $filename);
        
        if (file_exists($path)) {
            return response()->file($path);
        }
        
        abort(404);
    }
}