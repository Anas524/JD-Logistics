<div class="admin-dashboard-container">
    @if(auth()->check())
        <h2>Admin Panel</h2>
        <p>Hello Admin: {{ auth()->user()->name }}</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn-cta" type="submit">Logout</button>
        </form>
    @else
        <h2>Session expired or not logged in</h2>
        <a href="#" id="loginTrigger">Login</a>
    @endif
</div>