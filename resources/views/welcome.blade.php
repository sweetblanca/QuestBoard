@extends('layouts.app')

@section('title', 'QuestBoard | Adventurers Guild')

@section('content')
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QuestBoard — Adventurers Guild</title>

</head>

<body>

    <main>
        <section class="hero">
            <div class="container">
                <p class="eyebrow">Your Skills. Your Quests. Your Rewards.</p>

                <h1>
                    Every Adventurer<br>
                    Has a <span>Quest to Complete.</span>
                </h1>

                <p class="hero-description">
                    QuestBoard brings people who need things done together
                    with people who have the skills to do them.
                    Find your next opportunity or bring your next project to life.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('register') }}" class="button">
                        Join the Guild
                    </a>

                    <a href="#how-it-works" class="button button-outline">
                        Discover How It Works
                    </a>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Choose Your Adventure</p>
                    <h2>What brings you to the Guild?</h2>
                    <p>One account. Multiple ways to participate.</p>
                </div>

                <div class="cards">
                    <article class="card">
                        <div class="card-symbol">⚔</div>
                        <h3>I Have a Quest</h3>
                        <p>
                            Have a project, task, or idea that needs a helping
                            hand? Post a quest and connect with skilled
                            adventurers ready to take it on.
                        </p>
                        <a href="{{ route('register') }}">
                            Post Your First Quest →
                        </a>
                    </article>

                    <article class="card">
                        <div class="card-symbol">✦</div>
                        <h3>I'm Ready for a Quest</h3>
                        <p>
                            Put your skills to work. Discover opportunities,
                            take on projects, and earn rewards by delivering
                            work that matters.
                        </p>
                        <a href="{{ route('register') }}">
                            Find Your Next Opportunity →
                        </a>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" id="how-it-works">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">The Guild Handbook</p>
                    <h2>How QuestBoard Works</h2>
                    <p>Getting started is simple.</p>
                </div>

                <div class="steps">
                    <article class="step">
                        <span class="step-number">01 — JOIN</span>
                        <h3>Create Your Account</h3>
                        <p>
                            Register with your email or Google account
                            and become part of the Guild.
                        </p>
                    </article>

                    <article class="step">
                        <span class="step-number">02 — CONNECT</span>
                        <h3>Find Your Match</h3>
                        <p>
                            Publish a quest or explore opportunities
                            that match your skills.
                        </p>
                    </article>

                    <article class="step">
                        <span class="step-number">03 — COMPLETE</span>
                        <h3>Make It Happen</h3>
                        <p>
                            Work together, complete the quest,
                            and get rewarded for the effort.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section class="container">
            <div class="closing">
                <p class="eyebrow">Your Adventure Starts Here</p>
                <h2>Ready to Join the Guild?</h2>
                <p>
                    Your next project or opportunity could be one quest away.
                </p>
                <a href="{{ route('register') }}" class="button">
                    Create Your Account
                </a>
            </div>
        </section>
    </main>


    
@guest
    <div
        class="modal-overlay {{ $errors->has('email') ? 'active' : '' }}"
        id="login-modal"
        aria-hidden="{{ $errors->has('email') ? 'false' : 'true' }}"
    >
        <div class="login-modal" role="dialog" aria-modal="true" aria-labelledby="login-title">
            <button type="button" class="modal-close" id="close-login" aria-label="Close">
                &times;
            </button>

            <div class="modal-brand">
                <div class="brand-symbol">⚔</div>
                <h2 id="login-title">Welcome Back</h2>
                <p>Continue your adventure.</p>
            </div>

            @if ($errors->has('email'))
            <div class="modal-error">
                {{ $errors->first('email') }}
            </div>
            @endif
            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="modal-field">
                    <label for="modal-email">Email Address</label>
                    <input
                        type="email"
                        id="modal-email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                    >
                </div>

                <div class="modal-field">
                    <label for="modal-password">Password</label>
                    <input
                        type="password"
                        id="modal-password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <label class="modal-remember">
                    <input type="checkbox" name="remember" value="1">
                    Remember me
                </label>

                <button type="submit" class="button modal-submit">
                    Enter the Guild
                </button>
            </form>

            <div class="modal-divider">OR</div>

            <a href="{{ route('google.redirect') }}" class="button modal-google">
                Continue with Google
            </a>

            <p class="modal-footer">
                New to the Guild?
                <a href="{{ route('register') }}">Create an account</a>
            </p>
        </div>
    </div>
@endguest


@endsection
