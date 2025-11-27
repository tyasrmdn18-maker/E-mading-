@extends('layouts.app')

@section('content')
@include('partials.header')

<div class="container mt-5 pt-5">
    <div class="row">
        <div class="col-12">
            <div class="mb-4">
                <h1>{{ $kategori->nama_kategori }}</h1>
                <p class="text-muted">{{ $artikels->count() }} artikel ditemukan</p>
            </div>

            <div class="row g-4">
                @forelse($artikels as $artikel)
                <div class="col-lg-4 col-md-6">
                    <div class="article-card">
                        <div class="article-image">
                            <img src="{{ asset('img/magazine/' . $artikel->foto) }}" alt="{{ $artikel->judul }}" class="img-fluid">
                            <div class="article-category">{{ $artikel->kategori->nama_kategori }}</div>
                        </div>
                        <div class="article-content">
                            <div class="article-meta">
                                <span class="date"><i class="bi bi-calendar"></i> {{ $artikel->created_at ? $artikel->created_at->format('d M Y') : 'N/A' }}</span>
                                <span class="views"><i class="bi bi-eye"></i> {{ rand(50, 200) }}</span>
                            </div>
                            <h4 class="article-title">{{ $artikel->judul }}</h4>
                            <p class="article-excerpt">{{ Str::limit($artikel->isi, 100) }}</p>
                            <div class="article-footer">
                                <div class="d-flex justify-content-between align-items-center">
                                    <form action="{{ route('artikel.like', $artikel->id_artikel) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-heart-fill"></i> {{ $artikel->likes ?? 0 }} Suka
                                        </button>
                                    </form>
                                    <a href="{{ route('artikel.show', $artikel->id_artikel) }}" class="read-more">
                                        Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info">
                        Belum ada artikel dalam kategori ini.
                    </div>
                </div>
                @endforelse
            </div>

            <div class="mt-4">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

@include('partials.footer')
@endsection
