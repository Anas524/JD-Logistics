<div class="dashboard-container">
    @if(auth()->check())
        <h2>Welcome, {{ optional(auth()->user())->name ?? 'Guest' }}</h2>
        <p>Email: {{ auth()->user()->email }}</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn-cta" type="submit">Logout</button>
        </form>
    @else
        <h2>Session expired or not logged in</h2>
        <a href="#" id="loginTrigger">Login</a>
    @endif
</div>