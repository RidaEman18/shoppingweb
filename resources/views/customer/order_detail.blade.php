@extends('layouts.app')

@section('title', 'Order Details #' . $order->id . ' – Jenny Beauty & Jewelry Store')

@section('content')

    
    <section class="py-4 border-bottom" style="background-color: var(--bg-secondary); border-color: var(--border-color) !important;">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customer.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customer.orders') }}">Orders</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Order #{{ $order->id }}</li>
                </ol>
            </nav>
            <h1 class="display-font fs-2 m-0">Order Details</h1>
        </div>
    </section>

    
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                
                <!-- Sidebar Nav -->
                <div class="col-lg-3 d-none d-lg-block">
                    <div class="card border-0 shadow-sm p-3" style="background-color: var(--card-bg); border-radius: 20px;">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="sidebar-link" href="{{ route('customer.dashboard') }}">
                                    <i class="bi bi-person-badge"></i> Dashboard Overview
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="sidebar-link active" href="{{ route('customer.orders') }}">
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
                    <div class="card border-0 shadow-sm p-4" style="background-color: var(--card-bg); border-radius: 20px;">
                        
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center border-bottom pb-3 mb-4" style="border-color: var(--border-color) !important;">
                            <div>
                                <h4 class="fw-bold mb-1">Order #{{ $order->id }}</h4>
                                <span class="text-muted small">Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}</span>
                            </div>
                            <div class="mt-2 mt-sm-0">
                                @if($order->status == 'pending')
                                    <span class="badge bg-warning text-dark p-2 fs-6">Pending</span>
                                @elseif($order->status == 'processing')
                                    <span class="badge bg-info text-dark p-2 fs-6">Processing</span>
                                @elseif($order->status == 'shipped')
                                    <span class="badge bg-primary p-2 fs-6">Shipped</span>
                                @elseif($order->status == 'delivered')
                                    <span class="badge bg-success p-2 fs-6">Delivered</span>
                                @else
                                    <span class="badge bg-danger p-2 fs-6">Cancelled</span>
                                @endif
                            </div>
                        </div>

                        
                        <div class="row g-4 mb-5">
                            <div class="col-sm-6">
                                <h6 class="fw-bold text-uppercase text-pink mb-3" style="color: var(--accent-pink); font-size: 0.8rem; letter-spacing: 1px;">Delivery Address</h6>
                                <p class="small text-muted mb-1" style="font-weight: 600;">{{ $order->full_name }}</p>
                                <p class="small text-muted mb-1">{{ $order->address }}</p>
                                <p class="small text-muted mb-1">Email: {{ $order->email }}</p>
                                <p class="small text-muted">Phone: {{ $order->cell_phone }}</p>
                            </div>
                            
                            <div class="col-sm-6">
                                <h6 class="fw-bold text-uppercase text-pink mb-3" style="color: var(--accent-pink); font-size: 0.8rem; letter-spacing: 1px;">Order Metadata</h6>
                                @if($order->dob)
                                    <p class="small text-muted mb-1">DOB: {{ $order->dob->format('Y-m-d') }}</p>
                                @endif
                                @if($order->work_phone)
                                    <p class="small text-muted mb-1">Work Phone: {{ $order->work_phone }}</p>
                                @endif
                                @if($order->category_remarks)
                                    <p class="small text-muted mb-0"><strong>Remarks:</strong> {{ $order->category_remarks }}</p>
                                @endif
                            </div>
                        </div>

                        
                        <h6 class="fw-bold text-uppercase text-pink mb-3" style="color: var(--accent-pink); font-size: 0.8rem; letter-spacing: 1px;">Items Ordered</h6>
                        <div class="table-responsive mb-4">
                            <table class="table align-middle">
                                <thead>
                                    <tr class="text-muted small">
                                        <th scope="col" style="border-bottom-width: 1px;">Product</th>
                                        <th scope="col" style="border-bottom-width: 1px;" class="text-center">Price</th>
                                        <th scope="col" style="border-bottom-width: 1px;" class="text-center">Quantity</th>
                                        <th scope="col" style="border-bottom-width: 1px;" class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td class="py-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    @if($item->product)
                                                        <img src="{{ !empty($item->product->images) ? $item->product->images[0] : 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?q=80&w=600' }}" alt="{{ $item->product->name }}" class="rounded-2" style="width: 45px; height: 45px; object-fit: cover;">
                                                        <a href="{{ route('product.show', $item->product->slug) }}" class="fw-bold small text-decoration-none text-reset">{{ $item->product->name }}</a>
                                                    @else
                                                        <span class="text-muted small italic">Product Unavailable</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="text-center py-3">
                                                <span class="small">${{ number_format($item->price, 2) }}</span>
                                            </td>
                                            <td class="text-center py-3">
                                                <span class="small">{{ $item->quantity }}</span>
                                            </td>
                                            <td class="text-end py-3">
                                                <span class="small fw-bold">${{ number_format($item->price * $item->quantity, 2) }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        
                        <div class="row justify-content-end">
                            <div class="col-md-5">
                                <div class="p-3 border rounded-3 bg-light">
                                    <div class="d-flex justify-content-between mb-2 small">
                                        <span class="text-muted">Subtotal:</span>
                                        <span class="fw-bold">${{ number_format($order->total_amount - ($order->total_amount > 50 ? 0 : 5), 2) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2 small">
                                        <span class="text-muted">Shipping:</span>
                                        <span class="fw-bold">{{ $order->total_amount > 50 ? 'Free' : '$5.00' }}</span>
                                    </div>
                                    <hr class="my-2">
                                    <div class="d-flex justify-content-between mb-0">
                                        <span class="fw-bold">Total Paid:</span>
                                        <span class="fw-bold text-pink" style="color: var(--accent-pink);">${{ number_format($order->total_amount, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
