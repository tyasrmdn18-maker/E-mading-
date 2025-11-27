<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\Kategori;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Artikel::where('status', 'publish')->with(['user', 'kategori']);
        
        if ($request->has('q') && $request->q != '') {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('isi', 'like', '%' . $search . '%');
            });
        }
        
        $artikels = $query->orderBy('created_at', 'desc')->paginate(6);
        
        $artikelPopuler = Artikel::where('status', 'publish')
            ->with(['user', 'kategori'])
            ->orderBy('likes', 'desc')
            ->take(4)
            ->get();
        
        $kategoris = Kategori::all();
            
        return view('index', compact('artikels', 'artikelPopuler', 'kategoris'));
    }
}
