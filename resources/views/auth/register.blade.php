@extends('layouts.app')

@section('title', 'Create Account – Jenny Beauty & Jewelry Store')

@section('content')

    <div class="auth-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6" data-aos="zoom-in">
                    <div class="auth-card p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h2 class="display-font text-pink mb-1" style="color: var(--accent-pink);">Create Account</h2>
                            <p class="text-muted small">Join us and experience premium cosmetics &amp; jewelry perks</p>
                        </div>

                        <form action="{{ route('register.post') }}" method="POST">
                            @csrf
                            
                            
                            <div class="mb-3">
                                <label for="name" class="form-label small fw-bold">Full Name</label>
                                <input type="text" class="form-control form-control-custom @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Ali Akbar" required autocomplete="name" autofocus>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            
                            <div class="mb-3">
                                <label for="email" class="form-label small fw-bold">Email Address</label>
                                <input type="email" class="form-control form-control-custom @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="ali@example.com" required autocomplete="email">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            
                            <div class="row mb-3">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <label for="password" class="form-label small fw-bold">Password</label>
                                    <input type="password" class="form-control form-control-custom @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required autocomplete="new-password">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-6">
                                    <label for="password_confirmation" class="form-label small fw-bold">Confirm Password</label>
                                    <input type="password" class="form-control form-control-custom" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required autocomplete="new-password">
                                </div>
                            </div>

                            
                            <button type="submit" class="btn btn-premium-pink w-100 py-3 mb-3">Create Account</button>
                            
                            <div class="text-center mt-3">
                                <span class="small text-muted">Already have an account? <a href="{{ route('login') }}" class="text-pink fw-bold" style="color: var(--accent-pink);">Sign In</a></span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
