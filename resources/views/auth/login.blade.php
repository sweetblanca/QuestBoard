@extends('layouts.app')

@section('title', 'Sign In | QuestBoard')

@section('content')
    <div class="auth-page login-page">
        <main class="auth-card login-card">
            <div class="brand">
                <div class="brand-symbol">⚔</div>
                <h1>QUESTBOARD</h1>
                <p>Welcome back, Adventurer.</p>
            </div>

            @if ($errors->any())
                <div class="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="auth-form">
                @csrf

                <div class="field">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                        autofocus
                    >
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <label class="remember">
                    <input type="checkbox" name="remember" value="1">
                    Remember me
                </label>

                <button type="submit" class="button button-primary">
                    Enter the Guild
                </button>
            </form>

            <div class="divider">OR</div>

            <a href="{{ route('google.redirect') }}" class="button button-google">
                Continue with Google
            </a>

            <div class="footer">
                New to the Guild?
                <a href="{{ route('register') }}">Create an account</a>
            </div>

            <a href="{{ url('/') }}" class="back-link">
                ← Return to QuestBoard
            </a>
        </main>
    </div>
    @endsection
