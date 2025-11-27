@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Dashboard Admin</h1>
    <small class="text-muted">Selamat datang, {{ Auth::user()->nama }}</small>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-file-text fs-1 mb-3" style="color: #2c3e50;"></i>
                <h5 class="card-title">Artikel Menunggu ACC</h5>
                <h2 style="color: #2c3e50;">{{ $artikelMenunggu->count() }}</h2>
                <a href="#verifikasi" class="btn btn-sm btn-outline-secondary mt-2">Verifikasi</a>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-people fs-1 mb-3" style="color: #2c3e50;"></i>
                <h5 class="card-title">Total User</h5>
                <h2 style="color: #2c3e50;">{{ $totalUsers }}</h2>
                <a href="#users" class="btn btn-sm btn-outline-secondary mt-2">Kelola</a>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-tags fs-1 mb-3" style="color: #2c3e50;"></i>
                <h5 class="card-title">Kategori</h5>
                <h2 style="color: #2c3e50;">4</h2>
                <a href="#kategori" class="btn btn-sm btn-outline-secondary mt-2">Kelola</a>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-file-earmark-bar-graph fs-1 mb-3" style="color: #2c3e50;"></i>
                <h5 class="card-title">Laporan</h5>
                <h2 style="color: #2c3e50;">-</h2>
                <a href="#laporan" class="btn btn-sm btn-outline-secondary mt-2">Buat</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm" id="verifikasi">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Artikel Menunggu ACC</h5>
                @if($artikelMenunggu->count() > 0)
                <span class="badge bg-warning">{{ $artikelMenunggu->count() }} Menunggu</span>
                @endif
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th width="20%">Judul</th>
                                <th width="35%">Preview Konten</th>
                                <th width="12%">Penulis</th>
                                <th width="10%">Kategori</th>
                                <th width="10%">Tanggal</th>
                                <th width="13%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($artikelMenunggu as $artikel)
                            <tr>
                                <td><strong>{{ Str::limit($artikel->judul, 30) }}</strong></td>
                                <td>
                                    <div style="max-height: 80px; overflow-y: auto; font-size: 13px; line-height: 1.4; background: #f8f9fa; padding: 8px; border-radius: 4px;">
                                        {{ Str::limit(strip_tags($artikel->isi), 150) }}
                                    </div>
                                </td>
                                <td>{{ $artikel->user->nama }}</td>
                                <td><span class="badge bg-secondary">{{ $artikel->kategori->nama_kategori }}</span></td>
                                <td><small>{{ $artikel->created_at ? $artikel->created_at->format('d M Y') : 'N/A' }}</small></td>
                                <td>
                                    <button class="btn btn-sm btn-info mb-1" onclick="viewArtikel({{ $artikel->id_artikel }}, {{ json_encode($artikel->judul) }}, {{ json_encode($artikel->isi) }}, {{ json_encode($artikel->user->nama) }}, {{ json_encode($artikel->kategori->nama_kategori) }}, {{ json_encode($artikel->created_at->format('d M Y H:i')) }}, {{ json_encode($artikel->foto) }})" title="Lihat Detail"><i class="bi bi-eye"></i></button>
                                    <form action="{{ route('admin.artikel.approve', $artikel->id_artikel) }}" method="POST" class="d-inline" onsubmit="return confirm('ACC artikel ini untuk dipublikasikan?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success mb-1" title="ACC Artikel"><i class="bi bi-check-circle"></i></button>
                                    </form>
                                    <form action="{{ route('admin.artikel.delete', $artikel->id_artikel) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted">Tidak ada artikel yang menunggu ACC</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Semua Artikel</h5>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addArtikelModal"><i class="bi bi-plus"></i> Tambah Artikel</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($artikels as $artikel)
                            <tr>
                                <td>{{ Str::limit($artikel->judul, 40) }}</td>
                                <td>{{ $artikel->user->nama }}</td>
                                <td>{{ $artikel->kategori->nama_kategori }}</td>
                                <td>
                                    @if($artikel->status == 'publish')
                                    <span class="badge bg-success">Publish</span>
                                    @else
                                    <span class="badge bg-warning">Draft</span>
                                    @endif
                                </td>
                                <td>{{ $artikel->created_at ? $artikel->created_at->format('d M Y') : 'N/A' }}</td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="editArtikel({{ $artikel->id_artikel }}, '{{ addslashes($artikel->judul) }}', {{ json_encode($artikel->isi) }}, {{ $artikel->id_kategori }})" title="Edit"><i class="bi bi-pencil"></i></button>
                                    @if($artikel->status == 'draft' || $artikel->status == 'pending')
                                    <form action="{{ route('admin.artikel.approve', $artikel->id_artikel) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-success" title="Publish"><i class="bi bi-check"></i></button>
                                    </form>
                                    @else
                                    <form action="{{ route('admin.artikel.reject', $artikel->id_artikel) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-warning" title="Unpublish"><i class="bi bi-x"></i></button>
                                    </form>
                                    @endif
                                    <form action="{{ route('admin.artikel.delete', $artikel->id_artikel) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center">Belum ada artikel</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm" id="kategori">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Kelola Kategori</h5>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addKategoriModal"><i class="bi bi-plus"></i> Tambah</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategoris as $kategori)
                            <tr>
                                <td>{{ $kategori->nama_kategori }}</td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="editKategori({{ $kategori->id_kategori }}, '{{ $kategori->nama_kategori }}')"><i class="bi bi-pencil"></i></button>
                                    <form action="{{ route('admin.kategori.delete', $kategori->id_kategori) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm" id="users">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Kelola User</h5>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal"><i class="bi bi-plus"></i> Tambah</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            @if($user->role != 'admin')
                            <tr>
                                <td>{{ $user->nama }}</td>
                                <td>{{ $user->username }}</td>
                                <td>
                                    @if($user->role == 'guru')
                                    <span class="badge bg-warning">Guru</span>
                                    @else
                                    <span class="badge bg-info">Siswa</span>
                                    @endif
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="editUser({{ $user->id_user }}, '{{ $user->nama }}', '{{ $user->username }}', '{{ $user->role }}')"><i class="bi bi-pencil"></i></button>
                                    <form action="{{ route('admin.user.delete', $user->id_user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Artikel Terpopuler (Like)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Judul Artikel</th>
                                <th>Likes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Tim Basket Juara</td>
                                <td><span class="badge bg-danger">89</span></td>
                            </tr>
                            <tr>
                                <td>Kunjungan Industri</td>
                                <td><span class="badge bg-danger">67</span></td>
                            </tr>
                            <tr>
                                <td>Metode Pembelajaran</td>
                                <td><span class="badge bg-danger">45</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm" id="laporan">
            <div class="card-header bg-white">
                <h5 class="mb-0">Buat Laporan</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.laporan.export') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jenis Laporan</label>
                            <select name="jenis_laporan" class="form-control" required>
                                <option value="artikel">Laporan Artikel</option>
                                <option value="user">Laporan User</option>
                                <option value="aktivitas">Laporan Aktivitas</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Dari Tanggal</label>
                            <input type="date" name="dari_tanggal" class="form-control" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Sampai Tanggal</label>
                            <input type="date" name="sampai_tanggal" class="form-control" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-download"></i> Export</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Kategori -->
