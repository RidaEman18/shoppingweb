@extends('layouts.app')

@section('title', 'About Us – Jenny Beauty & Jewelry Store')

@section('content')

    <!-- Header -->
    <section class="py-5" style="background: linear-gradient(135deg, var(--accent-pink-soft), var(--accent-gold-soft));">
        <div class="container text-center py-4">
            <h1 class="display-font fs-1 mb-2">Our Story</h1>
            <p class="text-muted mb-0">Crafting luxury cosmetics &amp; exquisite jewelry since 2018</p>
        </div>
    </section>

    <!-- Narrative Section -->
    <section class="py-5 mt-4">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?q=80&w=600" alt="Cosmetics Table" class="img-fluid rounded-4 shadow-lg">
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <span class="text-uppercase small text-pink fw-bold" style="color: var(--accent-pink);">Who We Are</span>
                    <h2 class="display-font fs-2 mt-2 mb-4">Dedicated to Luxury, Designed for Everyone</h2>
                    <p class="text-muted" style="line-height: 1.7;">
                        At Jenny Beauty &amp; Jewelry Store, we believe that everyone deserves to feel radiant, confident, and elegant without paying exorbitant designer prices. Our brand was founded on a simple philosophy: bridging the gap between high-end cosmetics, beautiful imitation fashion jewelry, and affordable everyday luxury.
                    </p>
                    <p class="text-muted" style="line-height: 1.7;">
                        Every product in our cosmetics line is formulated using ethically sourced ingredients, enriched with vitamins, and tested to meet international safety guidelines. Our jewelry catalog represents premium craftsmanship: triple-plated 18K gold and platinum alloys adorned with hand-selected high-luster cubic zirconia and freshwater pearls.
                    </p>
                    <a href="{{ route('shop') }}" class="btn btn-premium-pink mt-3">Shop Our Collections</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-5" style="background-color: var(--bg-secondary);">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-font fs-2">Our Core Values</h2>
                <div class="mx-auto" style="width: 50px; height: 2px; background-color: var(--accent-gold); margin-top: 10px;"></div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4 text-center p-4" data-aos="fade-up">
                    <div class="d-inline-flex align-items-center justify-content-center bg-white shadow-sm rounded-circle p-3 mb-4" style="width: 70px; height: 70px;">
                        <i class="bi bi-award fs-3 text-pink" style="color: var(--accent-pink);"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Premium Quality</h5>
                    <p class="text-muted small">We never compromise on materials. From skin-safe pigments to double-clasp jewelry, quality is guaranteed.</p>
                </div>

                <div class="col-md-4 text-center p-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="d-inline-flex align-items-center justify-content-center bg-white shadow-sm rounded-circle p-3 mb-4" style="width: 70px; height: 70px;">
                        <i class="bi bi-heart fs-3 text-pink" style="color: var(--accent-pink);"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Cruelty-Free</h5>
                    <p class="text-muted small">We love our planet and its creatures. None of our makeup or skincare lines are ever tested on animals.</p>
                </div>

                <div class="col-md-4 text-center p-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="d-inline-flex align-items-center justify-content-center bg-white shadow-sm rounded-circle p-3 mb-4" style="width: 70px; height: 70px;">
                        <i class="bi bi-globe fs-3 text-pink" style="color: var(--accent-pink);"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Ethical Sourcing</h5>
                    <p class="text-muted small">Our freshwater pearls and alloy bases are sourced from certified partners prioritizing sustainable labor practices.</p>
                </div>
            </div>
        </div>
    </section>

@endsection
