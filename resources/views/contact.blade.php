@extends('layouts.app')

@section('title', 'Contact - iConstruction')
@section('description', 'Get in touch with our construction team for your project needs')

@section('content')
<section class="page-title">
    <div class="container">
        <h1>Contact Us</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Contact</li>
            </ol>
        </nav>
    </div>
</section>

<section class="contact section" style="padding: 60px 0;">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-6">
                <div class="info-item d-flex" style="margin-bottom: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px;">
                    <i class="bi bi-geo-alt flex-shrink-0" style="font-size: 24px; color: #2c3e50; margin-right: 15px; margin-top: 5px;"></i>
                    <div>
                        <h3 style="color: #1a1a1a; margin-bottom: 10px;">Address</h3>
                        <p style="color: #666; margin: 0;">A108 Adam Street, New York, NY 535022</p>
                    </div>
                </div>
                
                <div class="info-item d-flex" style="margin-bottom: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px;">
                    <i class="bi bi-telephone flex-shrink-0" style="font-size: 24px; color: #2c3e50; margin-right: 15px; margin-top: 5px;"></i>
                    <div>
                        <h3 style="color: #1a1a1a; margin-bottom: 10px;">Call Us</h3>
                        <p style="color: #666; margin: 0;">+1 5589 55488 55</p>
                    </div>
                </div>
                
                <div class="info-item d-flex" style="margin-bottom: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px;">
                    <i class="bi bi-envelope flex-shrink-0" style="font-size: 24px; color: #2c3e50; margin-right: 15px; margin-top: 5px;"></i>
                    <div>
                        <h3 style="color: #1a1a1a; margin-bottom: 10px;">Email Us</h3>
                        <p style="color: #666; margin: 0;">info@example.com</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <form action="{{ route('contact.send') }}" method="post" class="php-email-form" style="background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 16px rgba(0,0,0,0.1);">
                    @csrf
                    <div class="row gy-4">
                        <div class="col-md-6">
                            <input type="text" name="name" class="form-control" placeholder="Your Name" required style="padding: 12px 15px; border: 1px solid #ddd; border-radius: 5px;">
                        </div>
                        <div class="col-md-6">
                            <input type="email" class="form-control" name="email" placeholder="Your Email" required style="padding: 12px 15px; border: 1px solid #ddd; border-radius: 5px;">
                        </div>
                        <div class="col-12">
                            <input type="text" class="form-control" name="subject" placeholder="Subject" required style="padding: 12px 15px; border: 1px solid #ddd; border-radius: 5px;">
                        </div>
                        <div class="col-12">
                            <textarea class="form-control" name="message" rows="6" placeholder="Message" required style="padding: 12px 15px; border: 1px solid #ddd; border-radius: 5px; resize: vertical;"></textarea>
                        </div>
                        <div class="col-12 text-center">
                            <button type="submit" style="background: #2c3e50; color: white; padding: 12px 30px; border: none; border-radius: 5px; font-weight: 500; cursor: pointer; transition: background 0.3s;">Send Message</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection