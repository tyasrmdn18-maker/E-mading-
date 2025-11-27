@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section id="hero" class="hero section dark-background">

  <div class="hero-video-container">
    <img src="{{ asset('img/bn.jpg') }}" alt="Hero Background" style="width: 100%;  height: 100%; object-fit: cover;">
    <div class="hero-overlay"></div>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row justify-content-center text-center">
      <div class="col-lg-8">
        <div class="hero-content">
          <h1 data-aos="fade-up" data-aos-delay="200">InfoKita</h1>
          <p data-aos="fade-up" data-aos-delay="300">E-mading SMK BAKTINUSANTARA 666</p>
          <div class="hero-search" data-aos="fade-up" data-aos-delay="400">
            <form action="{{ route('home') }}#articles" method="GET">
              <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Cari artikel..." value="{{ request('q') }}">
                <button class="btn btn-primary" type="submit">
                  <i class="bi bi-search"></i>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div>

</section><!-- /Hero Section -->

<!-- Featured Articles Section -->
<section id="featured" class="featured section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="section-title" data-aos="fade-up">
      <h2>Artikel Terbaru</h2>
      <p>Temukan berita dan informasi terkini dari sekolah kami</p>
    </div>

    <div class="row g-4">
      <!-- Featured Article -->
      @if($artikels->isNotEmpty())
      <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
        <div class="featured-article-card">
          <div class="article-image">
            <img src="{{ asset('img/magazine/' . $artikels->first()->foto) }}" alt="{{ $artikels->first()->judul }}" class="img-fluid">
            <div class="article-badge">Featured</div>
          </div>
          <div class="article-content">
            <div class="article-meta">
              <span class="category">{{ $artikels->first()->kategori->nama_kategori }}</span>
              <span class="date"><i class="bi bi-calendar"></i> {{ $artikels->first()->created_at ? $artikels->first()->created_at->format('d M Y') : 'N/A' }}</span>
            </div>
            <h3 class="article-title">{{ $artikels->first()->judul }}</h3>
            <p class="article-excerpt">{{ Str::limit($artikels->first()->isi, 200) }}</p>
            <div class="article-footer">
              <div class="author">
                <span>Oleh: {{ $artikels->first()->user->nama }}</span>
              </div>
              <div>
                <form action="{{ route('artikel.like', $artikels->first()->id_artikel) }}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-sm btn-outline-danger me-2">
                    <i class="bi bi-heart-fill"></i> {{ $artikels->first()->likes ?? 0 }}
                  </button>
                </form>
                <a href="{{ route('artikel.show', $artikels->first()->id_artikel) }}" class="read-more">
                  Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endif

      <!-- Sidebar Articles -->
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
        <div class="sidebar-articles">
          <h4 class="sidebar-title">Artikel Populer</h4>
          
          @foreach($artikelPopuler as $artikel)
          <div class="sidebar-article-item">
            <div class="sidebar-article-image">
              <img src="{{ asset('img/magazine/' . $artikel->foto) }}" alt="{{ $artikel->judul }}" class="img-fluid">
            </div>
            <div class="sidebar-article-content">
              <h5>{{ Str::limit($artikel->judul, 50) }}</h5>
              <div class="article-meta">
                <span class="date">{{ $artikel->created_at ? $artikel->created_at->format('d M Y') : 'N/A' }}</span>
                <span class="views"><i class="bi bi-heart-fill text-danger"></i> {{ $artikel->likes ?? 0 }}</span>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>

  </div>

</section><!-- /Featured Articles Section -->

<!-- Categories Section -->
<section id="categories" class="categories section light-background">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="section-title" data-aos="fade-up">
      <h2>Kategori Artikel</h2>
      <p>Jelajahi artikel berdasarkan kategori yang diminati</p>
    </div>

    <div class="row g-4">

      @php
        $icons = ['bi-book', 'bi-trophy', 'bi-people', 'bi-megaphone', 'bi-newspaper', 'bi-star', 'bi-lightbulb', 'bi-heart'];
      @endphp

      @foreach($kategoris as $index => $kategori)
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ 200 + ($index * 50) }}">
        <div class="category-card">
          <div class="category-icon">
            <i class="bi {{ $icons[$index % count($icons)] }}"></i>
          </div>
          <h4>{{ $kategori->nama_kategori }}</h4>
          <p>Artikel kategori {{ strtolower($kategori->nama_kategori) }}</p>
          <a href="{{ route('kategori.show', $kategori->id_kategori) }}" class="category-link">
            Lihat Artikel <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
      @endforeach

    </div>

  </div>

