@extends('layouts.app')

@section('title', 'My Wishlist – Jenny Beauty & Jewelry Store')

@section('content')

    
    <section class="py-4 border-bottom" style="background-color: var(--bg-secondary); border-color: var(--border-color) !important;">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Wishlist</li>
                </ol>
            </nav>
            <h1 class="display-font fs-2 m-0">My Wishlist</h1>
        </div>
    </section>

   
    <section class="py-5">
        <div class="container">
            @if($wishlist->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-heart fs-1 text-muted"></i>
                    <h3 class="mt-3">Your Wishlist is Empty</h3>
                    <p class="text-muted small">You haven't saved any items yet. Start exploring our collections!</p>
                    <a href="{{ route('shop') }}" class="btn btn-premium-pink mt-3">Start Exploring</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach($wishlist as $item)
                        @php $product = $item->product; @endphp
                        @if($product)
                            <div class="col-6 col-md-4 col-lg-3" id="wishlist-item-{{ $item->id }}">
                                <div class="product-card">
                                    <a href="{{ route('wishlist.remove', $item->id) }}" class="product-wishlist-btn bg-danger text-white border-0" title="Remove from Wishlist">
                                        <i class="bi bi-x-lg" style="font-size: 0.85rem;"></i>
                                    </a>

                                    <div class="product-image-wrapper">
                                        <a href="{{ route('product.show', $product->slug) }}">
                                            <img src="{{ !empty($product->images) ? $product->images[0] : 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?q=80&w=600' }}" alt="{{ $product->name }}" class="product-img">
                                        </a>
                                    </div>

                                    <div class="product-card-body">
                                        <span class="product-cat">{{ $product->category->name }}</span>
                                        <a href="{{ route('product.show', $product->slug) }}" class="product-name-link">{{ $product->name }}</a>
                                        
                                        <div class="product-price-wrapper">
                                            @if($product->sale_price)
                                                <span class="product-price-reg text-danger">${{ number_format($product->sale_price, 2) }}</span>
                                                <span class="product-price-old">${{ number_format($product->price, 2) }}</span>
                                            @else
                                                <span class="product-price-reg">${{ number_format($product->price, 2) }}</span>
                                            @endif
                                        </div>

                                        <div class="d-flex flex-column gap-2 mt-auto">
                                            @if($product->stock > 0)
                                                <a href="{{ route('wishlist.move', $item->id) }}" class="btn btn-premium-pink btn-sm py-2">
                                                    <i class="bi bi-cart-plus"></i> Move To Cart
                                                </a>
                                            @else
                                                <button class="btn btn-secondary btn-sm py-2" disabled>
                                                    Out of Stock
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@endsection
