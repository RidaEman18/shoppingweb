@extends('layouts.admin')

@section('title', 'Admin Dashboard – Jenny Beauty & Jewelry')
@section('page_title', 'Dashboard Overview')

@section('content')

    
    <div class="row g-3 mb-4">
        
        
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm p-4 h-100" style="background-color: var(--card-bg); border-radius: 20px;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-bold text-uppercase">Total Sales</span>
                    <div class="text-pink bg-light p-2 rounded-circle d-flex justify-content-center align-items-center" style="width: 40px; height: 40px; color: var(--accent-pink);">
                        <i class="bi bi-currency-dollar fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold m-0">${{ number_format($totalSales, 2) }}</h3>
                <span class="text-success small"><i class="bi bi-arrow-up-short"></i> +12.5% this month</span>
            </div>
        </div>

       
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm p-4 h-100" style="background-color: var(--card-bg); border-radius: 20px;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-bold text-uppercase">Total Orders</span>
                    <div class="text-warning bg-light p-2 rounded-circle d-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-bag-check fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold m-0">{{ $totalOrders }}</h3>
                <span class="text-success small"><i class="bi bi-arrow-up-short"></i> +8.2% this week</span>
            </div>
        </div>

        
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm p-4 h-100" style="background-color: var(--card-bg); border-radius: 20px;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-bold text-uppercase">Products</span>
                    <div class="text-primary bg-light p-2 rounded-circle d-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-box-seam fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold m-0">{{ $totalProducts }}</h3>
                <span class="text-muted small">8 categories seeded</span>
            </div>
        </div>

        
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm p-4 h-100" style="background-color: var(--card-bg); border-radius: 20px;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-bold text-uppercase">Customers</span>
                    <div class="text-info bg-light p-2 rounded-circle d-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-people fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold m-0">{{ $totalCustomers }}</h3>
                <span class="text-success small"><i class="bi bi-arrow-up-short"></i> +15.3% new users</span>
            </div>
        </div>

    </div>

    
    <div class="row g-4 mb-4">
        
        
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4" style="background-color: var(--card-bg); border-radius: 20px;">
                <h5 class="fw-bold mb-4">Revenue Growth ({{ date('Y') }})</h5>
                <div style="height: 320px;">
                    <canvas id="adminSalesChart" data-sales="{{ json_encode($salesData) }}"></canvas>
                </div>
            </div>
        </div>

        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4" style="background-color: var(--card-bg); border-radius: 20px;">
                <h5 class="fw-bold mb-4">Products Per Category</h5>
                <div style="height: 320px;">
                    <canvas id="adminCategoriesChart" 
                            data-labels="{{ json_encode($categoriesShare->pluck('name')) }}" 
                            data-counts="{{ json_encode($categoriesShare->pluck('products_count')) }}">
                    </canvas>
                </div>
            </div>
        </div>

    </div>

    
    <div class="row g-4">
        
        
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4" style="background-color: var(--card-bg); border-radius: 20px;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0">Recent Orders</h5>
                    <a href="{{ route('admin.orders') }}" class="btn btn-premium-outline btn-sm">Manage Orders</a>
                </div>

                @if($recentOrders->isEmpty())
                    <div class="text-center py-4">
                        <p class="text-muted small">No orders recorded yet.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr class="text-muted small">
                                    <th scope="col" style="border-bottom-width: 1px;">Order ID</th>
                                    <th scope="col" style="border-bottom-width: 1px;">Customer</th>
                                    <th scope="col" style="border-bottom-width: 1px;">Date</th>
                                    <th scope="col" style="border-bottom-width: 1px;" class="text-end">Total Amount</th>
                                    <th scope="col" style="border-bottom-width: 1px;" class="text-center">Status</th>
                                    <th scope="col" style="border-bottom-width: 1px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                    <tr>
                                        <td class="py-3 fw-bold small">#{{ $order->id }}</td>
                                        <td class="py-3 small">{{ $order->full_name }}</td>
                                        <td class="py-3 small">{{ $order->created_at->format('M d, Y') }}</td>
                                        <td class="py-3 text-end fw-bold text-pink small" style="color: var(--accent-pink);">${{ number_format($order->total_amount, 2) }}</td>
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
                                            <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="btn btn-sm btn-light border" title="Print Invoice"><i class="bi bi-printer"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

    </div>

@endsection

@section('scripts')
    
    <script src="{{ asset('assets/js/admin.js') }}"></script>
@endsection
