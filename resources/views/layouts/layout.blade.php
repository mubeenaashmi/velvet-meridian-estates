<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Velvet Meridian Estates</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark custom-navbar sticky-top">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ route('index') }}">
                    <i class="bi bi-building me-2 text-beige"></i>Velvet Meridian Estates
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('index') ? 'active' : '' }}"
                                aria-current="{{ request()->routeIs('index') ? 'page' : 'false' }}"
                                href="{{ route('index') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('properties') ? 'active' : '' }}"
                                aria-current="{{ request()->routeIs('properties') ? 'page' : 'false' }}"
                                href="{{ route('properties') }}">Properties</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                                aria-current="{{ request()->routeIs('about') ? 'page' : 'false' }}"
                                href="{{ route('about') }}">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                                aria-current="{{ request()->routeIs('contact') ? 'page' : 'false' }}"
                                href="{{ route('contact') }}">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    @yield('content')

    <footer class="custom-footer text-white pt-5 pb-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-building me-2 text-beige"></i>Velvet Meridian Estates
                    </h5>
                    <p class="text-beige-light small mb-0">
                        Your trusted partner for modern residential real estate across Dubai, UAE.
                    </p>
                </div>

                <div class="col-12 col-md-4">
                    <h6 class="fw-bold text-beige mb-3">Contact Details</h6>
                    <ul class="list-unstyled small text-beige-light mb-0">
                        <li class="mb-2">
                            <i class="bi bi-geo-alt me-2 text-beige"></i>Boulevard Plaza, Downtown Dubai, UAE
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-telephone me-2 text-beige"></i>+971 55 999 9999
                        </li>
                        <li>
                            <i class="bi bi-envelope me-2 text-beige"></i>info@velvetmeridianestates.example
                        </li>
                    </ul>
                </div>

                <div class="col-12 col-md-4">
                    <h6 class="fw-bold text-beige mb-3">Follow Us</h6>
                    <div class="d-flex gap-3">
                        <a href="#" class="social-icon" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="social-icon" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#" class="social-icon" aria-label="LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <a href="#" class="social-icon" aria-label="WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>

            <hr class="border-secondary my-4">

            <div class="text-center small text-beige-light">
                &copy; 2026 Velvet Meridian Estates. Sample Portfolio Project.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