<div class="modal fade" id="addKategoriModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div class="modal fade" id="editKategoriModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editKategoriForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" id="edit_nama_kategori" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.user.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-control" required>
                            <option value="guru">Guru</option>
                            <option value="siswa">Siswa</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit User -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editUserForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" id="edit_username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password (kosongkan jika tidak diubah)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" id="edit_role" class="form-control" required>
                            <option value="guru">Guru</option>
                            <option value="siswa">Siswa</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail Artikel -->
<div class="modal fade" id="detailArtikelModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-file-text"></i> Detail Artikel untuk Verifikasi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Artikel</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong><i class="bi bi-person"></i> Penulis:</strong>
                                        <p id="detail_penulis" class="mb-2 text-primary"></p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong><i class="bi bi-folder"></i> Kategori:</strong>
                                        <p id="detail_kategori" class="mb-2"></p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong><i class="bi bi-calendar"></i> Tanggal Dibuat:</strong>
                                        <p id="detail_tanggal" class="mb-2"></p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong><i class="bi bi-flag"></i> Status:</strong>
                                        <span class="badge bg-warning fs-6">Menunggu ACC</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="bi bi-image"></i> Gambar Artikel</h6>
                            </div>
                            <div class="card-body text-center">
                                <div id="detail_foto_container">
                                    <img id="detail_foto" src="" alt="Gambar Artikel" class="img-fluid rounded" style="max-height: 200px; display: none;">
                                    <div id="no_foto" class="text-muted">
                                        <i class="bi bi-image" style="font-size: 3rem;"></i>
                                        <p class="mt-2">Tidak ada gambar</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="bi bi-file-text"></i> Judul Artikel</h6>
                    </div>
                    <div class="card-body">
                        <h4 id="detail_judul" class="text-dark mb-0"></h4>
                    </div>
                </div>
                
                <div class="card border-0 shadow-sm mt-3">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="bi bi-file-earmark-text"></i> Isi Artikel Lengkap</h6>
                    </div>
                    <div class="card-body">
                        <div id="detail_konten" class="" style="max-height: 400px; overflow-y: auto; line-height: 1.6; font-size: 15px;"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Tutup</button>
                <button type="button" class="btn btn-danger" onclick="rejectFromModal()"><i class="bi bi-x-circle"></i> Tolak</button>
                <button type="button" class="btn btn-success" id="accFromModal"><i class="bi bi-check-circle"></i> ACC & Publikasikan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Artikel -->
