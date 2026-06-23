@extends('layouts.app')

@section('title', 'Shop Cosmetics & Jewelry – Jenny Beauty & Jewelry Store')

@section('content')

    
    <section class="py-4 border-bottom" style="background-color: var(--bg-secondary); border-color: var(--border-color) !important;">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Shop</li>
                </ol>
            </nav>
            <h1 class="display-font fs-2 m-0">Our Catalog</h1>
        </div>
    </section>

    
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                
                
                <div class="col-lg-3">
                    <div class="card border-0 shadow-sm p-4" style="background-color: var(--card-bg); border-radius: 20px;">
                        <h5 class="fw-bold mb-4 d-flex align-items-center gap-2">
                            <i class="bi bi-funnel"></i> Filters
                        </h5>

                        <form action="{{ route('shop') }}" method="GET" id="filter-form">
                            <!-- Search -->
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Search</label>
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control form-control-custom" placeholder="Search product..." value="{{ request('search') }}">
                                    <button class="btn btn-premium-pink" type="submit"><i class="bi bi-search"></i></button>
                                </div>
                            </div>

                            <!-- Categories -->
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Categories</label>
                                <div class="d-flex flex-column gap-2">
                                    <a href="{{ route('shop') }}" class="small text-decoration-none {{ !request('category') ? 'text-pink fw-bold' : 'text-muted' }}">
                                        All Categories
                                    </a>
                                    @foreach($categories as $category)
                                        <a href="{{ route('shop', array_merge(request()->query(), ['category' => $category->slug])) }}" class="small text-decoration-none {{ request('category') == $category->slug ? 'text-pink fw-bold' : 'text-muted' }}" style="{{ request('category') == $category->slug ? 'color: var(--accent-pink);' : '' }}">
                                            {{ $category->name }}
                                        </a>
                                    @endforeach
                                    <!-- Keep category slug inside input for form submits -->
                                    @if(request('category'))
                                        <input type="hidden" name="category" value="{{ request('category') }}">
                                    @endif
                                </div>
                            </div>

                            
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Price Range ($)</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="number" name="min_price" class="form-control form-control-custom" placeholder="Min" value="{{ request('min_price') }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" name="max_price" class="form-control form-control-custom" placeholder="Max" value="{{ request('max_price') }}">
                                    </div>
                                </div>
                            </div>

                            
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Sort By</label>
                                <select name="sort" class="form-select form-control-custom" onchange="this.form.submit()">
                                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>New Arrivals</option>
                                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                    <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Top Rated</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-premium-pink w-100 py-2.5 mt-2">Apply Filters</button>
                            <a href="{{ route('shop') }}" class="btn btn-light w-100 py-2.5 mt-2 border" style="border-radius: 50px; font-size: 0.9rem; font-weight: 500;">Clear Filters</a>
                        </form>
                    </div>
                </div>

               
                <div class="col-lg-9">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-muted small">Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products</span>
                        
                        <div class="d-none d-md-flex align-items-center gap-2">
                            
                            @if(request('category'))
                                <span class="badge bg-secondary p-2">Category: {{ request('category') }}</span>
                            @endif
                            @if(request('search'))
                                <span class="badge bg-secondary p-2">Search: "{{ request('search') }}"</span>
                            @endif
                        </div>
                    </div>

                    @if($products->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-box2 fs-1 text-muted"></i>
                            <h4 class="mt-3">No Products Found</h4>
                            <p class="text-muted small">Try refining your filter options or search queries.</p>
                            <a href="{{ route('shop') }}" class="btn btn-premium-pink mt-2">View All Products</a>
                        </div>
                    @else
                        <div class="row g-4">
                            @foreach($products as $product)
                                <div class="col-6 col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 30 }}">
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

                        
                        <div class="d-flex justify-content-center mt-5">
                            {{ $products->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </section>

@endsection
