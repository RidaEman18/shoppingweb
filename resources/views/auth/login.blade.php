@extends('layouts.app')

@section('title', 'Sign In – Jenny Beauty & Jewelry Store')

@section('content')

    <div class="auth-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5" data-aos="zoom-in">
                    <div class="auth-card p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h2 class="display-font text-pink mb-1" style="color: var(--accent-pink);">Welcome Back</h2>
                            <p class="text-muted small">Enter your credentials to access your store account</p>
                        </div>

                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf
                            
                            
                            <div class="mb-3">
                                <label for="email" class="form-label small fw-bold">Email Address</label>
                                <input type="email" class="form-control form-control-custom @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required autocomplete="email" autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <label for="password" class="form-label small fw-bold">Password</label>
                                </div>
                                <input type="password" class="form-control form-control-custom @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            
                            <div class="mb-4 form-check d-flex justify-content-between align-items-center">
                                <div>
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                    <label class="form-check-label small text-muted" for="remember">Remember me</label>
                                </div>
                            </div>

                            
                            <button type="submit" class="btn btn-premium-pink w-100 py-3 mb-3">Sign In</button>
                            
                            <div class="text-center mt-3">
                                <span class="small text-muted">Don't have an account? <a href="{{ route('register') }}" class="text-pink fw-bold" style="color: var(--accent-pink);">Sign Up</a></span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
