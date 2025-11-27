@extends('layouts.app')

@section('content')
@include('partials.header')

<div class="container mt-5 pt-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <article class="artikel-detail">
                <div class="artikel-header mb-4">
                    <span class="badge bg-primary mb-3">{{ $artikel->kategori->nama_kategori }}</span>
                    <h1 class="artikel-title">{{ $artikel->judul }}</h1>
                    <div class="artikel-meta d-flex align-items-center gap-3 text-muted mb-4">
                        <span><i class="bi bi-person"></i> {{ $artikel->user->nama }}</span>
                        <span><i class="bi bi-calendar"></i> {{ $artikel->created_at ? $artikel->created_at->format('d M Y') : 'N/A' }}</span>
                        <span><i class="bi bi-heart-fill text-danger"></i> {{ $artikel->likes }} Suka</span>
                    </div>
                </div>

                @if($artikel->foto)
                <div class="artikel-image mb-4 text-center">
                    <img src="{{ url('img/magazine/' . $artikel->foto) }}" alt="{{ $artikel->judul }}" class="img-fluid rounded" style="max-width: 100%; height: 500px; object-fit: cover;" onerror="console.log('Image failed to load: {{ $artikel->foto }}'); this.style.display='none';">
                </div>
                @endif

                <div class="artikel-content mb-5">
                    <p style="white-space: pre-line; line-height: 1.8; font-size: 1.1rem;">{{ $artikel->isi }}</p>
                </div>

                <div class="artikel-actions mb-5">
                    <form action="{{ route('artikel.like', $artikel->id_artikel) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-heart-fill"></i> {{ $artikel->likes ?? 0 }} Suka
                        </button>
                    </form>
                    <a href="{{ route('artikel.download', $artikel->id_artikel) }}" class="btn btn-outline-success">
                        <i class="bi bi-download"></i> Download
                    </a>
                    <button class="btn btn-outline-secondary" onclick="window.history.back()">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </button>
                </div>

                <div class="artikel-share mb-5">
                    <h5>Bagikan Artikel:</h5>
                    <div class="d-flex gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('artikel.show', $artikel->id_artikel)) }}" target="_blank" class="btn btn-sm btn-primary"><i class="bi bi-facebook"></i> Facebook</a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('artikel.show', $artikel->id_artikel)) }}&text={{ urlencode($artikel->judul) }}" target="_blank" class="btn btn-sm btn-info"><i class="bi bi-twitter"></i> Twitter</a>
                        <a href="https://wa.me/?text={{ urlencode($artikel->judul . ' - ' . route('artikel.show', $artikel->id_artikel)) }}" target="_blank" class="btn btn-sm btn-success"><i class="bi bi-whatsapp"></i> WhatsApp</a>
                    </div>
                </div>
            </article>

            <div class="artikel-related mt-5">
                <h4 class="mb-4">Artikel Terkait</h4>
                <div class="row">
                    @foreach($artikelTerkait as $related)
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            @if($related->foto)
                            <img src="{{ url('img/magazine/' . $related->foto) }}" class="card-img-top" alt="{{ $related->judul }}" style="height: 200px; object-fit: cover;" onerror="console.log('Related image failed: {{ $related->foto }}'); this.parentElement.style.display='none';">
                            @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                            </div>
                            @endif
                            <div class="card-body">
                                <h6 class="card-title">{{ Str::limit($related->judul, 60) }}</h6>
                                <p class="card-text text-muted small">{{ $related->created_at ? $related->created_at->format('d M Y') : 'N/A' }}</p>
                                <a href="{{ route('artikel.show', $related->id_artikel) }}" class="btn btn-sm btn-outline-primary">Baca</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.footer')
@endsection
