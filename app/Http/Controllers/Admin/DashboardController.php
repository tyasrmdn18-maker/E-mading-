<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalGuru = User::where('role', 'guru')->count();
        $totalSiswa = User::where('role', 'siswa')->count();
        $kategoris = Kategori::all();
        $artikels = Artikel::with(['user', 'kategori'])->latest()->get();
        $artikelMenunggu = Artikel::where('status', 'pending')->with(['user', 'kategori'])->latest()->get();
        $users = User::all();
        
        return view('dashboard.admin', compact('totalUsers', 'totalAdmin', 'totalGuru', 'totalSiswa', 'kategoris', 'artikels', 'artikelMenunggu', 'users'));
    }
    
    public function storeKategori(Request $request)
    {
        $request->validate(['nama_kategori' => 'required']);
        Kategori::create(['nama_kategori' => $request->nama_kategori]);
        return back()->with('success', 'Kategori berhasil ditambahkan');
    }
    
    public function updateKategori(Request $request, $id)
    {
        $request->validate(['nama_kategori' => 'required']);
        Kategori::findOrFail($id)->update(['nama_kategori' => $request->nama_kategori]);
        return back()->with('success', 'Kategori berhasil diupdate');
    }
    
    public function deleteKategori($id)
    {
        Kategori::findOrFail($id)->delete();
        return back()->with('success', 'Kategori berhasil dihapus');
    }
    
    public function storeUser(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,guru,siswa'
        ]);
        
        User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);
        
        return back()->with('success', 'User berhasil ditambahkan');
    }
    
    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:users,username,'.$id.',id_user',
            'role' => 'required|in:admin,guru,siswa'
        ]);
        
        $data = [
            'nama' => $request->nama,
            'username' => $request->username,
            'role' => $request->role
        ];
        
        if($request->password) {
            $data['password'] = Hash::make($request->password);
        }
        
        User::findOrFail($id)->update($data);
        return back()->with('success', 'User berhasil diupdate');
    }
    
    public function deleteUser($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'User berhasil dihapus');
    }
    
    public function approveArtikel($id)
    {
        Artikel::where('id_artikel', $id)->firstOrFail()->update(['status' => 'publish']);
        return back()->with('success', 'Artikel berhasil disetujui');
    }
    
    public function rejectArtikel($id)
    {
        Artikel::where('id_artikel', $id)->firstOrFail()->update(['status' => 'rejected']);
        return back()->with('success', 'Artikel ditolak');
    }
    
    public function deleteArtikel($id)
    {
        Artikel::where('id_artikel', $id)->firstOrFail()->delete();
        return back()->with('success', 'Artikel berhasil dihapus');
    }
    
    public function storeArtikel(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
            'id_kategori' => 'required',
            'foto' => 'nullable|image|max:2048'
        ]);
        
        $data = [
            'judul' => $request->judul,
            'isi' => $request->isi,
            'id_kategori' => $request->id_kategori,
            'id_user' => auth()->id(),
            'tanggal' => now()->format('Y-m-d'),
            'status' => 'publish'
        ];
        
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img/magazine'), $filename);
            $data['foto'] = $filename;
        }
        
        Artikel::create($data);
        return back()->with('success', 'Artikel berhasil ditambahkan');
    }
    
    public function updateArtikel(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
            'id_kategori' => 'required',
            'foto' => 'nullable|image|max:2048'
        ]);
        
        $artikel = Artikel::where('id_artikel', $id)->firstOrFail();
        
        $data = [
            'judul' => $request->judul,
            'isi' => $request->isi,
            'id_kategori' => $request->id_kategori
        ];
        
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img/magazine'), $filename);
            $data['foto'] = $filename;
        }
        
        $artikel->update($data);
        return back()->with('success', 'Artikel berhasil diupdate');
    }
    
    public function exportLaporan(Request $request)
    {
        $request->validate([
            'jenis_laporan' => 'required|in:artikel,user,aktivitas',
            'dari_tanggal' => 'required|date',
            'sampai_tanggal' => 'required|date|after_or_equal:dari_tanggal'
        ]);
        
        $jenis = $request->jenis_laporan;
        $dari = $request->dari_tanggal;
        $sampai = $request->sampai_tanggal;
        
        if ($jenis == 'artikel') {
            $data = Artikel::with(['user', 'kategori'])
                ->whereBetween('created_at', [$dari, $sampai . ' 23:59:59'])
                ->get();
        } elseif ($jenis == 'user') {
            $data = User::whereBetween('created_at', [$dari, $sampai . ' 23:59:59'])->get();
        } else {
            $data = Artikel::with(['user', 'kategori'])
                ->whereBetween('updated_at', [$dari, $sampai . ' 23:59:59'])
                ->get();
        }
        
        $filename = 'laporan_' . $jenis . '_' . date('Y-m-d') . '.xls';
        
        $headers = [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0'
        ];
        
        $html = $this->generateExcelHTML($data, $jenis, $dari, $sampai);
        
        return response($html, 200, $headers);
    }
    
    private function generateExcelHTML($data, $jenis, $dari, $sampai)
    {
        $title = ucfirst($jenis);
        $periode = date('d/m/Y', strtotime($dari)) . ' - ' . date('d/m/Y', strtotime($sampai));
        
        $html = '<html><head><meta charset="UTF-8"><style>
            body { font-family: Arial, sans-serif; }
            .header { text-align: center; margin-bottom: 20px; }
            .title { font-size: 18px; font-weight: bold; color: #2c3e50; }
            .subtitle { font-size: 14px; color: #7f8c8d; margin: 5px 0; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th { background-color: #3498db; color: white; padding: 12px; text-align: center; font-weight: bold; border: 1px solid #2980b9; }
            td { padding: 10px; text-align: center; border: 1px solid #bdc3c7; }
            tr:nth-child(even) { background-color: #ecf0f1; }
            tr:nth-child(odd) { background-color: #ffffff; }
            .number { text-align: center; font-weight: bold; }
            .text-left { text-align: left; }
            .status-publish { background-color: #27ae60; color: white; padding: 4px 8px; border-radius: 4px; }
            .status-draft { background-color: #f39c12; color: white; padding: 4px 8px; border-radius: 4px; }
            .role-admin { background-color: #e74c3c; color: white; padding: 4px 8px; border-radius: 4px; }
            .role-guru { background-color: #f39c12; color: white; padding: 4px 8px; border-radius: 4px; }
            .role-siswa { background-color: #3498db; color: white; padding: 4px 8px; border-radius: 4px; }
        </style></head><body>
        <div class="header">
            <div class="title">LAPORAN ' . strtoupper($title) . '</div>
            <div class="subtitle">SMK BAKTINUSANTARA 666</div>
            <div class="subtitle">Periode: ' . $periode . '</div>
            <div class="subtitle">Dicetak pada: ' . date('d/m/Y H:i:s') . '</div>
        </div><table>';
        
        if ($jenis == 'artikel') {
            $html .= '<thead><tr><th width="5%">No</th><th width="5%">ID</th><th width="35%">Judul Artikel</th><th width="15%">Penulis</th><th width="15%">Kategori</th><th width="10%">Status</th><th width="15%">Tanggal Dibuat</th></tr></thead><tbody>';
            $no = 1;
            foreach ($data as $item) {
                $status = $item->status == 'publish' ? 'Publish' : 'Draft';
                $html .= '<tr><td class="number">' . $no++ . '</td><td class="number">' . $item->id_artikel . '</td><td class="text-left">' . htmlspecialchars($item->judul) . '</td><td>' . htmlspecialchars($item->user->nama) . '</td><td>' . htmlspecialchars($item->kategori->nama_kategori) . '</td><td>' . $status . '</td><td>' . $item->created_at->format('d/m/Y H:i') . '</td></tr>';
            }
        } elseif ($jenis == 'user') {
            $html .= '<thead><tr><th width="5%">No</th><th width="5%">ID</th><th width="25%">Nama Lengkap</th><th width="20%">Username</th><th width="15%">Role</th><th width="15%">Tanggal Daftar</th><th width="15%">Status</th></tr></thead><tbody>';
            $no = 1;
            foreach ($data as $item) {
                $role = ucfirst($item->role);
                $html .= '<tr><td class="number">' . $no++ . '</td><td class="number">' . $item->id_user . '</td><td class="text-left">' . htmlspecialchars($item->nama) . '</td><td>' . htmlspecialchars($item->username) . '</td><td>' . $role . '</td><td>' . $item->created_at->format('d/m/Y H:i') . '</td><td>Aktif</td></tr>';
            }
        } else {
            $html .= '<thead><tr><th width="5%">No</th><th width="5%">ID</th><th width="35%">Judul Artikel</th><th width="15%">Penulis</th><th width="10%">Status</th><th width="15%">Terakhir Update</th><th width="15%">Aktivitas</th></tr></thead><tbody>';
            $no = 1;
            foreach ($data as $item) {
                $status = $item->status == 'publish' ? 'Publish' : 'Draft';
                $aktivitas = $item->created_at == $item->updated_at ? 'Dibuat' : 'Diupdate';
                $html .= '<tr><td class="number">' . $no++ . '</td><td class="number">' . $item->id_artikel . '</td><td class="text-left">' . htmlspecialchars($item->judul) . '</td><td>' . htmlspecialchars($item->user->nama) . '</td><td>' . $status . '</td><td>' . $item->updated_at->format('d/m/Y H:i') . '</td><td>' . $aktivitas . '</td></tr>';
            }
        }
        
        $html .= '</tbody></table><div style="margin-top: 30px; text-align: right; font-size: 12px; color: #7f8c8d;">Total Data: ' . count($data) . ' record(s)</div></body></html>';
        
        return $html;
    }
}