@extends('layouts.app')

@section('title','Home')

@section('content')

<!-- ===================== -->
<!-- FULL WIDTH SPORTS CAROUSEL (UNCHANGED) -->
<!-- ===================== -->
<div class="container-fluid p-0 w-100">
<div id="sportsCarousel" class="carousel slide carousel-fade hero-carousel" data-ride="carousel">

    <ol class="carousel-indicators">
        @foreach($carouselImages as $index => $image)
            <li data-target="#sportsCarousel"
                data-slide-to="{{ $index }}"
                class="{{ $index === 0 ? 'active' : '' }}">
            </li>
        @endforeach
    </ol>

    <div class="carousel-inner">
        @foreach($carouselImages as $index => $image)
            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                <img src="{{ asset($image) }}" class="d-block w-100 hero-img" alt="Sport Image">
            </div>
        @endforeach
    </div>

    <a class="carousel-control-prev" href="#sportsCarousel" data-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </a>
    <a class="carousel-control-next" href="#sportsCarousel" data-slide="next">
        <span class="carousel-control-next-icon"></span>
    </a>

</div>
</div>

<!-- ===================== -->
<!-- SPORTS SECTION (UNCHANGED) -->
<!-- ===================== -->
<div class="container my-5">
    <h2 class="text-center mb-4">Our Sports</h2>

    <div class="row">
        @foreach($sports as $sport)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ asset($sport['image']) }}"
                         class="card-img-top"
                         style="height:230px; object-fit:cover;"
                         alt="{{ $sport['name'] }}">

                    <div class="card-body text-center">
                        <h5 class="card-title">{{ $sport['name'] }}</h5>
                        <p class="card-text text-muted">
                            {{ $sport['description'] }}
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- ===================== -->
<!-- ABOUT SECTION (NEW) -->
<!-- ===================== -->
<div class="bg-light py-5" id="about">
    <div class="container">
        <div class="row align-items-center">

            <!-- Image -->
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="{{ asset('images/about/about-sports.png') }}"
                     class="img-fluid rounded shadow"
                     alt="About SportEye">
            </div>

            <!-- Content -->
            <div class="col-md-6">
                <h6 class="text-uppercase text-muted">About Us</h6>
                <h2 class="mb-3">We Build Athletes, Not Just Players</h2>
                <p>
                    SportEye is a modern sports intelligence platform connecting athletes
                    with professional experts, performance analytics, and training insights.
                </p>
                <p>
                    Our mission is to elevate sports performance using technology,
                    data-driven coaching, and real-world expertise.
                </p>
                <a href="#contact" class="btn btn-dark mt-2">
                    Wanna Know Me
                </a>
            </div>

        </div>
    </div>
</div>

<!-- ===================== -->
<!-- WHY CHOOSE US (UNCHANGED) -->
<!-- ===================== -->
<div class="bg-white py-5">
    <div class="container">
        <h2 class="text-center mb-4">Why Choose SportEye?</h2>

        <div class="row text-center">
            <div class="col-md-4">
                <i class="fas fa-user-tie fa-3x mb-3"></i>
                <h5>Expert Coaches</h5>
                <p>Certified professionals across all sports.</p>
            </div>

            <div class="col-md-4">
                <i class="fas fa-chart-line fa-3x mb-3"></i>
                <h5>Performance Analysis</h5>
                <p>Advanced insights to improve your game.</p>
            </div>

            <div class="col-md-4">
                <i class="fas fa-award fa-3x mb-3"></i>
                <h5>Trusted Platform</h5>
                <p>Thousands of athletes trust SportEye.</p>
            </div>
        </div>
    </div>
</div>

<!-- ===================== -->
<!-- CONTACT SECTION (NEW) -->
<!-- ===================== -->
<div class="bg-light py-5" id="contact">
    <div class="container">
        <h2 class="text-center mb-4">Contact Us</h2>

        <div class="row justify-content-center">
            <div class="col-md-8">

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST">
                    @csrf

                    <div class="form-group mb-3">
                        <label>Your Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Message</label>
                        <textarea name="message" class="form-control" rows="4" placeholder="Write your message" required></textarea>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-dark px-5">Send Message</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
