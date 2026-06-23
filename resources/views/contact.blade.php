@extends('layouts.app')

@section('title', 'Contact Us – Jenny Beauty & Jewelry Store')

@section('content')

    <!-- Page Header -->
    <section class="py-5" style="background: linear-gradient(135deg, var(--accent-pink-soft), var(--accent-gold-soft));">
        <div class="container text-center py-4">
            <h1 class="display-font fs-1 mb-2">Contact Us</h1>
            <p class="text-muted mb-0">We would love to hear from you. Get in touch with our customer care team.</p>
        </div>
    </section>

    
    <section class="py-5 mt-4">
        <div class="container">
            <div class="row g-5">
                
                
                <div class="col-lg-5" data-aos="fade-right">
                    <h2 class="display-font fs-3 mb-4">Get In Touch</h2>
                    <p class="text-muted mb-5" style="line-height: 1.6;">
                        Have questions about order tracking, sizing for our rings, or skincare compatibility? Contact our luxury care desk, available 24/7.
                    </p>

                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="bg-white shadow-sm p-3 rounded-circle text-pink" style="color: var(--accent-pink);">
                            <i class="bi bi-geo-alt fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Our Location</h6>
                            <p class="text-muted small mb-0">123 Sadar Bazar, Karachi, Pakistan</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="bg-white shadow-sm p-3 rounded-circle text-pink" style="color: var(--accent-pink);">
                            <i class="bi bi-telephone fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Call Us</h6>
                            <p class="text-muted small mb-0">+1 (555) 123-4567 (Store)<br>+1 (555) 765-4321 (Support)</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="bg-white shadow-sm p-3 rounded-circle text-pink" style="color: var(--accent-pink);">
                            <i class="bi bi-envelope fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Email Us</h6>
                            <p class="text-muted small mb-0">support@jennybeauty.com<br>info@jennybeauty.com</p>
                        </div>
                    </div>
                </div>

                
                <div class="col-lg-7" data-aos="fade-left">
                    <div class="card border-0 shadow-lg p-4 p-md-5" style="background-color: var(--card-bg); border-radius: 24px;">
                        <h3 class="display-font mb-4">Send Us a Message</h3>
                        
                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label small fw-bold">Full Name</label>
                                    <input type="text" class="form-control form-control-custom @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Ali Akbar" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label small fw-bold">Email Address</label>
                                    <input type="email" class="form-control form-control-custom @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="ali@example.com" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label small fw-bold">Your Message</label>
                                    <textarea class="form-control form-control-custom @error('message') is-invalid @enderror" id="message" name="message" rows="5" placeholder="Write your message here..." required>{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-premium-pink w-100 py-3">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
