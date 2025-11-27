@extends('layouts.app')

@section('content')
<section class="page-title" style="padding: 100px 0 50px; background: #f8f9fa;">
    <div class="container">
        <h1>Our Services</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Services</li>
            </ol>
        </nav>
    </div>
</section>

<section id="services" class="services section light-background">
    <div class="container section-title" data-aos="fade-up">
        <h2>Services</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="services-grid">
            <div class="service-item" data-aos="fade-up" data-aos-delay="150">
                <div class="service-number">01</div>
                <div class="service-icon">
                    <i class="bi bi-buildings"></i>
                </div>
                <h3>Commercial Construction</h3>
                <p>Comprehensive commercial building solutions from office complexes to retail spaces, delivered with precision and expertise.</p>
                <a href="#" class="service-cta">
                    <span>Explore Service</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="service-item" data-aos="fade-up" data-aos-delay="200">
                <div class="service-number">02</div>
                <div class="service-icon">
                    <i class="bi bi-house-heart"></i>
                </div>
                <h3>Residential Projects</h3>
                <p>Custom home construction and renovation services that transform your vision into reality with attention to every detail.</p>
                <a href="#" class="service-cta">
                    <span>Explore Service</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="service-item featured" data-aos="fade-up" data-aos-delay="250">
                <div class="featured-badge">Premium</div>
                <div class="service-number">03</div>
                <div class="service-icon">
                    <i class="bi bi-gear-wide-connected"></i>
                </div>
                <h3>Design Build Services</h3>
                <p>Integrated approach combining architectural design and construction expertise for seamless project delivery.</p>
                <a href="{{ route('quote') }}" class="service-cta">
                    <span>Get Quote</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="service-item" data-aos="fade-up" data-aos-delay="300">
                <div class="service-number">04</div>
                <div class="service-icon">
                    <i class="bi bi-clipboard2-check"></i>
                </div>
                <h3>Project Consulting</h3>
                <p>Expert guidance through every phase of construction with strategic planning and professional oversight.</p>
                <a href="#" class="service-cta">
                    <span>Explore Service</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="service-item" data-aos="fade-up" data-aos-delay="350">
                <div class="service-number">05</div>
                <div class="service-icon">
                    <i class="bi bi-tools"></i>
                </div>
                <h3>Renovation & Remodeling</h3>
                <p>Transform existing spaces with modern upgrades while preserving structural integrity and aesthetic appeal.</p>
                <a href="#" class="service-cta">
                    <span>Explore Service</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="service-item" data-aos="fade-up" data-aos-delay="400">
                <div class="service-number">06</div>
                <div class="service-icon">
                    <i class="bi bi-arrows-fullscreen"></i>
                </div>
                <h3>Site Development</h3>
                <p>Complete site preparation including excavation, grading, and utility installation for optimal project foundation.</p>
                <a href="#" class="service-cta">
                    <span>Explore Service</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection