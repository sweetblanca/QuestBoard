
<header>
    <div class="container">
        <nav>
            <a href="{{ url('/') }}" class="brand">
                QUESTBOARD
                <span>Adventurers Guild</span>
            </a>

            <div class="nav-links">
                @if (request()->routeIs('home') || request()->is('/'))
                    <a href="#how-it-works">How It Works</a>
                @endif

                @guest
                    <button type="button" class="button button-outline" id="open-login">
                        Sign In
                    </button>
                @else
                    <span>Welcome, {{ Auth::user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="button button-outline">
                            Sign Out
                        </button>
                    </form>
                @endguest
            </div>
        </nav>
    </div>
</header>
