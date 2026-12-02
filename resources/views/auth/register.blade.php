@extends('layouts.app')

@section('title', 'Register - Real Estate Exchange')

@section('content')
    <div class="auth-wrapper">
        <div class="card-panel">
            <h1 class="page-title" style="margin-bottom: 6px;">Create Account</h1>
            <p class="page-subtitle" style="margin-bottom: 22px;">
                Register to browse and publish real estate listings.
            </p>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="form-control"
                        required
                        autofocus
                    >
                    @error('name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control"
                        required
                    >
                    @error('email')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control"
                        required
                    >
                    <div class="form-hint">Minimum 8 characters.</div>
                    @error('password')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Register
                </button>
            </form>

            <p style="margin: 18px 0 0; text-align: center; font-size: 0.92rem; color: #4b5563;">
                Already have an account? <a href="{{ route('login') }}">Login here</a>
            </p>
        </div>
    </div>
@endsection
