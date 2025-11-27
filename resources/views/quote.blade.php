@extends('layouts.app')

@section('title', 'Request Quote - iConstruction')
@section('description', 'Request a quote for your construction project')

@section('content')
<section class="page-title">
    <div class="container">
        <h1>Request Quote</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Quote</li>
            </ol>
        </nav>
    </div>
</section>

<section class="quote section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <form action="{{ route('quote.send') }}" method="post" class="php-email-form">
                    @csrf
                    <div class="row gy-4">
                        <div class="col-md-6">
                            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="col-md-6">
                            <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                        </div>
                        <div class="col-md-6">
                            <input type="tel" class="form-control" name="phone" placeholder="Your Phone" required>
                        </div>
                        <div class="col-md-6">
                            <select name="service" class="form-control" required>
                                <option value="">Select Service</option>
                                <option value="commercial">Commercial Construction</option>
                                <option value="residential">Residential Projects</option>
                                <option value="renovation">Renovation & Remodeling</option>
                                <option value="consulting">Project Consulting</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <input type="text" class="form-control" name="project_location" placeholder="Project Location" required>
                        </div>
                        <div class="col-12">
                            <textarea class="form-control" name="project_details" rows="6" placeholder="Project Details" required></textarea>
                        </div>
                        <div class="col-12 text-center">
                            <button type="submit">Request Quote</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection