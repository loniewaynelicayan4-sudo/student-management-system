@extends('layouts.app')

@section('title', 'Login - Student Management System')

@section('content')
<div class="auth-wrap">
    <div class="card auth-card">
        <div class="card-body">
            <h1>Welcome back</h1>
            <p>Log in to manage student records.</p>

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="field" style="margin-bottom:1rem;">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="you@example.com">
                    @error('email') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="field" style="margin-bottom:1rem;">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Enter your password">
                    @error('password') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <label style="display:flex; align-items:center; gap:.5rem; margin-bottom:1.25rem; font-weight:500; color:var(--muted);">
                    <input type="checkbox" name="remember" value="1" style="width:auto;" {{ old('remember') ? 'checked' : '' }}>
                    Remember me
                </label>

                <button type="submit" class="btn btn-primary" style="width:100%;">Login</button>
            </form>

            <div class="auth-footer">
                Don't have an account? <a href="{{ route('register') }}">Register here</a>
            </div>
        </div>
    </div>
</div>
@endsection
