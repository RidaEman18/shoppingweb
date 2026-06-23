@extends('layouts.app')

@section('title', 'Secure Checkout – Jenny Beauty & Jewelry Store')

@section('content')

    
    <section class="py-4 border-bottom" style="background-color: var(--bg-secondary); border-color: var(--border-color) !important;">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('cart.index') }}">Cart</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                </ol>
            </nav>
            <h1 class="display-font fs-2 m-0">Checkout</h1>
        </div>
    </section>

    
    <section class="py-5">
        <div class="container">
            <div class="row g-5">
                
                
                <div class="col-lg-7" data-aos="fade-right">
                    <div class="card border-0 shadow-sm p-4 p-md-5" style="background-color: var(--card-bg); border-radius: 20px;">
                        <h4 class="display-font mb-4">Billing &amp; Delivery Details</h4>
                        
                        <form action="{{ route('checkout.place') }}" method="POST" id="checkout-form">
                            @csrf
                            <div class="row g-3">
                                
                                <div class="col-12">
                                    <label for="full_name" class="form-label small fw-bold">Full Name</label>
                                    <input type="text" class="form-control form-control-custom @error('full_name') is-invalid @enderror" id="full_name" name="full_name" value="{{ old('full_name', auth()->check() ? auth()->user()->name : '') }}" placeholder="Ali Akbar" required>
                                    @error('full_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-12">
                                    <label for="email" class="form-label small fw-bold">Email Address</label>
                                    <input type="email" class="form-control form-control-custom @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', auth()->check() ? auth()->user()->email : '') }}" placeholder="ali@example.com" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="cell_phone" class="form-label small fw-bold">Cell Number</label>
                                    <input type="text" class="form-control form-control-custom @error('cell_phone') is-invalid @enderror" id="cell_phone" name="cell_phone" value="{{ old('cell_phone') }}" placeholder="+1 (555) 000-0000" required>
                                    @error('cell_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="work_phone" class="form-label small fw-bold">Work Phone Number (Optional)</label>
                                    <input type="text" class="form-control form-control-custom @error('work_phone') is-invalid @enderror" id="work_phone" name="work_phone" value="{{ old('work_phone') }}" placeholder="+1 (555) 111-1111">
                                    @error('work_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-12">
                                    <label for="address" class="form-label small fw-bold">Delivery Address</label>
                                    <textarea class="form-control form-control-custom @error('address') is-invalid @enderror" id="address" name="address" rows="3" placeholder="Street Address, Apartment, City, State, ZIP" required>{{ old('address') }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="dob" class="form-label small fw-bold">Date of Birth</label>
                                    <input type="date" class="form-control form-control-custom @error('dob') is-invalid @enderror" id="dob" name="dob" value="{{ old('dob') }}">
                                    @error('dob')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                
                                <div class="col-12">
                                    <label for="category_remarks" class="form-label small fw-bold">Remarks / Special Instructions</label>
                                    <textarea class="form-control form-control-custom @error('category_remarks') is-invalid @enderror" id="category_remarks" name="category_remarks" rows="3" placeholder="Any specific requirements or delivery notes...">{{ old('category_remarks') }}</textarea>
                                    @error('category_remarks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-premium-pink w-100 py-3">Place Order</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                
                <div class="col-lg-5" data-aos="fade-left">
                    <div class="card border-0 shadow-sm p-4" style="background-color: var(--card-bg); border-radius: 20px;">
                        <h5 class="fw-bold mb-4">Your Order</h5>
                        
                        <div class="d-flex flex-column gap-3 mb-4">
                            @foreach($cart as $item)
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="rounded-2" style="width: 45px; height: 45px; object-fit: cover;">
                                        <div>
                                            <span class="fw-bold small d-block" style="max-width: 220px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $item['name'] }}</span>
                                            <span class="text-muted small">Qty: {{ $item['quantity'] }}</span>
                                        </div>
                                    </div>
                                    <span class="small fw-bold">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                </div>
                            @endforeach
                        </div>

                        <hr style="border-color: var(--border-color)">

                        
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Coupon Code</label>
                            <div class="input-group">
                                <input type="text" class="form-control form-control-custom" placeholder="PROMO20">
                                <button class="btn btn-premium-pink" type="button" onclick="showToast('Coupon code applied successfully! (Demo)', 'success')">Apply</button>
                            </div>
                        </div>

                        <hr style="border-color: var(--border-color)">

                        <div class="d-flex justify-content-between mb-3 small">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-bold">${{ number_format($totals['subtotal'], 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 small">
                            <span class="text-muted">Shipping</span>
                            <span class="fw-bold">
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
                            <span class="fw-bold fs-5 text-pink" style="color: var(--accent-pink);">${{ number_format($totals['total'], 2) }}</span>
                        </div>

                        <div class="bg-light p-3 rounded-3 border small text-muted">
                            <i class="bi bi-shield-lock-fill text-success"></i> Secure payment processed via bank transfer on delivery. Cash on delivery accepted.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