</section><!-- /Categories Section -->

<!-- Latest Articles Section -->
<section id="articles" class="articles section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="section-title" data-aos="fade-up">
      <h2>Artikel</h2>
      <p>Update terbaru dari berbagai kategori</p>
    </div>

    <div class="row g-4">

      @forelse($artikels as $artikel)
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="article-card" style="height: 450px; display: flex; flex-direction: column;">
          <div class="article-image">
            <img src="{{ asset('img/magazine/' . $artikel->foto) }}" alt="{{ $artikel->judul }}" class="img-fluid">
            <div class="article-category">{{ $artikel->kategori->nama_kategori }}</div>
          </div>
          <div class="article-content" style="flex-grow: 1; display: flex; flex-direction: column;">
            <div class="article-meta">
              <span class="date"><i class="bi bi-calendar"></i> {{ $artikel->created_at ? $artikel->created_at->format('d M Y') : 'N/A' }}</span>
              <span class="views"><i class="bi bi-eye"></i> {{ rand(50, 200) }}</span>
            </div>
            <h4 class="article-title" style="height: 60px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">{{ Str::limit($artikel->judul, 80) }}</h4>
            <div class="article-footer" style="margin-top: auto;">
              <div class="d-flex justify-content-between align-items-center">
                @if(isset($artikel->id_artikel))
                <form action="{{ route('artikel.like', $artikel->id_artikel) }}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-heart-fill"></i> {{ $artikel->likes ?? 0 }} Suka
                  </button>
                </form>
                <a href="{{ route('artikel.show', $artikel->id_artikel) }}" class="read-more">
                  Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                </a>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
      @empty
      <div class="col-12 text-center">
        <p class="text-muted">Tidak ada artikel yang ditemukan.</p>
      </div>
      @endforelse

    </div>

    <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="400">
      <a href="{{ route('home') }}#articles" class="btn btn-primary me-2">
        <span>Lihat Semua Artikel</span>
        <i class="bi bi-arrow-right"></i>
      </a>
      <a href="{{ route('artikel.download.all') }}" class="btn btn-success">
        <i class="bi bi-download"></i> Download Semua Artikel
      </a>
    </div>

  </div>

</section><!-- /Latest Articles Section -->

<!-- About School Section -->
<section id="about-school" class="about-school section light-background">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row align-items-center">

      <div class="col-lg-6 order-2 order-lg-1" data-aos="fade-right" data-aos-delay="200">
        <div class="content">
          <h2 class="section-heading mb-4">Tentang SMK BAKTINUSANTARA 666</h2>
          <p class="lead-text mb-4">SMK BAKTINUSANTARA 666 adalah lembaga pendidikan kejuruan yang berkomitmen untuk menghasilkan lulusan yang kompeten, berkarakter, dan siap bersaing di dunia kerja.</p>
          <p class="description-text mb-5">Dengan fasilitas yang lengkap dan tenaga pengajar yang berpengalaman, kami menyediakan pendidikan berkualitas yang mengintegrasikan teori dan praktik untuk mempersiapkan siswa menghadapi tantangan di era digital.</p>

          <div class="stats-grid">
            <div class="stat-item" data-aos="fade-up" data-aos-delay="300">
              <div class="stat-number">1,200+</div>
              <div class="stat-label">Siswa Aktif</div>
            </div>
            <div class="stat-item" data-aos="fade-up" data-aos-delay="350">
              <div class="stat-number">85+</div>
              <div class="stat-label">Tenaga Pengajar</div>
            </div>
            <div class="stat-item" data-aos="fade-up" data-aos-delay="400">
              <div class="stat-number">12</div>
              <div class="stat-label">Program Keahlian</div>
            </div>
          </div>

          <div class="cta-section" data-aos="fade-up" data-aos-delay="450">
            <a href="{{ route('about') }}" class="cta-link">
              Pelajari Lebih Lanjut
              <i class="bi bi-arrow-right ms-2"></i>
            </a>
          </div>
        </div>
      </div>

      <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-left" data-aos-delay="200">
        <div class="image-section">
          <div class="main-image">
            <img src="{{ asset('img/magazine/school-building.jpg') }}" alt="SMK BAKTINUSANTARA 666" class="img-fluid">
          </div>
          <div class="floating-badge" data-aos="zoom-in" data-aos-delay="500">
            <div class="badge-content">
              <i class="bi bi-award"></i>
              <div class="badge-text">
                <span class="badge-title">Sekolah Berprestasi</span>
                <span class="badge-subtitle">Sejak 1995</span>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

  </div>

