@extends('layouts.app')

@section('content')
@include('partials.header')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mt-5" role="alert" style="margin-top: 80px !important;">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show mt-5" role="alert" style="margin-top: 80px !important;">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="container mt-5 pt-5">
    <div class="row">
        <div class="col-12">
            <h1>Dashboard Guru / Pembina Mading</h1>
            <p>Selamat datang, {{ Auth::user()->nama }}</p>
            
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="bi bi-file-text" style="font-size: 2rem; color: #2c3e50;"></i>
                            <h5 class="mt-2">Artikel Saya</h5>
                            <h2 style="color: #2c3e50;">{{ $totalArtikel }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="bi bi-chat-dots" style="font-size: 2rem; color: #2c3e50;"></i>
                            <!-- <h5 class="mt-2">Komentar Baru</h5>
                            <h2 style="color: #2c3e50;">{{ $totalKomentar }}</h2> -->
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="bi bi-clock-history" style="font-size: 2rem; color: #2c3e50;"></i>
                            <h5 class="mt-2">Artikel Siswa Menunggu</h5>
                            <h2 style="color: #2c3e50;">{{ $artikelSiswaPending->count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="bi bi-eye" style="font-size: 2rem; color: #2c3e50;"></i>
                            <h5 class="mt-2">Total Likes</h5>
                            <h2 style="color: #2c3e50;">{{ $artikels->sum('likes') }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Tulis Artikel Baru</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('guru.artikel.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Judul Artikel</label>
                                    <input type="text" name="judul" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Kategori</label>
                                    <select name="kategori" class="form-control" required>
                                        <option value="">Pilih Kategori</option>
                                        @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id_kategori }}">{{ $kategori->nama_kategori }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Isi Artikel</label>
                                    <textarea name="isi" class="form-control" rows="6" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Gambar</label>
                                    <input type="file" name="gambar" class="form-control" accept="image/*">
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send"></i> Publikasikan Artikel
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Artikel Saya</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Judul</th>
                                            <th>Kategori</th>
                                            <th>Status</th>
                                            <th>Views</th>
                                            <!-- <th>Komentar</th> -->
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($artikels as $artikel)
                                        <tr>
                                            <td>{{ Str::limit($artikel->judul, 40) }}</td>
                                            <td>{{ $artikel->kategori->nama_kategori }}</td>
                                            <td>
                                @if($artikel->status == 'publish')
                                <span class="badge bg-success">Dipublikasi</span>
                                @elseif($artikel->status == 'pending')
                                <span class="badge bg-warning">Menunggu</span>
                                @else
                                <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                                            <td>{{ rand(50, 200) }}</td>
                                            <td>0</td>
                                            <td>
                                                <button class="btn btn-sm btn-warning" onclick="editArtikel({{ $artikel->id_artikel }}, {{ json_encode($artikel->judul) }}, {{ $artikel->id_kategori }}, {{ json_encode($artikel->isi) }})"><i class="bi bi-pencil"></i> Edit</button>
                                                <form action="{{ route('guru.artikel.delete', $artikel->id_artikel) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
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
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Setujui Artikel Siswa</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Judul</th>
                                            <th>Penulis</th>
                                            <th>Kategori</th>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($artikelSiswaPending as $artikel)
                                        <tr>
                                            <td>{{ Str::limit($artikel->judul, 40) }}</td>
                                            <td>{{ $artikel->user->nama }}</td>
                                            <td>{{ $artikel->kategori->nama_kategori }}</td>
                                            <td>{{ $artikel->created_at->format('d M Y') }}</td>
                                            <td>
                                                <button class="btn btn-sm btn-info" onclick="previewArtikel('{{ $artikel->judul }}', '{{ $artikel->user->nama }}', '{{ $artikel->kategori->nama_kategori }}', '{{ $artikel->foto }}', '{{ addslashes($artikel->isi) }}', '{{ $artikel->created_at->format('d M Y') }}')"><i class="bi bi-eye"></i> Preview</button>
                                                <form action="{{ route('admin.artikel.approve', $artikel->id_artikel) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button class="btn btn-sm btn-success" onclick="return confirm('Setujui artikel ini?')"><i class="bi bi-check"></i> Setujui</button>
                                                </form>
                                                <form action="{{ route('admin.artikel.reject', $artikel->id_artikel) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Tolak artikel ini?')"><i class="bi bi-x"></i> Tolak</button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="5" class="text-center">Tidak ada artikel siswa yang menunggu persetujuan</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Komentar Terbaru</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                @forelse($komentarTerbaru as $komentar)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="mb-1">{{ Str::limit($komentar->artikel->judul, 50) }}</h6>
                                        <small>{{ $komentar->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-1"><strong>{{ $komentar->user->nama }}:</strong> {{ Str::limit($komentar->isi_komentar, 100) }}</p>
                                    <a href="{{ route('artikel.show', $komentar->id_artikel) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Lihat Artikel</a>
                                </div>
                                @empty
                                <div class="list-group-item text-center">Belum ada komentar</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</div>

<!-- Modal Edit Artikel -->
<div class="modal fade" id="editArtikelModal" tabindex="-1">
    <div class="modal-dialog">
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
                        <label class="form-label">Judul Artikel</label>
                        <input type="text" name="judul" id="edit_judul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" id="edit_kategori" class="form-control" required>
                            @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id_kategori }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Isi Artikel</label>
                        <textarea name="isi" id="edit_isi" class="form-control" rows="6" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar (kosongkan jika tidak diubah)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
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

<!-- Modal Preview Artikel -->
<div class="modal fade" id="previewArtikelModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="preview_judul"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <span class="badge bg-primary" id="preview_kategori"></span>
                </div>
                <div class="mb-3 text-muted">
                    <small><i class="bi bi-person"></i> <span id="preview_penulis"></span></small>
                    <small class="ms-3"><i class="bi bi-calendar"></i> <span id="preview_tanggal"></span></small>
                </div>
                <div class="mb-3 text-center" id="preview_image_container" style="display:none;">
                    <img id="preview_foto" src="" class="img-fluid rounded" style="max-height: 400px;">
                </div>
                <div id="preview_isi" style="white-space: pre-line; line-height: 1.8;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function editArtikel(id, judul, kategori, isi) {
    document.getElementById('editArtikelForm').action = '/guru/artikel/' + id;
    document.getElementById('edit_judul').value = judul;
    document.getElementById('edit_kategori').value = kategori;
    document.getElementById('edit_isi').value = isi;
    new bootstrap.Modal(document.getElementById('editArtikelModal')).show();
}

function previewArtikel(judul, penulis, kategori, foto, isi, tanggal) {
    document.getElementById('preview_judul').textContent = judul;
    document.getElementById('preview_penulis').textContent = penulis;
    document.getElementById('preview_kategori').textContent = kategori;
    document.getElementById('preview_tanggal').textContent = tanggal;
    document.getElementById('preview_isi').textContent = isi;
    
    if(foto && foto !== 'default.jpg') {
        document.getElementById('preview_foto').src = '/img/magazine/' + foto;
        document.getElementById('preview_image_container').style.display = 'block';
    } else {
        document.getElementById('preview_image_container').style.display = 'none';
    }
    
    new bootstrap.Modal(document.getElementById('previewArtikelModal')).show();
}
</script>

@endsection