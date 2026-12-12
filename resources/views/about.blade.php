@extends('layouts.layout')
@section('title', 'About Us')
@section('content')

    <main>
        <section class="page-header text-center text-white">
            <div class="container">
                <p class="hero-subtitle text-uppercase fw-semibold mb-2">Who We Are</p>
                <h1 class="display-5 fw-bold mb-2">About Velvet Meridian Estates</h1>
                <p class="lead text-beige-light mb-0">Connecting families and investors with quality homes across Dubai.
                </p>
            </div>
        </section>

        <section class="py-5 bg-beige-light">
            <div class="container py-3">
                <div class="row align-items-center g-5">
                    <div class="col-12 col-lg-6">
                        <img src="{{ asset('images/about-office.jpg') }}" alt="Velvet Meridian Estates Dubai Office"
                            class="img-fluid rounded-3 shadow about-img">
                    </div>

                    <div class="col-12 col-lg-6">
                        <p class="text-uppercase fw-semibold text-beige-dark mb-2">Our Story</p>
                        <h2 class="section-title fw-bold mb-3">A Trusted Name in Dubai Real Estate</h2>
                        <p class="text-muted mb-3">
                            Based in the heart of Dubai, Velvet Meridian Estates is a dedicated real estate agency
                            focused on connecting buyers and families with thoughtfully designed homes across the UAE.
                        </p>
                        <p class="text-muted mb-4">
                            Whether you are searching for a waterfront penthouse in Dubai Marina, a family townhouse in
                            Arabian Ranches, or a modern apartment near Downtown, our team offers transparent guidance
                            every step of the way.
                        </p>

                        <div class="row g-3 text-center">
                            <div class="col-4">
                                <div class="p-3 bg-white rounded-3 shadow-sm">
                                    <h4 class="fw-bold text-navy mb-0">8+</h4>
                                    <small class="text-muted">Years in Dubai</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 bg-white rounded-3 shadow-sm">
                                    <h4 class="fw-bold text-navy mb-0">250+</h4>
                                    <small class="text-muted">Homes Sold</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 bg-white rounded-3 shadow-sm">
                                    <h4 class="fw-bold text-navy mb-0">100%</h4>
                                    <small class="text-muted">Client Focus</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5 bg-white">
            <div class="container py-3">
                <div class="text-center mb-5">
                    <h2 class="section-title fw-bold">Our Services</h2>
                    <p class="text-muted">Personalized real estate support tailored to your goals in Dubai.</p>
                </div>

                <div class="row g-4">
                    <div class="col-12 col-md-4">
                        <div class="card property-card h-100 border-0 shadow-sm p-4 text-center">
                            <div class="mb-3">
                                <i class="bi bi-house-heart fs-1 text-navy"></i>
                            </div>
                            <h5 class="fw-bold text-navy mb-2">Residential Sales</h5>
                            <p class="text-muted mb-0">
                                Curated apartments, villas, penthouses, and townhouses in Dubai's leading neighborhoods.
                            </p>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="card property-card h-100 border-0 shadow-sm p-4 text-center">
                            <div class="mb-3">
                                <i class="bi bi-compass fs-1 text-navy"></i>
                            </div>
                            <h5 class="fw-bold text-navy mb-2">Property Advisory</h5>
                            <p class="text-muted mb-0">
                                Clear market insights, community comparisons, and viewing schedules to help you decide
                                with confidence.
                            </p>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="card property-card h-100 border-0 shadow-sm p-4 text-center">
                            <div class="mb-3">
                                <i class="bi bi-key fs-1 text-navy"></i>
                            </div>
                            <h5 class="fw-bold text-navy mb-2">Relocation Support</h5>
                            <p class="text-muted mb-0">
                                Friendly guidance for newcomers moving to Dubai, from choosing a community to handing
                                over the keys.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5 bg-beige-light">
            <div class="container py-3">
                <div class="text-center mb-5">
                    <h2 class="section-title fw-bold">Our Mission &amp; Vision</h2>
                    <p class="text-muted">The values that guide every client conversation.</p>
                </div>

                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <div class="bg-white p-4 p-md-5 rounded-3 shadow-sm h-100">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-bullseye fs-3 text-beige-dark me-3"></i>
                                <h4 class="fw-bold text-navy mb-0">Our Mission</h4>
                            </div>
                            <p class="text-muted mb-0">
                                To make finding a home in Dubai simple, honest, and stress-free by offering verified
                                listings, clear communication, and attentive service for every client.
                            </p>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="bg-white p-4 p-md-5 rounded-3 shadow-sm h-100">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-eye fs-3 text-beige-dark me-3"></i>
                                <h4 class="fw-bold text-navy mb-0">Our Vision</h4>
                            </div>
                            <p class="text-muted mb-0">
                                To be Dubai's most approachable boutique real estate agency, known for long-term
                                relationships and helping people build a comfortable life in the city.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <a href="{{ route('contact') }}" class="btn custom-btn-navy px-4 py-2 fw-semibold">
                        Speak With Our Team <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </section>
    </main>

@endsection
