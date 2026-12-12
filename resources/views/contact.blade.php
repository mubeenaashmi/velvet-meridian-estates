@extends('layouts.layout')
@section('title', 'Contact')
@section('content')

    <main>
        <section class="page-header text-center text-white">
            <div class="container">
                <p class="hero-subtitle text-uppercase fw-semibold mb-2">Get In Touch</p>
                <h1 class="display-5 fw-bold mb-2">Contact Us</h1>
                <p class="lead text-beige-light mb-0">Interested in a property? Reach out to our Dubai team.</p>
            </div>
        </section>

        <section class="py-5 bg-white">
            <div class="container py-3">
                <div class="row g-4 align-items-stretch">
                    <div class="col-12 col-lg-4">
                        <div class="contact-card p-4 rounded-3 shadow-sm h-100">
                            <h4 class="fw-bold text-navy mb-3">Dubai Office</h4>
                            <p class="text-muted mb-4">
                                Visit our Downtown Dubai office or reach us by phone and email for viewing appointments.
                            </p>

                            <ul class="list-unstyled mb-0">
                                <li class="d-flex align-items-start mb-3">
                                    <i class="bi bi-geo-alt-fill text-beige-dark fs-5 me-3"></i>
                                    <div>
                                        <strong class="text-navy d-block">Address</strong>
                                        <span class="text-muted small">Boulevard Plaza, Downtown Dubai, UAE</span>
                                    </div>
                                </li>
                                <li class="d-flex align-items-start mb-3">
                                    <i class="bi bi-telephone-fill text-beige-dark fs-5 me-3"></i>
                                    <div>
                                        <strong class="text-navy d-block">Phone</strong>
                                        <span class="text-muted small">+971 55 999 9999</span>
                                    </div>
                                </li>
                                <li class="d-flex align-items-start mb-3">
                                    <i class="bi bi-envelope-fill text-beige-dark fs-5 me-3"></i>
                                    <div>
                                        <strong class="text-navy d-block">Email</strong>
                                        <span class="text-muted small">info@velvetmeridianestates.example</span>
                                    </div>
                                </li>
                                <li class="d-flex align-items-start">
                                    <i class="bi bi-clock-fill text-beige-dark fs-5 me-3"></i>
                                    <div>
                                        <strong class="text-navy d-block">Working Hours</strong>
                                        <span class="text-muted small">Mon to Sat: From 9:00 AM to 6:00 PM</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-12 col-lg-8">
                        <div class="contact-card p-4 p-md-5 rounded-3 shadow-sm h-100">
                            <h4 class="fw-bold text-navy mb-3">Send Us a Message</h4>

                            @if (session('success'))
                                <div id="formSuccessAlert" class="alert alert-success" role="alert">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    {{ session('success') }}
                                </div>
                            @endif

                            <form action="{{ route('contact.store') }}" method="POST" id="contactForm">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label for="fullName" class="form-label fw-semibold text-navy">Full Name</label>
                                        <input type="text" name="full_name" class="form-control" id="fullName"
                                            placeholder="e.g., Sheik Hamdan">
                                        <div id="fullNameError" class="text-danger small mt-1">
                                            @error('full_name')
                                                {{ $message }}
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label for="emailAddress" class="form-label fw-semibold text-navy">Email
                                            Address</label>
                                        <input type="email" name="email" class="form-control" id="emailAddress"
                                            placeholder="e.g., hamdan@example.com">
                                        <div id="emailError" class="text-danger small mt-1"></div>
                                    </div>

                                    <div class="col-12">
                                        <label for="phoneNumber" class="form-label fw-semibold text-navy">Phone
                                            Number</label>
                                        <input type="tel" name="phone" class="form-control" id="phoneNumber"
                                            placeholder="e.g., +971 50 123 4567">
                                        <div id="phoneError" class="text-danger small mt-1"></div>
                                    </div>

                                    <div class="col-12">
                                        <label for="messageText" class="form-label fw-semibold text-navy">Message</label>
                                        <textarea class="form-control" name="message" id="messageText" rows="4"
                                            placeholder="Tell us which property you are interested in..."></textarea>
                                        <div id="messageError" class="text-danger small mt-1"></div>
                                    </div>

                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn custom-btn-navy px-4 py-2 fw-semibold">
                                            Send Message <i class="bi bi-send ms-2"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

@endsection
