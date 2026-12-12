@extends('layouts.layout')
@section('title', 'Properties')
@section('content')

    <main>
        <section class="page-header text-center text-white">
            <div class="container">
                <p class="hero-subtitle text-uppercase fw-semibold mb-2">Dubai Listings</p>
                <h1 class="display-5 fw-bold mb-2">Our Properties</h1>
                <p class="lead text-beige-light mb-0">Browse all available homes and filter by property type or
                    location.</p>
            </div>
        </section>

        <section class="py-5 bg-white">
            <div class="container py-3">
                <div class="filter-box p-4 rounded-3 mb-5">
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-5">
                            <label for="propertyTypeFilter" class="form-label fw-semibold text-navy">Property
                                Type</label>
                            <select id="propertyTypeFilter" class="form-select">
                                <option value="all">All Property Types</option>
                                <option value="Apartment">Apartment</option>
                                <option value="Villa">Villa</option>
                                <option value="Penthouse">Penthouse</option>
                                <option value="Townhouse">Townhouse</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-5">
                            <label for="locationFilter" class="form-label fw-semibold text-navy">Location</label>
                            <select id="locationFilter" class="form-select">
                                <option value="all">All Locations</option>
                                <option value="Downtown Dubai">Downtown Dubai</option>
                                <option value="Palm Jumeirah">Palm Jumeirah</option>
                                <option value="Dubai Marina">Dubai Marina</option>
                                <option value="Arabian Ranches">Arabian Ranches</option>
                                <option value="JBR">JBR</option>
                                <option value="Business Bay">Business Bay</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-2 d-grid">
                            <button type="button" id="resetFiltersBtn" class="btn custom-btn-navy">
                                Reset
                            </button>
                        </div>
                    </div>
                </div>

                <div id="noPropertiesMessage" class="alert alert-warning text-center d-none" role="alert">
                    No properties match your selected filters. Please try another combination or click Reset.
                </div>

                <div class="row g-4" id="propertyGrid">


                    @foreach ($properties as $property)
                        <div class="col-12 col-md-6 col-lg-4 property-item" data-type="{{ $property->type }}"
                            data-location="{{ $property->location }}">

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

            </div>
        </section>
    </main>

@endsection
