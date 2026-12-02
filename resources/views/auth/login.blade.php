@extends('layouts.app')

@section('title', 'Login - Real Estate Exchange')

@section('content')
    <div class="auth-wrapper">
        <div class="card-panel">
            <h1 class="page-title" style="margin-bottom: 6px;">Login</h1>
            <p class="page-subtitle" style="margin-bottom: 22px;">
                Sign in to view and manage property listings.
            </p>

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control"
                        required
                        autofocus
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
                    @error('password')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Login
                </button>
            </form>

            <p style="margin: 18px 0 0; text-align: center; font-size: 0.92rem; color: #4b5563;">
                New user? <a href="{{ route('register') }}">Create an account</a>
            </p>
        </div>
    </div>
@endsection
