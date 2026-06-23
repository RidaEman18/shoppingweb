@extends('layouts.app')

@section('title', 'Shopping Cart – Jenny Beauty & Jewelry Store')

@section('content')

    
    <section class="py-4 border-bottom" style="background-color: var(--bg-secondary); border-color: var(--border-color) !important;">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Shopping Cart</li>
                </ol>
            </nav>
            <h1 class="display-font fs-2 m-0">Your Cart</h1>
        </div>
    </section>

    
    <section class="py-5" id="cart-table-container">
        <div class="container">
            @if(empty($cart))
                <div class="text-center py-5">
                    <i class="bi bi-cart fs-1 text-muted"></i>
                    <h3 class="mt-3">Your Shopping Cart is Empty</h3>
                    <p class="text-muted small">Looks like you haven't added any products to your cart yet.</p>
                    <a href="{{ route('shop') }}" class="btn btn-premium-pink mt-3">Start Shopping</a>
                </div>
            @else
                <div class="row g-5">
                    
                    
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm p-4" style="background-color: var(--card-bg); border-radius: 20px;">
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                        <tr class="text-muted small">
                                            <th scope="col" style="border-bottom-width: 1px;">Product</th>
                                            <th scope="col" style="border-bottom-width: 1px;" class="text-center">Price</th>
                                            <th scope="col" style="border-bottom-width: 1px;" class="text-center">Quantity</th>
                                            <th scope="col" style="border-bottom-width: 1px;" class="text-end">Total</th>
                                            <th scope="col" style="border-bottom-width: 1px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cart as $id => $item)
                                            <tr id="cart-row-{{ $id }}">
                                                <td class="py-3">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="rounded-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                        <div>
                                                            <a href="{{ route('product.show', $item['slug']) }}" class="fw-bold text-decoration-none text-reset small">{{ $item['name'] }}</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center py-3">
                                                    <span class="small">${{ number_format($item['price'], 2) }}</span>
                                                </td>
                                                <td class="py-3">
                                                    <div class="d-flex justify-content-center align-items-center gap-1 mx-auto" style="max-width: 120px;">
                                                        <button class="btn btn-sm btn-light border qty-adjust-btn qty-minus" data-target="qty-{{ $id }}"><i class="bi bi-dash"></i></button>
                                                        <input type="number" id="qty-{{ $id }}" class="form-control form-control-sm text-center cart-qty-input border-0 bg-light" data-product-id="{{ $id }}" value="{{ $item['quantity'] }}" min="1" max="{{ $item['max_stock'] }}" style="width: 50px; font-weight: 600;" readonly>
                                                        <button class="btn btn-sm btn-light border qty-adjust-btn qty-plus" data-target="qty-{{ $id }}"><i class="bi bi-plus"></i></button>
                                                    </div>
                                                </td>
                                                <td class="text-end py-3">
                                                    <span id="line-total-{{ $id }}" class="fw-bold small">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                                </td>
                                                <td class="text-end py-3">
                                                    <a href="{{ route('cart.remove', $id) }}" class="text-danger" title="Remove Item"><i class="bi bi-trash"></i></a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('shop') }}" class="btn btn-premium-outline btn-sm">
                                    <i class="bi bi-arrow-left"></i> Continue Shopping
                                </a>
                                <a href="{{ route('cart.clear') }}" class="text-muted small"><i class="bi bi-trash-fill"></i> Clear Shopping Cart</a>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm p-4" style="background-color: var(--card-bg); border-radius: 20px;">
                            <h5 class="fw-bold mb-4">Order Summary</h5>
                            
                            <div class="d-flex justify-content-between mb-3 small">
                                <span class="text-muted">Subtotal</span>
                                <span id="cart-subtotal" class="fw-bold">${{ number_format($totals['subtotal'], 2) }}</span>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-3 small">
                                <span class="text-muted">Shipping</span>
                                <span id="cart-shipping" class="fw-bold">
                                    @if($totals['shipping'] == 0)
                                        Free
                                    @else
                                        ${{ number_format($totals['shipping'], 2) }}
                                    @endif
                                </span>
                            </div>
                            
                            <hr style="border-color: var(--border-color)">
                            
                            <div class="d-flex justify-content-between mb-4">
                                <span class="fw-bold">Total Amount</span>
                                <span id="cart-total" class="fw-bold fs-5 text-pink" style="color: var(--accent-pink);">${{ number_format($totals['total'], 2) }}</span>
                            </div>

                            <a href="{{ route('checkout.index') }}" class="btn btn-premium-pink w-100 py-3">
                                Proceed to Checkout <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                </div>
            @endif
        </div>
    </section>

@endsection
