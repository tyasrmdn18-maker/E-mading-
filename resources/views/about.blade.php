@extends('layouts.app')

@section('content')
<section id="page-title" class="page-title" style="padding: 100px 0 50px; background: #f8f9fa;">
    <div class="container">
        <h1>About Us</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">About</li>
            </ol>
        </nav>
    </div>
</section>
                        <button class="btn btn-outline-secondary" onclick="window.history.back()">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </button>
<section id="about" class="about section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row align-items-center">
            <div class="col-lg-6 order-2 order-lg-1" data-aos="fade-right" data-aos-delay="200">
                <div class="content">
                    <h2 class="section-heading mb-4">SMK Bakti Nusantara 666</h2>
                    <p class="lead-text mb-4">SMK Bakti Nusantara 666 merupakan sekolah menengah kejuruan swasta yang terletak di JL. PERCOBAAN KM. 17 NO. 65 CILEUNYI, CIMEKAR, KEC. CILEUNYI, KAB. BANDUNG, PROV. JAWA BARAT.
                  SMK Bakti Nusantara 666 memiliki area seluas 9.150 m² dengan fasilitas yang mendukung proses belajar mengajar, termasuk akses internet untuk menunjang kegiatan digital siswa. Dengan sistem full day school selama 6 hari, sekolah ini memberikan waktu belajar yang optimal bagi pengembangan kompetensi akademik dan keterampilan. Berada di bawah Yayasan Pendidikan Dasar dan Menengah Bakti Nusantara 666, sekolah ini berkomitmen menyediakan pendidikan berkualitas melalui berbagai jurusan yang relevan dengan kebutuhan dunia kerja. Informasi lebih lanjut dapat diakses melalui website smkbn666.sch.id atau menghubungi 022-63730220    </p>
                    <p class="description-text mb-5"></p>
                </div>
            </div>

            <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-left" data-aos-delay="200">
                <div class="image-section">
                    <div class="main-image">
                        <img src="{{ asset('img/pk.jpg') }}" alt="Construction project showcase" class="img-fluid" style="max-height: 400px; object-fit: cover; border-radius: 10px;">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection