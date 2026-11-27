<nav class="app-nav">
    <div class="nav-left">
        <a href="{{ route('dashboard') }}" class="brand">
            Tasks for Today
        </a>

        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('tasks.index') }}">Tasks</a>
        <a href="{{ route('about') }}">About</a>
    </div>

    <div class="nav-right">
        <span class="user-name">
            {{ Auth::user()->name ?? Auth::user()->full_name ?? Auth::user()->username }}
        </span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-button">
                Log Out
            </button>
        </form>
    </div>
</nav>