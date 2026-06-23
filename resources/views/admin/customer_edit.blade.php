@extends('layouts.admin')

@section('title', 'Edit Customer – Jenny Beauty & Jewelry')
@section('page_title', 'Edit Customer')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 p-md-5" style="background-color: var(--card-bg); border-radius: 20px;">
                <h5 class="fw-bold mb-4">Edit Customer Profile</h5>

                <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-bold">Customer Name</label>
                        <input type="text" class="form-control form-control-custom" id="name" name="name" value="{{ $customer->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-bold">Email Address</label>
                        <input type="email" class="form-control form-control-custom" id="email" name="email" value="{{ $customer->email }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label small fw-bold">New Password (Leave blank to keep current)</label>
                        <input type="password" class="form-control form-control-custom" id="password" name="password" placeholder="••••••••">
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.customers') }}" class="btn btn-light border py-2.5 px-4" style="border-radius: 50px; font-size: 0.9rem;">Cancel</a>
                        <button type="submit" class="btn btn-premium-pink py-2.5 px-4 flex-grow-1">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
