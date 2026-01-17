<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'SportEye')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden;
        }

        /* HERO CAROUSEL */
        .hero-carousel {
            width: 100%;
            height: calc(100vh - 56px);
        }

        .hero-carousel .carousel-inner,
        .hero-carousel .carousel-item {
            height: 100%;
        }

        .hero-carousel img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
        <img src="{{ asset('images/logo/sporteye-logo(1).png') }}"
             alt="SportEye Logo"
             style="height:40px;"
             class="mr-2">
        <strong>SportEye</strong>
    </a>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.register.form') }}">Register</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.login.form') }}">Login</a></li>

        </ul>
    </div>
</nav>

<!-- PAGE CONTENT (NO CONTAINER HERE) -->
@yield('content')

<!-- FOOTER -->
<footer class="bg-dark text-white pt-5 pb-3 mt-5">
    <div class="container-fluid">
        <div class="row">

            <!-- About -->
            <div class="col-md-3 mb-4">
                <div class="d-flex align-items-center mb-2">
                    <img src="{{ asset('images/logo/sporteye-logo(1).png') }}"
                         alt="SportEye Logo"
                         style="height:40px;"
                         class="mr-2">
                    <h5 class="mb-0">SportEye</h5>
                </div>

                <p class="text-muted">
                    SportEye is a next-generation sports intelligence platform
                    delivering expert coaching, performance analytics, and
                    data-driven training solutions for modern athletes.
                </p>
            </div>

            <!-- Address Info -->
            <div class="col-md-3 mb-4">
                <h5>Address Info</h5>
                <p><i class="fas fa-map-marker-alt mr-2"></i>Ahmedabad, India</p>
                <p><i class="fas fa-envelope mr-2"></i>support@sporteye.com</p>
                <p><i class="fas fa-phone mr-2"></i>+91 98765 43210</p>
            </div>

            <!-- Quick Links -->
            <div class="col-md-3 mb-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="/" class="text-white">Home</a></li>
                    <li><a href="#about" class="text-white">About</a></li>
                    <li><a href="#contact" class="text-white">Contact</a></li>
                </ul>
            </div>

            <!-- Social -->
            <div class="col-md-3 mb-4">
                <h5>Follow Us</h5>
                <a href="#" class="text-white mr-3"><i class="fab fa-facebook fa-lg"></i></a>
                <a href="#" class="text-white mr-3"><i class="fab fa-instagram fa-lg"></i></a>
                <a href="#" class="text-white mr-3"><i class="fab fa-twitter fa-lg"></i></a>
                <a href="#" class="text-white"><i class="fab fa-youtube fa-lg"></i></a>
            </div>

        </div>

        <hr class="bg-secondary">

        <div class="text-center text-muted">
            © {{ date('Y') }} <strong>SportEye</strong>. All rights reserved.
        </div>
    </div>
</footer>
<!-- SCRIPTS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
