@extends('layouts.app')

@section('title', 'My Dashboard – Jenny Beauty & Jewelry Store')

@section('content')

   
    <section class="py-4 border-bottom" style="background-color: var(--bg-secondary); border-color: var(--border-color) !important;">
        <div class="container">
            <h1 class="display-font fs-2 m-0">My Dashboard</h1>
            <p class="text-muted small mb-0">Welcome back, {{ $user->name }}!</p>
        </div>
    </section>

    
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                
                <!-- Sidebar Nav -->
                <div class="col-lg-3">
                    <div class="card border-0 shadow-sm p-3" style="background-color: var(--card-bg); border-radius: 20px;">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="sidebar-link active" href="{{ route('customer.dashboard') }}">
                                    <i class="bi bi-person-badge"></i> Dashboard Overview
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="sidebar-link" href="{{ route('customer.orders') }}">
                                    <i class="bi bi-clock-history"></i> My Orders
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="sidebar-link" href="{{ route('wishlist.index') }}">
                                    <i class="bi bi-heart"></i> My Wishlist
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                
                <div class="col-lg-9">
                    
                    <div class="row g-3 mb-4">
                        <div class="col-6 col-sm-4">
                            <div class="card border-0 shadow-sm p-4 text-center h-100" style="background-color: var(--card-bg); border-radius: 20px;">
                                <div class="d-inline-flex justify-content-center align-items-center bg-light p-3 rounded-circle text-pink mb-3 mx-auto" style="width: 55px; height: 55px; color: var(--accent-pink);">
                                    <i class="bi bi-cart-check fs-4"></i>
                                </div>
                                <h3 class="fw-bold m-0">{{ $ordersCount }}</h3>
                                <span class="text-muted small">Total Orders</span>
                            </div>
                        </div>

                        <div class="col-6 col-sm-4">
                            <div class="card border-0 shadow-sm p-4 text-center h-100" style="background-color: var(--card-bg); border-radius: 20px;">
                                <div class="d-inline-flex justify-content-center align-items-center bg-light p-3 rounded-circle text-pink mb-3 mx-auto" style="width: 55px; height: 55px; color: var(--accent-pink);">
                                    <i class="bi bi-heart fs-4"></i>
                                </div>
                                <h3 class="fw-bold m-0">{{ $wishlistCount }}</h3>
                                <span class="text-muted small">Wishlist Items</span>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4">
                        
                        <div class="col-md-6" data-aos="fade-right">
                            <div class="card border-0 shadow-sm p-4 h-100" style="background-color: var(--card-bg); border-radius: 20px;">
                                <h5 class="fw-bold mb-4"><i class="bi bi-gear-fill me-2"></i> Account Information</h5>
                                
                                <form action="{{ route('customer.profile.update') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="name" class="form-label small fw-bold">Name</label>
                                        <input type="text" class="form-control form-control-custom" id="name" name="name" value="{{ $user->name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label small fw-bold">Email Address</label>
                                        <input type="email" class="form-control form-control-custom" id="email" name="email" value="{{ $user->email }}" required>
                                    </div>

                                    <h6 class="fw-bold mt-4 mb-3" style="font-size: 0.9rem; color: var(--accent-pink);">Change Password (Optional)</h6>
                                    
                                    <div class="mb-3">
                                        <label for="current_password" class="form-label small text-muted">Current Password</label>
                                        <input type="password" class="form-control form-control-custom @error('current_password') is-invalid @enderror" id="current_password" name="current_password">
                                        @error('current_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="new_password" class="form-label small text-muted">New Password</label>
                                        <input type="password" class="form-control form-control-custom @error('new_password') is-invalid @enderror" id="new_password" name="new_password" placeholder="Min 6 characters">
                                        @error('new_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="new_password_confirmation" class="form-label small text-muted">Confirm New Password</label>
                                        <input type="password" class="form-control form-control-custom" id="new_password_confirmation" name="new_password_confirmation">
                                    </div>

                                    <button type="submit" class="btn btn-premium-pink w-100 py-3 mt-3">Update Profile</button>
                                </form>
                            </div>
                        </div>

                        
                        <div class="col-md-6" data-aos="fade-left">
                            <div class="card border-0 shadow-sm p-4 h-100" style="background-color: var(--card-bg); border-radius: 20px;">
                                <h5 class="fw-bold mb-4"><i class="bi bi-clock-history me-2"></i> Recent Orders</h5>
                                
                                @if($recentOrders->isEmpty())
                                    <div class="text-center py-5">
                                        <i class="bi bi-bag-x fs-1 text-muted"></i>
                                        <p class="text-muted small mt-2">No orders placed yet.</p>
                                        <a href="{{ route('shop') }}" class="btn btn-premium-pink btn-sm mt-1">Shop Now</a>
                                    </div>
                                @else
                                    <div class="d-flex flex-column gap-3">
                                        @foreach($recentOrders as $order)
                                            <div class="p-3 border rounded-3 d-flex justify-content-between align-items-center">
                                                <div>
                                                    <span class="fw-bold small d-block">Order #{{ $order->id }}</span>
                                                    <span class="text-muted small d-block">{{ $order->created_at->format('M d, Y') }}</span>
                                                    <span class="fw-bold small text-pink" style="color: var(--accent-pink);">${{ number_format($order->total_amount, 2) }}</span>
                                                </div>
                                                <div class="text-end">
                                                    @if($order->status == 'pending')
                                                        <span class="badge bg-warning text-dark mb-2 d-block">Pending</span>
                                                    @elseif($order->status == 'processing')
                                                        <span class="badge bg-info text-dark mb-2 d-block">Processing</span>
                                                    @elseif($order->status == 'shipped')
                                                        <span class="badge bg-primary mb-2 d-block">Shipped</span>
                                                    @elseif($order->status == 'delivered')
                                                        <span class="badge bg-success mb-2 d-block">Delivered</span>
                                                    @else
                                                        <span class="badge bg-danger mb-2 d-block">Cancelled</span>
                                                    @endif
                                                    <a href="{{ route('customer.order_detail', $order->id) }}" class="btn btn-sm btn-premium-outline py-1 px-2.5" style="font-size: 0.75rem;">View</a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="text-center mt-4">
                                        <a href="{{ route('customer.orders') }}" class="small text-pink fw-bold" style="color: var(--accent-pink);">View All Orders <i class="bi bi-arrow-right"></i></a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