<div class="modal fade" id="addArtikelModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Artikel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="id_kategori" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id_kategori }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Isi Artikel</label>
                        <textarea name="isi" class="form-control" rows="8" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto (Opsional)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Artikel -->
<div class="modal fade" id="editArtikelModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editArtikelForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Artikel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="judul" id="edit_judul_artikel" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="id_kategori" id="edit_kategori_artikel" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id_kategori }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Isi Artikel</label>
                        <textarea name="isi" id="edit_isi_artikel" class="form-control" rows="8" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto (Opsional - kosongkan jika tidak diubah)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editKategori(id, nama) {
    document.getElementById('editKategoriForm').action = '/admin/kategori/' + id;
    document.getElementById('edit_nama_kategori').value = nama;
    new bootstrap.Modal(document.getElementById('editKategoriModal')).show();
}

function editUser(id, nama, username, role) {
    document.getElementById('editUserForm').action = '/admin/user/' + id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_username').value = username;
    document.getElementById('edit_role').value = role;
    new bootstrap.Modal(document.getElementById('editUserModal')).show();
}

function editArtikel(id, judul, isi, kategori) {
    document.getElementById('editArtikelForm').action = '/admin/artikel/' + id;
    document.getElementById('edit_judul_artikel').value = judul;
    document.getElementById('edit_isi_artikel').value = isi;
    document.getElementById('edit_kategori_artikel').value = kategori;
    new bootstrap.Modal(document.getElementById('editArtikelModal')).show();
}

let currentArtikelId = null;

function viewArtikel(id, judul, konten, penulis, kategori, tanggal, foto) {
    currentArtikelId = id;
    document.getElementById('detail_judul').textContent = judul;
    document.getElementById('detail_konten').innerHTML = konten.replace(/\n/g, '<br>');
    document.getElementById('detail_penulis').textContent = penulis;
    document.getElementById('detail_kategori').innerHTML = '<span class="badge bg-secondary">' + kategori + '</span>';
    document.getElementById('detail_tanggal').textContent = tanggal;
    
    // Handle foto
    const fotoImg = document.getElementById('detail_foto');
    const noFoto = document.getElementById('no_foto');
    
    if (foto && foto.trim() !== '') {
        fotoImg.src = '/artikel/image/' + foto;
        fotoImg.style.display = 'block';
        noFoto.style.display = 'none';
        
        // Handle error jika gambar tidak ditemukan
        fotoImg.onerror = function() {
            this.style.display = 'none';
            noFoto.style.display = 'block';
        };
    } else {
        fotoImg.style.display = 'none';
        noFoto.style.display = 'block';
    }
    
    new bootstrap.Modal(document.getElementById('detailArtikelModal')).show();
}

function rejectFromModal() {
    if (currentArtikelId && confirm('Tolak artikel ini? Artikel akan dikembalikan ke status draft.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/artikel/' + currentArtikelId + '/reject';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        form.appendChild(csrfToken);
        document.body.appendChild(form);
        form.submit();
    }
}

document.getElementById('accFromModal').addEventListener('click', function() {
    if (currentArtikelId && confirm('ACC artikel ini untuk dipublikasikan?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/artikel/' + currentArtikelId + '/approve';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        form.appendChild(csrfToken);
        document.body.appendChild(form);
        form.submit();
    }
});
</script>
@endsection
