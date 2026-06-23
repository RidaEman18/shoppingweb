@extends('layouts.admin')

@section('title', 'Reports & Analytics – Jenny Beauty & Jewelry')
@section('page_title', 'Reports & Analytics')

@section('content')

    
    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm p-3 text-center" style="background-color: var(--card-bg); border-radius: 16px;">
                <h6 class="text-muted small mb-2">Best Selling Products</h6>
                <a href="{{ route('admin.reports.export', 'products') }}" class="btn btn-premium-pink btn-sm w-100">
                    <i class="bi bi-download"></i> Export CSV (Excel)
                </a>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm p-3 text-center" style="background-color: var(--card-bg); border-radius: 16px;">
                <h6 class="text-muted small mb-2">Top Customers</h6>
                <a href="{{ route('admin.reports.export', 'customers') }}" class="btn btn-premium-pink btn-sm w-100">
                    <i class="bi bi-download"></i> Export CSV (Excel)
                </a>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm p-3 text-center" style="background-color: var(--card-bg); border-radius: 16px;">
                <h6 class="text-muted small mb-2">Revenue Statistics</h6>
                <a href="{{ route('admin.reports.export', 'sales') }}" class="btn btn-premium-pink btn-sm w-100">
                    <i class="bi bi-download"></i> Export CSV (Excel)
                </a>
            </div>
        </div>
    </div>

    
    <div class="row g-4 mb-4">
        
        
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 h-100" style="background-color: var(--card-bg); border-radius: 20px;">
                <h5 class="fw-bold mb-3"><i class="bi bi-star-fill text-warning me-2"></i> Top 10 Best Selling Products</h5>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th scope="col">Name</th>
                                <th scope="col" class="text-center">Sold</th>
                                <th scope="col" class="text-end">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $prod)
                                <tr>
                                    <td class="py-2.5 small fw-bold">{{ $prod->name }}</td>
                                    <td class="py-2.5 text-center small">{{ $prod->units_sold ?? 0 }}</td>
                                    <td class="py-2.5 text-end text-pink fw-bold small" style="color: var(--accent-pink);">${{ number_format($prod->revenue ?? 0, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted small">No transactions completed.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 h-100" style="background-color: var(--card-bg); border-radius: 20px;">
                <h5 class="fw-bold mb-3"><i class="bi bi-people-fill text-pink me-2" style="color: var(--accent-pink);"></i> Top 10 Customers</h5>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th scope="col">Customer</th>
                                <th scope="col" class="text-center">Orders</th>
                                <th scope="col" class="text-end">Total Spent</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topCustomers as $cust)
                                <tr>
                                    <td class="py-2.5 small fw-bold">
                                        <span class="d-block">{{ $cust->name }}</span>
                                        <span class="text-muted small" style="font-size: 0.75rem;">{{ $cust->email }}</span>
                                    </td>
                                    <td class="py-2.5 text-center small">{{ $cust->orders_count }}</td>
                                    <td class="py-2.5 text-end text-pink fw-bold small" style="color: var(--accent-pink);">${{ number_format($cust->total_spent ?? 0, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted small">No customer transactions.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    
    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4" style="background-color: var(--card-bg); border-radius: 20px;">
                <h5 class="fw-bold mb-3"><i class="bi bi-calendar3 me-2"></i> Daily Sales Statistics (Recent)</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th scope="col">Date</th>
                                <th scope="col" class="text-center">Orders Completed</th>
                                <th scope="col" class="text-end">Revenue ($)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($salesStats as $stat)
                                <tr>
                                    <td class="py-3 small fw-bold">{{ $stat->date }}</td>
                                    <td class="py-3 text-center small">{{ $stat->count }}</td>
                                    <td class="py-3 text-end text-pink fw-bold small" style="color: var(--accent-pink);">${{ number_format($stat->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted small">No transactions completed.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
