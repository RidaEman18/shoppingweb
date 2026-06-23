<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Jenny Beauty & Jewelry Store')</title>
    
    
    <meta name="description" content="Discover premium luxury cosmetics, organic skincare, and exquisite imitation jewelry at Jenny Beauty & Jewelry Store. Shop our collection of matte lipsticks, necklaces, earrings, and more.">
    <meta name="keywords" content="cosmetics, jewelry, imitation jewelry, beauty store, makeup, rings, earrings, necklaces, lipsticks, skin creams">
    
  
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    
   
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @yield('styles')
</head>
<body>

    
    <div id="loading-screen">
        <div class="text-center">
            <div class="loader-spinner mb-3"></div>
            <h3 class="display-font text-pink" style="color: var(--accent-pink);">Jenny Beauty & Jewelry</h3>
        </div>
    </div>

    
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="navbar-brand-text">Jenny Beauty & Jewelry</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link nav-link-custom dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Categories
                        </a>
                        <ul class="dropdown-menu border-0 shadow-lg" aria-labelledby="navbarDropdown" style="background-color: var(--card-bg); border-radius: 12px;">
                            <li><a class="dropdown-item py-2" href="{{ route('shop', ['category' => 'lipsticks']) }}">Lipsticks</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('shop', ['category' => 'makeup-kits']) }}">Makeup Kits</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('shop', ['category' => 'face-creams']) }}">Face Creams</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('shop', ['category' => 'perfumes']) }}">Perfumes</a></li>
                            <li><hr class="dropdown-divider" style="border-color: var(--border-color)"></li>
                            <li><a class="dropdown-item py-2" href="{{ route('shop', ['category' => 'earrings']) }}">Earrings</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('shop', ['category' => 'necklaces']) }}">Necklaces</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('shop', ['category' => 'bracelets']) }}">Bracelets</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('shop', ['category' => 'rings']) }}">Rings</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ Route::is('shop') ? 'active' : '' }}" href="{{ route('shop') }}">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ Route::is('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ Route::is('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
                
               
                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    
                    <button class="btn btn-link text-reset p-1" id="theme-toggle" title="Toggle Theme" style="font-size: 1.2rem;">
                        <i class="bi bi-moon-stars-fill"></i>
                    </button>
                    
                  
                    <a href="{{ route('shop') }}" class="text-reset p-1" title="Search Products" style="font-size: 1.25rem;">
                        <i class="bi bi-search"></i>
                    </a>
                    
                    <!-- Wishlist -->
                    <a href="{{ route('wishlist.index') }}" class="text-reset p-1 position-relative" title="Wishlist" style="font-size: 1.25rem;">
                        <i class="bi bi-heart"></i>
                        @auth
                            @if(auth()->user()->isCustomer() && auth()->user()->wishlists()->count() > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                    {{ auth()->user()->wishlists()->count() }}
                                </span>
                            @endif
                        @endauth
                    </a>
                    
                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="text-reset p-1 position-relative me-2" title="Cart" style="font-size: 1.25rem;">
                        <i class="bi bi-bag"></i>
                        @php
                            $cartCount = count(session()->get('cart', []));
                        @endphp
                        <span class="cart-badge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger {{ $cartCount > 0 ? '' : 'd-none' }}" style="font-size: 0.65rem;">
                            {{ $cartCount }}
                        </span>
                    </a>
                    
                    <!-- User/Login -->
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-premium-pink py-2 px-3 dropdown-toggle" type="button" id="userMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.85rem;">
                                <i class="bi bi-person-fill"></i> {{ Str::limit(auth()->user()->name, 10) }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2" aria-labelledby="userMenuDropdown" style="background-color: var(--card-bg); border-radius: 12px;">
                                @if(auth()->user()->isAdmin())
                                    <li><a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Admin Panel</a></li>
                                @else
                                    <li><a class="dropdown-item py-2" href="{{ route('customer.dashboard') }}"><i class="bi bi-person-badge me-2"></i> Dashboard</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('customer.orders') }}"><i class="bi bi-clock-history me-2"></i> My Orders</a></li>
                                @endif
                                <li><hr class="dropdown-divider" style="border-color: var(--border-color)"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger border-0 bg-transparent w-100 text-start">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-premium-pink py-2 px-4" style="font-size: 0.85rem;">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    
    <main style="min-height: 70vh;">
        @yield('content')
    </main>

   
    <div id="toast-container-root" class="toast-container-custom"></div>

    
    <div class="modal fade" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="background-color: var(--card-bg); border-radius: 24px;">
                <div class="modal-body p-4 position-relative">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="row g-4 mt-1">
                        <div class="col-md-5 text-center">
                            <img id="qv-image" src="" alt="Product Image" class="img-fluid rounded-4 shadow-sm" style="max-height: 320px; object-fit: cover; width: 100%;">
                        </div>
                        <div class="col-md-7 d-flex flex-column">
                            <span id="qv-category" class="product-cat text-pink">Category</span>
                            <h3 id="qv-title" class="display-font mt-1 mb-2">Product Name</h3>
                            <div class="rating-stars mb-3">
                                <i class="bi bi-star-fill"></i> <span id="qv-rating" class="text-muted ms-1" style="font-size: 0.85rem;">5.0</span>
                            </div>
                            <div id="qv-price-wrapper" class="product-price-wrapper mb-3">
                                <!-- Price -->
                            </div>
                            <p id="qv-desc" class="text-muted" style="font-size: 0.9rem; line-height: 1.5;">Description goes here...</p>
                            
                            <div class="mt-3">
                                <span id="qv-stock" class="badge">In Stock</span>
                            </div>

                            <div class="d-flex align-items-center gap-3 mt-auto pt-4">
                                <button id="qv-add-to-cart-btn" class="btn btn-premium-pink ajax-add-to-cart flex-grow-1" data-product-id="">
                                    <i class="bi bi-bag-plus"></i> Add To Cart
                                </button>
                                <a id="qv-details-btn" href="#" class="btn btn-premium-outline">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div id="back-to-top" title="Back to Top">
        <i class="bi bi-chevron-up"></i>
    </div>

    <!-- Footer Area -->
    <footer class="mt-5 py-5 border-top" style="background-color: var(--bg-secondary); border-color: var(--border-color) !important;">
        <div class="container">
            <div class="row g-4">
                <!-- Info -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="display-font mb-4" style="color: var(--accent-pink);">Jenny Beauty & Jewelry</h5>
                    <p class="text-muted small mb-4" style="line-height: 1.6;">
                        Experience elegance and luxury. We bring you handpicked premium cosmetics, flawless skincare, and high-shine fashion jewelry for every special occasion.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-reset fs-5"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-reset fs-5"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-reset fs-5"><i class="bi bi-pinterest"></i></a>
                        <a href="#" class="text-reset fs-5"><i class="bi bi-tiktok"></i></a>
                    </div>
                </div>
                
             
                <div class="col-lg-2 col-md-6">
                    <h6 class="text-uppercase fw-bold mb-4" style="font-size: 0.85rem; letter-spacing: 1px;">Quick Links</h6>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
                        <li><a href="{{ route('home') }}" class="text-muted">Home</a></li>
                        <li><a href="{{ route('shop') }}" class="text-muted">Shop All</a></li>
                        <li><a href="{{ route('about') }}" class="text-muted">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="text-muted">Contact Us</a></li>
                        <li><a href="{{ route('login') }}" class="text-muted">My Account</a></li>
                    </ul>
                </div>
                
              
                <div class="col-lg-3 col-md-6">
                    <h6 class="text-uppercase fw-bold mb-4" style="font-size: 0.85rem; letter-spacing: 1px;">Cosmetics & Jewelry</h6>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
                        <li><a href="{{ route('shop', ['category' => 'lipsticks']) }}" class="text-muted">Lipsticks</a></li>
                        <li><a href="{{ route('shop', ['category' => 'makeup-kits']) }}" class="text-muted">Makeup Kits</a></li>
                        <li><a href="{{ route('shop', ['category' => 'face-creams']) }}" class="text-muted">Face Creams</a></li>
                        <li><a href="{{ route('shop', ['category' => 'earrings']) }}" class="text-muted">Earrings</a></li>
                        <li><a href="{{ route('shop', ['category' => 'necklaces']) }}" class="text-muted">Necklaces</a></li>
                    </ul>
                </div>
                
              
                <div class="col-lg-3 col-md-6">
                    <h6 class="text-uppercase fw-bold mb-4" style="font-size: 0.85rem; letter-spacing: 1px;">Store Information</h6>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-3 small text-muted">
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-geo-alt-fill text-pink" style="color: var(--accent-pink);"></i>
                            <span>123 Sadar Bazar, Karachi, Pakistan</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-telephone-fill text-pink" style="color: var(--accent-pink);"></i>
                            <span>+1 (555) 123-4567</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-envelope-fill text-pink" style="color: var(--accent-pink);"></i>
                            <span>support@jennybeauty.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4" style="border-color: var(--border-color)">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <span class="small text-muted">&copy; {{ date('Y') }} Jenny Beauty & Jewelry Store. All rights reserved.</span>
                <span class="small text-muted">Crafted with luxury & elegance</span>
            </div>
        </div>
    </footer>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
   
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
    </script>
    
   
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @yield('scripts')

    
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ session('success') }}", 'success');
            });
        </script>
    @endif
    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ session('error') }}", 'error');
            });
        </script>
    @endif
</body>
</html>
