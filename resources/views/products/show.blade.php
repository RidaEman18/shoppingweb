@extends('layouts.app')

@section('title', $product->name . ' – Jenny Beauty & Jewelry Store')

@section('content')

   
    <section class="py-4 border-bottom" style="background-color: var(--bg-secondary); border-color: var(--border-color) !important;">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('shop') }}">Shop</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('shop', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
                    <li class="breadcrumb-item active text-truncate" aria-current="page" style="max-width: 250px;">{{ $product->name }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-5">
                
                
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="mb-3 text-center">
                        <img id="main-product-img" src="{{ !empty($product->images) ? $product->images[0] : 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?q=80&w=600' }}" alt="{{ $product->name }}" class="img-fluid rounded-4 shadow-sm" style="max-height: 480px; width: 100%; object-fit: cover;">
                    </div>
                    @if(!empty($product->images) && count($product->images) > 1)
                        <div class="row g-2 justify-content-center">
                            @foreach($product->images as $img)
                                <div class="col-3">
                                    <img src="{{ $img }}" alt="Thumbnail" class="img-fluid rounded-3 border p-1 cursor-pointer thumbnail-switch" style="max-height: 90px; width: 100%; object-fit: cover;" onclick="document.getElementById('main-product-img').src='{{ $img }}'">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                
                <div class="col-lg-6" data-aos="fade-left">
                    <span class="product-cat text-pink fs-6">{{ $product->category->name }}</span>
                    <h1 class="display-font fs-2 mt-1 mb-2">{{ $product->name }}</h1>
                    
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rating-stars mb-0">
                            @for($i=1; $i<=5; $i++)
                                <i class="bi bi-star{{ $i <= round($product->average_rating) ? '-fill' : '' }}"></i>
                            @endfor
                        </div>
                        <span class="small text-muted">{{ $product->average_rating }} / 5.0 ({{ $product->reviews()->count() }} reviews)</span>
                    </div>

                    <div class="product-price-wrapper fs-3 mb-4">
                        @if($product->sale_price)
                            <span class="product-price-reg text-danger fs-3">${{ number_format($product->sale_price, 2) }}</span>
                            <span class="product-price-old fs-5">${{ number_format($product->price, 2) }}</span>
                        @else
                            <span class="product-price-reg fs-3">${{ number_format($product->price, 2) }}</span>
                        @endif
                    </div>

                    <p class="text-muted mb-4" style="line-height: 1.6;">
                        {{ $product->description }}
                    </p>

                    
                    <div class="mb-4">
                        @if($product->stock > 0)
                            <span class="badge bg-success p-2">In Stock ({{ $product->stock }} available)</span>
                        @else
                            <span class="badge bg-danger p-2">Out of Stock</span>
                        @endif
                    </div>

                    
                    @if($product->stock > 0)
                        <div class="row g-3 mb-4 align-items-center">
                            <div class="col-sm-3 col-4">
                                <label for="quantity-{{ $product->id }}" class="form-label small fw-bold">Quantity</label>
                                <input type="number" id="quantity-{{ $product->id }}" class="form-control form-control-custom text-center" value="1" min="1" max="{{ $product->stock }}">
                            </div>
                            <div class="col-sm-9 col-8 d-flex gap-2 align-self-end mt-4">
                                <button class="btn btn-premium-pink ajax-add-to-cart py-3 flex-grow-1" data-product-id="{{ $product->id }}">
                                    <i class="bi bi-bag-plus"></i> Add To Cart
                                </button>
                                
                                @php
                                    $inWishlist = false;
                                    if(auth()->check()) {
                                        $inWishlist = auth()->user()->wishlists()->where('product_id', $product->id)->exists();
                                    }
                                @endphp
                                <button class="btn btn-light border py-3 px-3 ajax-wishlist-toggle {{ $inWishlist ? 'active' : '' }}" data-product-id="{{ $product->id }}" style="border-radius: 50px;">
                                    <i class="bi bi-heart{{ $inWishlist ? '-fill' : '' }}"></i>
                                </button>
                            </div>
                        </div>
                    @endif

                    <hr class="my-4" style="border-color: var(--border-color)">

                    
                    <div class="d-flex align-items-center gap-3">
                        <span class="small fw-bold">Share:</span>
                        <a href="#" class="btn btn-sm btn-light border rounded-circle"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-sm btn-light border rounded-circle"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="btn btn-sm btn-light border rounded-circle"><i class="bi bi-pinterest"></i></a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    
    <section class="py-5" style="background-color: var(--bg-secondary);">
        <div class="container">
            <h3 class="display-font fs-3 mb-4">Customer Reviews</h3>

            <div class="row g-5">
                
                
                <div class="col-lg-7">
                    @if($product->reviews->isEmpty())
                        <div class="text-center py-5 bg-white rounded-4 border p-4">
                            <i class="bi bi-chat-left-text fs-2 text-muted"></i>
                            <h5 class="mt-3">No Reviews Yet</h5>
                            <p class="text-muted small">Be the first to review this product!</p>
                        </div>
                    @else
                        <div class="d-flex flex-column gap-3">
                            @foreach($product->reviews as $review)
                                <div class="bg-white rounded-4 border p-4 shadow-sm">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="fw-bold mb-1">{{ $review->user?->name }}</h6>
                                            <div class="rating-stars small mb-0">
                                                @for($i=1; $i<=5; $i++)
                                                    <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                                @endfor
                                            </div>
                                        </div>
                                        <span class="small text-muted">{{ $review->created_at->format('M d, Y') }}</span>
                                    </div>
                                    <p class="text-muted small mb-0" style="line-height: 1.5;">{{ $review->comment }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm p-4" style="background-color: var(--card-bg); border-radius: 20px;">
                        <h4 class="display-font mb-4">Write a Review</h4>
                        
                        @auth
                            <form action="{{ route('product.review.store', $product->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="rating" class="form-label small fw-bold">Rating</label>
                                    <select class="form-select form-control-custom" id="rating" name="rating" required>
                                        <option value="5">5 Stars (Excellent)</option>
                                        <option value="4">4 Stars (Good)</option>
                                        <option value="3">3 Stars (Average)</option>
                                        <option value="2">2 Stars (Poor)</option>
                                        <option value="1">1 Star (Terrible)</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="comment" class="form-label small fw-bold">Comment</label>
                                    <textarea class="form-control form-control-custom" id="comment" name="comment" rows="4" placeholder="Share your experience with this product..." required minlength="5"></textarea>
                                </div>
                                <button type="submit" class="btn btn-premium-pink w-100 py-3">Submit Review</button>
                            </form>
                        @else
                            <div class="text-center py-4">
                                <p class="text-muted small">Please login to write a product review.</p>
                                <a href="{{ route('login') }}" class="btn btn-premium-pink btn-sm">Login Now</a>
                            </div>
                        @endauth
                    </div>
                </div>

            </div>
        </div>
    </section>

    
    @if(!$relatedProducts->isEmpty())
        <section class="py-5">
            <div class="container">
                <h3 class="display-font fs-3 text-center mb-5">You May Also Like</h3>
                <div class="row g-4">
                    @foreach($relatedProducts as $related)
                        <div class="col-6 col-md-3">
                            <div class="product-card">
                                @php
                                    $inWishlist = false;
                                    if(auth()->check()) {
                                        $inWishlist = auth()->user()->wishlists()->where('product_id', $related->id)->exists();
                                    }
                                @endphp
                                <button class="product-wishlist-btn ajax-wishlist-toggle {{ $inWishlist ? 'active' : '' }}" data-product-id="{{ $related->id }}">
                                    <i class="bi bi-heart{{ $inWishlist ? '-fill' : '' }}"></i>
                                </button>

                                <div class="product-image-wrapper">
                                    <a href="{{ route('product.show', $related->slug) }}">
                                        <img src="{{ !empty($related->images) ? $related->images[0] : 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?q=80&w=600' }}" alt="{{ $related->name }}" class="product-img">
                                    </a>
                                </div>

                                <div class="product-card-body">
                                    <span class="product-cat">{{ $related->category->name }}</span>
                                    <a href="{{ route('product.show', $related->slug) }}" class="product-name-link">{{ $related->name }}</a>
                                    
                                    <div class="product-price-wrapper">
                                        @if($related->sale_price)
                                            <span class="product-price-reg text-danger">${{ number_format($related->sale_price, 2) }}</span>
                                            <span class="product-price-old">${{ number_format($related->price, 2) }}</span>
                                        @else
                                            <span class="product-price-reg">${{ number_format($related->price, 2) }}</span>
                                        @endif
                                    </div>

                                    <div class="d-flex gap-2 mt-auto">
                                        <button class="btn btn-premium-pink btn-sm ajax-add-to-cart flex-grow-1 py-2" data-product-id="{{ $related->id }}">
                                            <i class="bi bi-bag-plus"></i> Add
                                        </button>
                                        <button class="btn btn-premium-outline btn-sm trigger-quickview py-2" data-product-id="{{ $related->id }}">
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
    @endif

@endsection
