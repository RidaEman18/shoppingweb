@extends('layouts.admin')

@section('title', 'Orders Management – Jenny Beauty & Jewelry')
@section('page_title', 'Order Management')

@section('content')

   
    <div class="d-flex justify-content-between align-items-center mb-4">
        <span class="text-muted small">Update tracking status and download invoices</span>
    </div>

   
    <div class="card border-0 shadow-sm p-4" style="background-color: var(--card-bg); border-radius: 20px;">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted small">
                        <th scope="col" style="border-bottom-width: 1px; width: 80px;">Order ID</th>
                        <th scope="col" style="border-bottom-width: 1px;">Customer Name</th>
                        <th scope="col" style="border-bottom-width: 1px;">Email / Cell Phone</th>
                        <th scope="col" style="border-bottom-width: 1px;">Date Placed</th>
                        <th scope="col" style="border-bottom-width: 1px;" class="text-end">Total Amount</th>
                        <th scope="col" style="border-bottom-width: 1px;" class="text-center">Status</th>
                        <th scope="col" style="border-bottom-width: 1px;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td class="py-3 fw-bold small">#{{ $order->id }}</td>
                            <td class="py-3 small">
                                <span class="fw-bold d-block">{{ $order->full_name }}</span>
                                @if($order->user)
                                    <span class="text-pink small" style="color: var(--accent-pink);">Registered User</span>
                                @else
                                    <span class="text-muted small">Guest checkout</span>
                                @endif
                            </td>
                            <td class="py-3 small">
                                <span class="d-block">{{ $order->email }}</span>
                                <span class="text-muted small">{{ $order->cell_phone }}</span>
                            </td>
                            <td class="py-3 text-muted small">{{ $order->created_at->format('M d, Y h:i A') }}</td>
                            <td class="py-3 text-end fw-bold text-pink small" style="color: var(--accent-pink);">${{ number_format($order->total_amount, 2) }}</td>
                            <td class="py-3 text-center">
                                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="d-inline-block">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="font-size: 0.8rem; border-radius: 8px; width: 120px; font-weight: 500; background-color: var(--bg-primary);">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </form>
                            </td>
                            <td class="py-3 text-end">
                                <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="btn btn-sm btn-light border py-1.5 px-2.5" title="Print Invoice / View Details">
                                    <i class="bi bi-printer-fill me-1"></i> Invoice
                                </a>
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
    </div>

@endsection
