<!-- COMPLIANCE SIDEBAR -->
<div id="complianceSidebar" class="login-sidebar hidden">
    <div class="login-sidebar-overlay" id="complianceOverlay"></div>

    <div class="login-sidebar-content">
        <div class="login-header">
            <h2>Compliance</h2>
            <span class="close-btn" id="closeCompliance">&times;</span>
        </div>

        <div id="complianceContent" style="text-align: center;">
            @if(auth()->check())
            <h3 style="margin-bottom: 10px;">Welcome, {{ auth()->user()->name }}</h3>
            <p style="margin-bottom: 20px;">This is the Compliance Dashboard.</p>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-cta" type="submit">Logout</button>
            </form>
            @else
            <h3 style="margin-bottom: 10px;">You are not logged in.</h3>
            <p>Please login to access compliance data.</p>
            @endif
        </div>
    </div>
</div>