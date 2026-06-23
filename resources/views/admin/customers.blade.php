@extends('layouts.admin')

@section('title', 'Customers Management – Jenny Beauty & Jewelry')
@section('page_title', 'Customer Management')

@section('content')

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <span class="text-muted small">Manage user profiles and order distributions</span>
    </div>

    
    <div class="card border-0 shadow-sm p-4" style="background-color: var(--card-bg); border-radius: 20px;">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted small">
                        <th scope="col" style="border-bottom-width: 1px; width: 60px;">ID</th>
                        <th scope="col" style="border-bottom-width: 1px;">Customer Name</th>
                        <th scope="col" style="border-bottom-width: 1px;">Email</th>
                        <th scope="col" style="border-bottom-width: 1px;" class="text-center">Total Orders</th>
                        <th scope="col" style="border-bottom-width: 1px;">Date Registered</th>
                        <th scope="col" style="border-bottom-width: 1px;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                        <tr>
                            <td class="py-3 fw-bold small">#{{ $customer->id }}</td>
                            <td class="py-3 fw-bold small">{{ $customer->name }}</td>
                            <td class="py-3 text-muted small">{{ $customer->email }}</td>
                            <td class="py-3 text-center fw-bold small">{{ $customer->orders_count }}</td>
                            <td class="py-3 text-muted small">{{ $customer->created_at->format('M d, Y') }}</td>
                            <td class="py-3 text-end">
                                <a href="{{ route('admin.customers.edit', $customer->id) }}" class="btn btn-sm btn-light border me-1" title="Edit Customer"><i class="bi bi-pencil-square"></i></a>
                                <a href="{{ route('admin.customers.delete', $customer->id) }}" class="btn btn-sm btn-light border text-danger" onclick="return confirm('Are you sure you want to delete this customer account?')" title="Delete Customer"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $customers->links('pagination::bootstrap-5') }}
        </div>
    </div>

@endsection
