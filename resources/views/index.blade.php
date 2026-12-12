@extends('layouts.layout')
@section('title', 'Home')
@section('content')



    <main>
        <section class="hero-section d-flex align-items-center text-center text-white">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <p class="hero-subtitle text-uppercase fw-semibold mb-2">Dubai, United Arab Emirates</p>
                        <h1 class="display-4 fw-bold mb-3">Find Your Dream Home in Dubai</h1>
                        <p class="lead mb-4 text-beige-light">
                            Discover curated apartments, beachfront villas, and modern residences across Dubai's most
                            sought-after communities.
                        </p>
                        <a href="{{ route('properties') }}" class="btn btn-lg custom-btn-beige px-4 py-2 fw-semibold">
                            Explore Properties <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5 bg-white">
            <div class="container py-3">
                <div class="text-center mb-5">
                    <h2 class="section-title fw-bold">Featured Properties</h2>
                    <p class="text-muted">Explore a selection of our signature Dubai residences.</p>
                </div>

                <div class="row g-4">

                    @foreach ($properties as $property)
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card property-card h-100 border-0 shadow-sm">

                                <img src="{{ asset('images/' . $property->image) }}" class="card-img-top property-img"
                                    alt="{{ $property->title }}">

                                <div class="card-body d-flex flex-column">

                                    <div class="mb-2">
                                        <span class="badge custom-badge">
                                            {{ $property->type }}
                                        </span>
                                    </div>

                                    <h5 class="card-title fw-bold text-navy">
                                        {{ $property->title }}
                                    </h5>

                                    <p class="card-text text-muted mb-2">
                                        <i class="bi bi-geo-alt-fill text-beige-dark me-1"></i>
                                        {{ $property->location }}
                                    </p>

                                    <p class="card-text text-muted mb-3">
                                        <i class="bi bi-door-open-fill text-beige-dark me-1"></i>
                                        {{ $property->bedrooms }}
                                        {{ $property->bedrooms == 1 ? 'Bedroom' : 'Bedrooms' }}
                                    </p>

                                    <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">

                                        <span class="property-price fw-bold">
                                            AED {{ number_format($property->price) }}
                                        </span>

                                        <a href="{{ route('contact') }}" class="btn btn-sm custom-btn-outline-navy">
                                            Inquire
                                        </a>

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>

                <div class="text-center mt-5">
                    <a href="{{ route('properties') }}" class="btn custom-btn-navy px-4 py-2 fw-semibold">
                        View All Properties <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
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
                        <p class="text-uppercase fw-semibold text-beige-dark mb-2">Who We Are</p>
                        <h2 class="section-title fw-bold mb-3">Welcome to Velvet Meridian Estates</h2>
                        <p class="text-muted mb-3">
                            Based in the heart of Dubai, Velvet Meridian Estates is a dedicated real estate agency focused
                            on connecting buyers and families with thoughtfully designed homes across the UAE.
                        </p>
                        <p class="text-muted mb-4">
                            From waterfront apartments to peaceful family townhouses, our team provides honest, personalized
                            guidance at every step.
                        </p>

                        <div class="row g-3 text-center mb-4">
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

                        <a href="{{ route('about') }}" class="btn custom-btn-outline-navy px-4 py-2 fw-semibold">
                            Learn More About Us
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>


@endsection