</section><!-- /About School Section -->

<!-- Newsletter Section -->
<section id="newsletter" class="newsletter section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row justify-content-center">

      <div class="col-lg-8 text-center">
        <div class="newsletter-content">
          <h2>Berlangganan Newsletter</h2>
          <p>Dapatkan update terbaru tentang kegiatan sekolah, pengumuman penting, dan artikel menarik langsung di email Anda.</p>
          
          <form action="#" method="POST" class="newsletter-form">
            @csrf
            <div class="input-group">
              <input type="email" name="email" class="form-control" placeholder="Masukkan alamat email Anda" required>
              <button class="btn btn-primary" type="submit">
                <span>Berlangganan</span>
                <i class="bi bi-send"></i>
              </button>
            </div>
            <div class="form-text">
              Dengan berlangganan, Anda menyetujui <a href="{{ route('services') }}">kebijakan privasi</a> kami.
            </div>
          </form>
        </div>
      </div>

    </div>

  </div>

</section><!-- /Newsletter Section -->

<!-- Events Section -->
<!-- <section id="events" class="events section light-background">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="section-title" data-aos="fade-up">
      <h2>Kegiatan Mendatang</h2>
      <p>Jadwal acara dan kegiatan sekolah dalam waktu dekat</p>
    </div>

    <div class="row g-4">

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="event-card">
          <div class="event-date">
            <span class="event-day">25</span>
            <span class="event-month">MAR</span>
          </div>
          <div class="event-content">
            <h4 class="event-title">Seminar Kewirausahaan</h4>
            <p class="event-description">Seminar tentang peluang bisnis di era digital dengan pembicara dari industri.</p>
            <div class="event-meta">
              <span class="event-time"><i class="bi bi-clock"></i> 09.00 - 12.00 WIB</span>
              <span class="event-location"><i class="bi bi-geo-alt"></i> Aula Sekolah</span>
            </div>
            <a href="{{ route('services') }}" class="event-link">Detail Acara</a>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="250">
        <div class="event-card">
          <div class="event-date">
            <span class="event-day">30</span>
            <span class="event-month">MAR</span>
          </div>
          <div class="event-content">
            <h4 class="event-title">Lomba Cerdas Cermat</h4>
            <p class="event-description">Kompetisi cerdas cermat antar kelas untuk meningkatkan wawasan siswa.</p>
            <div class="event-meta">
              <span class="event-time"><i class="bi bi-clock"></i> 08.00 - 15.00 WIB</span>
              <span class="event-location"><i class="bi bi-geo-alt"></i> Lapangan Sekolah</span>
            </div>
            <a href="{{ route('services') }}" class="event-link">Detail Acara</a>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="event-card">
          <div class="event-date">
            <span class="event-day">5</span>
            <span class="event-month">APR</span>
          </div>
          <div class="event-content">
            <h4 class="event-title">Pameran Karya Siswa</h4>
            <p class="event-description">Pameran hasil karya siswa dari berbagai jurusan untuk menunjukkan kreativitas.</p>
            <div class="event-meta">
              <span class="event-time"><i class="bi bi-clock"></i> 10.00 - 16.00 WIB</span>
              <span class="event-location"><i class="bi bi-geo-alt"></i> Gedung Serba Guna</span>
            </div>
            <a href="{{ route('services') }}" class="event-link">Detail Acara</a>
          </div>
        </div>
      </div>

    </div>

    <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="400">
      <button onclick="document.getElementById('events').scrollIntoView({behavior: 'smooth'})" class="btn btn-outline-primary">
        <span>Lihat Semua Kegiatan</span>
        <i class="bi bi-calendar-event"></i>
      </button>
    </div>

  </div> -->

</section><!-- /Events Section -->
@endsection
