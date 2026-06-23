@extends('layouts.app')

@section('title', 'My Orders – Jenny Beauty & Jewelry Store')

@section('content')

    <section class="py-4 border-bottom" style="background-color: var(--bg-secondary); border-color: var(--border-color) !important;">
        <div class="container">
            <h1 class="display-font fs-2 m-0">My Orders</h1>
            <p class="text-muted small mb-0">Track and review all your purchases</p>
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
                        <h5 class="fw-bold mb-4">Order History</h5>
                        
                        @if($orders->isEmpty())
                            <div class="text-center py-5">
                                <i class="bi bi-bag-x fs-1 text-pink" style="color: var(--accent-pink);"></i>
                                <h4 class="mt-3">No Orders Found</h4>
                                <p class="text-muted small">You haven't placed any orders yet.</p>
                                <a href="{{ route('shop') }}" class="btn btn-premium-pink mt-2">Browse Catalog</a>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                        <tr class="text-muted small">
                                            <th scope="col" style="border-bottom-width: 1px;">Order ID</th>
                                            <th scope="col" style="border-bottom-width: 1px;">Date</th>
                                            <th scope="col" style="border-bottom-width: 1px;">Shipped To</th>
                                            <th scope="col" style="border-bottom-width: 1px;" class="text-center">Total Amount</th>
                                            <th scope="col" style="border-bottom-width: 1px;" class="text-center">Status</th>
                                            <th scope="col" style="border-bottom-width: 1px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($orders as $order)
                                            <tr>
                                                <td class="py-3 fw-bold small">#{{ $order->id }}</td>
                                                <td class="py-3 small">{{ $order->created_at->format('M d, Y') }}</td>
                                                <td class="py-3 small text-truncate" style="max-width: 180px;">{{ $order->full_name }}</td>
                                                <td class="py-3 text-center fw-bold text-pink small" style="color: var(--accent-pink);">${{ number_format($order->total_amount, 2) }}</td>
                                                <td class="py-3 text-center">
                                                    @if($order->status == 'pending')
                                                        <span class="badge bg-warning text-dark">Pending</span>
                                                    @elseif($order->status == 'processing')
                                                        <span class="badge bg-info text-dark">Processing</span>
                                                    @elseif($order->status == 'shipped')
                                                        <span class="badge bg-primary">Shipped</span>
                                                    @elseif($order->status == 'delivered')
                                                        <span class="badge bg-success">Delivered</span>
                                                    @else
                                                        <span class="badge bg-danger">Cancelled</span>
                                                    @endif
                                                </td>
                                                <td class="py-3 text-end">
                                                    <a href="{{ route('customer.order_detail', $order->id) }}" class="btn btn-sm btn-premium-outline">Details</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-4">
                                {{ $orders->links('pagination::bootstrap-5') }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
