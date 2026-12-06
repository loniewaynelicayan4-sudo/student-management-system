@extends('layouts.app')

@section('title', 'Register - Student Management System')

@section('content')
<div class="auth-wrap">
    <div class="card auth-card">
        <div class="card-body">
            <h1>Create account</h1>
            <p>Register to access the Student Management System.</p>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="field" style="margin-bottom:1rem;">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Your name">
                    @error('name') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="field" style="margin-bottom:1rem;">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="you@example.com">
                    @error('email') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="field" style="margin-bottom:1rem;">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="new-password" placeholder="At least 8 characters">
                    @error('password') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="field" style="margin-bottom:1.25rem;">
                    <label for="password_confirmation">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Re-enter password">
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">Register</button>
            </form>

            <div class="auth-footer">
                Already have an account? <a href="{{ route('login') }}">Login here</a>
            </div>
        </div>
    </div>
</div>
@endsection
