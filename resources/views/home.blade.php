@extends('layouts.app')

@section('title', 'Jenny Beauty & Jewelry Store – Luxury Cosmetics & imitation Jewelry')

@section('content')

    <!-- Hero Carousel -->
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">
            
            <!-- Slide 1 -->
            <div class="swiper-slide hero-slide" style="background-image: url('https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?q=80&w=1200&auto=format&fit=crop');">
                <div class="hero-overlay"></div>
                <div class="container hero-content" data-aos="fade-right">
                    <h1 class="hero-title text-uppercase">Discover Beauty &amp;<br><span style="color: var(--accent-gold);">Elegant Jewelry</span></h1>
                    <p class="hero-subtitle">Luxury Cosmetics &amp; Fashion Jewelry For Every Occasion. Indulge in premium quality products handpicked for your radiance.</p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('shop') }}" class="btn-premium-pink btn-lg">Shop Now</a>
                        <a href="{{ route('shop', ['category' => 'lipsticks']) }}" class="btn-premium-gold btn-lg">Explore Collection</a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="swiper-slide hero-slide" style="background-image: url('https://images.unsplash.com/photo-1601121141461-9d6647bca1ed?q=80&w=1200&auto=format&fit=crop');">
                <div class="hero-overlay"></div>
                <div class="container hero-content">
                    <h1 class="hero-title text-uppercase">Exquisite Design &amp;<br><span style="color: var(--accent-gold);">Dazzling Shine</span></h1>
                    <p class="hero-subtitle">Elevate your outfit with our 18K gold-plated and premium diamond replica jewelry set. Timeless elegance at an affordable price.</p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('shop', ['category' => 'necklaces']) }}" class="btn-premium-pink btn-lg">Shop Necklaces</a>
                        <a href="{{ route('shop') }}" class="btn-premium-gold btn-lg">Browse All</a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="swiper-slide hero-slide" style="background-image: url('https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?q=80&w=1200&auto=format&fit=crop');">
                <div class="hero-overlay"></div>
                <div class="container hero-content">
                    <h1 class="hero-title text-uppercase">Nourish Your Skin &amp;<br><span style="color: var(--accent-gold);">Flawless Glow</span></h1>
                    <p class="hero-subtitle">Explore clinical grade serums, hydrating face creams, and custom cosmetic palettes for professional-level results at home.</p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('shop', ['category' => 'face-creams']) }}" class="btn-premium-pink btn-lg">Shop Skincare</a>
                        <a href="{{ route('shop') }}" class="btn-premium-gold btn-lg">View Offers</a>
                    </div>
                </div>
            </div>

        </div>
        <!-- navigation -->
        <div class="swiper-button-next text-white"></div>
        <div class="swiper-button-prev text-white"></div>
    </div>

    <!-- Featured Categories -->
    <section class="py-5 mt-5">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="text-uppercase tracking-wider small text-pink" style="color: var(--accent-pink); font-weight: 600; letter-spacing: 2px;">Shop By Category</span>
                <h2 class="display-font mt-2 fs-1">Featured Categories</h2>
                <div class="mx-auto" style="width: 60px; height: 3px; background-color: var(--accent-gold); margin-top: 10px;"></div>
            </div>

            <div class="row g-4">
                @foreach($categories as $category)
                    <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                        <div class="category-card">
                            <div class="category-image-wrapper">
                                <img src="{{ $category->image }}" alt="{{ $category->name }}" class="category-image">
                            </div>
                            <div class="category-card-body">
                                <h5 class="category-title">{{ $category->name }}</h5>
                                <a href="{{ route('shop', ['category' => $category->slug]) }}" class="btn btn-sm btn-link text-pink p-0 mt-2" style="color: var(--accent-pink); font-weight: 600;">
                                    View Products <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Latest Products -->
    <section class="py-5" style="background-color: var(--bg-secondary);">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="text-uppercase tracking-wider small text-pink" style="color: var(--accent-pink); font-weight: 600; letter-spacing: 2px;">Fresh Arrivals</span>
                <h2 class="display-font mt-2 fs-1">Latest Products</h2>
                <div class="mx-auto" style="width: 60px; height: 3px; background-color: var(--accent-gold); margin-top: 10px;"></div>
            </div>

            <div class="row g-4">
                @foreach($latestProducts as $product)
                    <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                        <div class="product-card">
                            <!-- Wishlist Toggle -->
                            @php
                                $inWishlist = false;
                                if(auth()->check()) {
                                    $inWishlist = auth()->user()->wishlists()->where('product_id', $product->id)->exists();
                                }
                            @endphp
                            <button class="product-wishlist-btn ajax-wishlist-toggle {{ $inWishlist ? 'active' : '' }}" data-product-id="{{ $product->id }}">
                                <i class="bi bi-heart{{ $inWishlist ? '-fill' : '' }}"></i>
                            </button>

                            @if($product->sale_price)
                                <span class="product-badge-discount">Sale</span>
                            @endif

                            <div class="product-image-wrapper">
                                <a href="{{ route('product.show', $product->slug) }}">
                                    <img src="{{ !empty($product->images) ? $product->images[0] : 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?q=80&w=600&auto=format&fit=crop' }}" alt="{{ $product->name }}" class="product-img">
                                </a>
                            </div>

                            <div class="product-card-body">
                                <span class="product-cat">{{ $product->category->name }}</span>
                                <a href="{{ route('product.show', $product->slug) }}" class="product-name-link">{{ $product->name }}</a>
                                
                                <div class="rating-stars">
                                    @for($i=1; $i<=5; $i++)
                                        <i class="bi bi-star{{ $i <= round($product->average_rating) ? '-fill' : '' }}"></i>
                                    @endfor
                                    <span class="text-muted small ms-1">({{ $product->reviews()->count() }})</span>
                                </div>

                                <div class="product-price-wrapper">
                                    @if($product->sale_price)
                                        <span class="product-price-reg text-danger">${{ number_format($product->sale_price, 2) }}</span>
                                        <span class="product-price-old">${{ number_format($product->price, 2) }}</span>
                                    @else
                                        <span class="product-price-reg">${{ number_format($product->price, 2) }}</span>
                                    @endif
                                </div>

                                <div class="d-flex gap-2 mt-auto">
                                    <button class="btn btn-premium-pink btn-sm ajax-add-to-cart flex-grow-1 py-2" data-product-id="{{ $product->id }}">
                                        <i class="bi bi-bag-plus"></i> Add
                                    </button>
                                    <button class="btn btn-premium-outline btn-sm trigger-quickview py-2" data-product-id="{{ $product->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Best Selling -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="text-uppercase tracking-wider small text-pink" style="color: var(--accent-pink); font-weight: 600; letter-spacing: 2px;">Trending Now</span>
                <h2 class="display-font mt-2 fs-1">Best Selling Products</h2>
                <div class="mx-auto" style="width: 60px; height: 3px; background-color: var(--accent-gold); margin-top: 10px;"></div>
            </div>

            <div class="row g-4">
                @foreach($bestSellingProducts as $product)
                    <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                        <div class="product-card">
                            @php
                                $inWishlist = false;
                                if(auth()->check()) {
                                    $inWishlist = auth()->user()->wishlists()->where('product_id', $product->id)->exists();
                                }
                            @endphp
                            <button class="product-wishlist-btn ajax-wishlist-toggle {{ $inWishlist ? 'active' : '' }}" data-product-id="{{ $product->id }}">
                                <i class="bi bi-heart{{ $inWishlist ? '-fill' : '' }}"></i>
                            </button>

                            @if($product->sale_price)
                                <span class="product-badge-discount">Sale</span>
                            @endif

                            <div class="product-image-wrapper">
                                <a href="{{ route('product.show', $product->slug) }}">
                                    <img src="{{ !empty($product->images) ? $product->images[0] : 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?q=80&w=600&auto=format&fit=crop' }}" alt="{{ $product->name }}" class="product-img">
                                </a>
                            </div>

                            <div class="product-card-body">
                                <span class="product-cat">{{ $product->category->name }}</span>
                                <a href="{{ route('product.show', $product->slug) }}" class="product-name-link">{{ $product->name }}</a>
                                
                                <div class="rating-stars">
                                    @for($i=1; $i<=5; $i++)
                                        <i class="bi bi-star{{ $i <= round($product->average_rating) ? '-fill' : '' }}"></i>
                                    @endfor
                                    <span class="text-muted small ms-1">({{ $product->reviews()->count() }})</span>
                                </div>

                                <div class="product-price-wrapper">
                                    @if($product->sale_price)
                                        <span class="product-price-reg text-danger">${{ number_format($product->sale_price, 2) }}</span>
                                        <span class="product-price-old">${{ number_format($product->price, 2) }}</span>
                                    @else
                                        <span class="product-price-reg">${{ number_format($product->price, 2) }}</span>
                                    @endif
                                </div>

                                <div class="d-flex gap-2 mt-auto">
                                    <button class="btn btn-premium-pink btn-sm ajax-add-to-cart flex-grow-1 py-2" data-product-id="{{ $product->id }}">
                                        <i class="bi bi-bag-plus"></i> Add
                                    </button>
                                    <button class="btn btn-premium-outline btn-sm trigger-quickview py-2" data-product-id="{{ $product->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-5" style="background-color: var(--bg-secondary);">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="text-uppercase tracking-wider small text-pink" style="color: var(--accent-pink); font-weight: 600; letter-spacing: 2px;">Love Letters</span>
                <h2 class="display-font mt-2 fs-1">Customer Reviews</h2>
                <div class="mx-auto" style="width: 60px; height: 3px; background-color: var(--accent-gold); margin-top: 10px;"></div>
            </div>

            <!-- Testimonials Swiper -->
            <div class="swiper testimonials-swiper">
                <div class="swiper-wrapper">
                    
                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=150" alt="Sarah J." class="testimonial-img">
                            <h5 class="fw-bold mb-1">Sarah Jenkins</h5>
                            <div class="rating-stars mb-3">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <p class="text-muted italic">"The gold plated earrings I ordered look identical to my solid gold ones! I was surprised by how heavy and durable they feel. Plus, the matte lipstick has incredible pigment that lasts all day without drying my lips out!"</p>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=150" alt="Emma W." class="testimonial-img">
                            <h5 class="fw-bold mb-1">Emma Watson</h5>
                            <div class="rating-stars mb-3">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <p class="text-muted italic">"I am in love with the Glow face cream. I have very sensitive skin, but this cream leaves me looking hydrated and soft without any breakouts. The packaging was beautiful and felt like opening a luxury perfume gift."</p>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=150" alt="Michael K." class="testimonial-img">
                            <h5 class="fw-bold mb-1">Michael K.</h5>
                            <div class="rating-stars mb-3">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                            </div>
                            <p class="text-muted italic">"Bought the emerald pendant necklace as an anniversary gift for my wife, and she was absolutely thrilled! The crystal is vibrant and catches the light beautifully. Outstanding craftsmanship and lightning fast shipping."</p>
                        </div>
                    </div>

                </div>
                <div class="swiper-pagination mt-4"></div>
            </div>
        </div>
    </section>

    
    <section class="py-5 my-5">
        <div class="container">
            <div class="newsletter-section text-center" data-aos="zoom-in">
                <h2 class="display-font fs-1 mb-2">Join the Jenny Luxury Club</h2>
                <p class="text-muted max-width-600 mx-auto mb-4">
                    Subscribe to receive styling updates, exclusive early-access to discount vouchers, and notification of limited edition drops.
                </p>
                <form action="#" class="row g-2 justify-content-center max-width-600 mx-auto" onsubmit="event.preventDefault(); showToast('Thank you for subscribing!', 'success')">
                    <div class="col-sm-8">
                        <input type="email" class="form-control form-control-custom w-100" placeholder="Enter your email address" required>
                    </div>
                    <div class="col-sm-4">
                        <button type="submit" class="btn btn-premium-pink w-100 h-100 py-3">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

@endsection

@section('scripts')
<script>
    
    const heroSwiper = new Swiper('.hero-swiper', {
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        effect: 'fade',
        fadeEffect: {
            crossFade: true
        }
    });

   
    const testSwiper = new Swiper('.testimonials-swiper', {
        loop: true,
        spaceBetween: 30,
        autoplay: {
            delay: 4000
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            640: { slidesPerView: 1 },
            768: { slidesPerView: 2 },
            1024: { slidesPerView: 3 }
        }
    });
</script>
@endsection
