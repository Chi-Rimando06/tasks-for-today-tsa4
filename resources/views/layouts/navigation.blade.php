<nav class="site-nav">
    <div class="site-nav-inner">

        <a class="site-title" href="{{ route('home') }}">
            Tasks for Today
        </a>

        <div class="site-links">
            @auth
            <a
                class="site-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                href="{{ route('dashboard') }}">
                Dashboard
            </a>
            @endauth

            <a
                class="site-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}"
                href="{{ route('tasks.index') }}">
                Tasks
            </a>

            <a
                class="site-link {{ request()->routeIs('about') ? 'active' : '' }}"
                href="{{ route('about') }}">
                About
            </a>

            @auth
            <form
                method="POST"
                action="{{ route('logout') }}"
                class="logout-form">
                @csrf

                <button class="site-link logout-button" type="submit">
                    Logout
                </button>
            </form>
            @else
            <a class="site-link" href="{{ route('login') }}">
                Log In
            </a>
            @endauth
        </div>

        @auth
        <span class="site-username">
            {{ Auth::user()->name }}
        </span>
        @endauth

    </div>
</nav>