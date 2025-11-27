@extends('layouts.app')

@section('content')
@include('partials.header')

<div class="container mt-5 pt-5">
    <div class="row">
        <div class="col-12">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif
            
            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            
            <h1>Dashboard Siswa</h1>
            <p>Selamat datang, {{ Auth::user()->nama }}</p>
            
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="bi bi-file-text" style="font-size: 2rem; color: #2c3e50;"></i>
                            <h5 class="mt-2">Artikel Saya</h5>
                            <h2 style="color: #2c3e50;">5</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="bi bi-clock-history" style="font-size: 2rem; color: #2c3e50;"></i>
                            <h5 class="mt-2">Menunggu Persetujuan</h5>
                            <h2 style="color: #2c3e50;">2</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="bi bi-check-circle" style="font-size: 2rem; color: #2c3e50;"></i>
                            <h5 class="mt-2">Dipublikasi</h5>
                            <h2 style="color: #2c3e50;">3</h2>
                        </div>
                    </div>
                </div>
               

            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Buat Artikel Baru</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('siswa.artikel.store') }}" method="POST" enctype="multipart/form-data">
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
                                    <i class="bi bi-send"></i> Kirim Artikel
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
                                            <th>Tanggal</th>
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
                                                @else
                                                <span class="badge bg-warning">Menunggu</span>
                                                @endif
                                            </td>
                                            <td>{{ $artikel->created_at ? $artikel->created_at->format('d M Y') : 'N/A' }}</td>
                                            <td>
                                                @if($artikel->status == 'publish')
                                                <a href="{{ route('artikel.show', $artikel->id_artikel) }}" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                                                @else
                                                <form action="{{ route('siswa.artikel.delete', $artikel->id_artikel) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                                </form>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="5" class="text-center">Belum ada artikel</td></tr>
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
                            <h5 class="mb-0">Artikel Terbaru</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <span class="badge bg-primary mb-2">Pendidikan</span>
                                            <h5 class="card-title">Metode Pembelajaran Inovatif</h5>
                                            <p class="card-text text-muted">Oleh: Guru A • 15 Mar 2023</p>
                                            <p class="card-text">Artikel tentang metode pembelajaran terbaru yang diterapkan di sekolah...</p>
                                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-book"></i> Baca Artikel</button>
                                            <!-- <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-chat"></i> 5 Komentar</button> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <span class="badge bg-success mb-2">Prestasi</span>
                                            <h5 class="card-title">Juara Olimpiade Sains Nasional</h5>
                                            <p class="card-text text-muted">Oleh: Guru B • 14 Mar 2023</p>
                                            <p class="card-text">Siswa kita berhasil meraih juara 1 dalam Olimpiade Sains Nasional...</p>
                                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-book"></i> Baca Artikel</button>
                                            <!-- <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-chat"></i> 8 Komentar</button> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <!-- <h5 class="mb-0">Komentar Saya</h5> -->
                        <!-- </div>
                        <div class="card-body">
                            <div class="list-group">
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="mb-1">Metode Pembelajaran Inovatif</h6>
                                        <small>1 hari lalu</small>
                                    </div>
                                    <p class="mb-1">Artikel yang sangat bermanfaat, terima kasih Bu/Pak!</p>
                                    <small class="text-muted">Oleh: Guru A</small>
                                </div>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="mb-1">Juara Olimpiade Sains Nasional</h6>
                                        <small>2 hari lalu</small>
                                    </div>
                                    <p class="mb-1">Selamat untuk para pemenang! Semoga bisa mengikuti jejak mereka.</p>
                                    <small class="text-muted">Oleh: Guru B</small>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection