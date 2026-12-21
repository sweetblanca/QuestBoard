@extends('layouts.app')

@section('title', 'Register | QuestBoard')

@section('content')
    <div class="auth-page register-page">
        <div class="auth-card register-card">

            <header class="guild-mark">
                <div class="symbol">⚔</div>
                <h1>QUESTBOARD</h1>
                <p>Your next adventure begins here.</p>
            </header>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->has('google'))
                <div class="alert alert-error">
                    {{ $errors->first('google') }}
                </div>
            @endif

            <a href="{{ route('google.redirect') }}" class="google-button">
                <svg class="google-icon" viewBox="0 0 48 48" aria-hidden="true">
                    <path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9 3.5l6.7-6.7C35.6 2.4 30.2 0 24 0 14.6 0 6.5 5.4 2.5 13.3l7.8 6.1C12.2 13.6 17.6 9.5 24 9.5z" transform="translate(0 3)"/>
                    <path fill="#4285F4" d="M46.1 24.5c0-1.6-.2-3.1-.5-4.5H24v9h12.4c-.5 2.9-2.1 5.4-4.5 7l7.3 5.7c4.3-4 6.9-9.9 6.9-17.2z"/>
                    <path fill="#FBBC05" d="M10.3 28.6c-.5-1.4-.8-3-.8-4.6s.3-3.2.8-4.6l-7.8-6.1C.9 17 .1 20.4.1 24s.8 7 2.4 10.7l7.8-6.1z"/>
                    <path fill="#34A853" d="M24 48c6.2 0 11.4-2 15.2-5.5l-7.3-5.7c-2 1.3-4.6 2.2-7.9 2.2-6.4 0-11.8-4.1-13.7-9.9l-7.8 6.1C6.5 43.6 14.6 48 24 48z"/>
                </svg>
                Continue with Google
            </a>

            <div class="separator">OR REGISTER WITH EMAIL</div>

            <form method="POST" action="{{ route('register.store') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="name">Adventurer Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your name"
                        autocomplete="name"
                        required
                    >
                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        autocomplete="email"
                        required
                    >
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create a password"
                        autocomplete="new-password"
                        required
                    >
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Enter your password again"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" class="submit-button">
                    Create Your Account
                </button>
            </form>

            <footer class="footer">
                Already a member?
                <a href="{{ url('/login') }}">Sign in</a>
            </footer>

        </div>
    </div>
@endsection
