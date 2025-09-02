<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>JD Logistics – Trucking Compliance & Dispatch Platform</title>
    <link rel="icon" href="">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.touchswipe/1.6.19/jquery.touchSwipe.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.0/lottie.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

    <!-- HEADER NAVBAR -->
    <nav class="navbar">
        <a class="navbar-brand" href="#">JD Logistics</a>
        <ul class="navbar-nav">
            <li class="nav-item" id="aboutNavItem"><a class="nav-link" href="#">About</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Careers</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Compliance</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Dashboard</a></li>
            <li class="nav-item">
                <a class="nav-link" href="#" id="loginTrigger"
                    data-state="{{ auth()->check() ? 'in' : 'out' }}"
                    data-username="{{ auth()->check() ? e(auth()->user()->name) : '' }}">
                    @if(auth()->check())
                    Hi, {{ strlen(auth()->user()->name) > 10 ? 'User' : auth()->user()->name }}
                    @else
                    Login
                    @endif
                </a>
            </li>
        </ul>
    </nav>

    <div id="loginOverlay" class="login-sidebar-overlay"></div>

    <!-- LOGIN SIDEBAR -->
    <div id="loginSidebar" class="login-sidebar">
        <div class="login-sidebar-content">
            <div class="login-header">
                <h2>Login</h2>
                <span class="close-btn" id="closeLogin">&times;</span>
            </div>

            {{-- Flash message --}}
            @if (session('login_error'))
            <div class="flash-error" style="color: red; margin-bottom: 10px; font-weight: bold;">
                {{ session('login_error') }}
            </div>
            @endif

            <form id="loginForm" method="POST" action="/login">
                @csrf
                <input type="email" name="email" id="loginEmail" placeholder="Email" required />
                <div class="password-wrapper">
                    <input type="password" name="password" id="loginPassword" placeholder="Password" required />
                    <span class="toggle-password" data-target="loginPassword">
                        <i class="bi bi-eye"></i>
                    </span>
                </div>
                <button type="submit" class="btn-cta" id="loginSubmitBtn">Login</button>
                <span class="loader" id="loginLoader" style="display:none;"></span>

                <p class="switch-to-register">
                    Don’t have an account?
                    <a href="#" id="showRegister" class="btn-underline">Register</a>
                </p>

                <p class="error-message" id="loginError"></p>
            </form>
        </div>
    </div>
    <div id="loginOverlay" class="login-sidebar-overlay"></div>

    <!-- HERO SECTION -->
    <div id="heroCarousel" class="custom-carousel">
        <div class="custom-slide active">
            <div class="hero-slide-image zoom-effect" style="background-image: url('./images/img2.jpg');"></div>
            <div class="custom-caption">
                <h1>Welcome to JD Logistics</h1>
                <p>Your all-in-one trucking compliance and dispatch management platform.</p>
            </div>
        </div>
        <div class="custom-slide">
            <div class="hero-slide-image zoom-effect" style="background-image: url('./images/img4.jpg');"></div>
            <div class="custom-caption">
                <h1>Effortless Compliance</h1>
                <p>Stay up to date with all regulations effortlessly.</p>
            </div>
        </div>
        <div class="custom-slide">
            <div class="hero-slide-image zoom-effect" style="background-image: url('./images/img3.jpg');"></div>
            <div class="custom-caption">
                <h1>Streamlined Dispatch</h1>
                <p>Manage loads and routes with ease.</p>
            </div>
        </div>
        <div class="custom-indicators">
            <span data-slide="0" class="active"></span>
            <span data-slide="1"></span>
            <span data-slide="2"></span>
        </div>
    </div>

    <section id="aboutSection" class="about-section">
        <div class="about-container">
            <h2>About JD Logistics</h2>
            <p>
                JD Logistics is a modern trucking compliance and dispatch platform dedicated to empowering
                owner-operators and logistics companies. We provide tools to manage regulatory compliance, optimize
                dispatch operations, and maintain essential documents—all in one place.
            </p>
            <div class="about-grid">
                <div class="about-card">
                    <h3>Our Mission</h3>
                    <p>To simplify trucking compliance and dispatch management through innovative, user-friendly
                        software.</p>
                </div>
                <div class="about-card">
                    <h3>Our Vision</h3>
                    <p>Empowering logistics professionals with technology that drives efficiency and success on the
                        road.</p>
                </div>
                <div class="about-card">
                    <h3>Why Choose Us</h3>
                    <p>We combine modern design, powerful features, and responsive support to help you stay compliant
                        and organized.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- REGISTER SIDEBAR -->
    <div id="registerSidebar" class="register-sidebar">
        <div class="register-sidebar-content">
            <div class="register-header">
                <h2>Register</h2>
                <span class="close-btn" id="closeRegister">&times;</span>
            </div>

            @if (session('register_error'))
            <div class="flash-error" style="color: red; margin-bottom: 10px; font-weight: bold;">
                {{ session('register_error') }}
            </div>
            @endif

            <form class="register-form" id="registerForm" method="POST" action="/register">
                @csrf
                <input type="text" name="name" id="registerName" placeholder="Username" required />
                <input type="email" name="email" id="registerEmail" placeholder="Email" required />
                <div class="password-wrapper">
                    <input type="password" name="password" id="registerPassword" placeholder="Password" required />
                    <span class="toggle-password" data-target="registerPassword">
                        <i class="bi bi-eye"></i>
                    </span>
                </div>
                <div class="password-wrapper">
                    <input type="password" name="password_confirmation" id="registerConfirmPassword" placeholder="Confirm Password" required />
                    <span class="toggle-password" data-target="registerConfirmPassword">
                        <i class="bi bi-eye"></i>
                    </span>
                </div>
                <button type="submit" class="btn-cta">Register</button>
                <p class="error-message" id="registerError" style="display:none;"></p>
            </form>
            <div class="register-footer">
                Already have an account? <a href="#" id="showLogin">Login</a>
            </div>
        </div>
    </div>
    <div id="registerOverlay" class="register-sidebar-overlay"></div>

    <!-- ACCOUNT SIDEBAR -->
    <div id="accountSidebar" class="login-sidebar">
        <div class="login-sidebar-content">
            <div class="login-header">
                <h2>Welcome</h2>
                <span class="close-btn" id="closeAccount">&times;</span>
            </div>

            <!-- Always-present logged-in template -->
            <div class="dashboard-container" id="accountPanel">
                <h3 style="margin-bottom:10px;">Hello, <span id="accountName"></span></h3>
                <p style="margin-bottom:20px;">Email: <span id="accountEmail"></span></p>
                <button class="btn-cta" id="logoutBtn">Logout</button>
            </div>
        </div>
    </div>
    <div id="accountOverlay" class="login-sidebar-overlay"></div>

    <section id="dashboard-section" style="display: none;">
        @include('dashboard')
    </section>

    <section id="admin-dashboard-section" style="display: none;">
        @include('admin-dashboard')
    </section>

    <section id="footer" class="footer">
        <footer>
            <div class="footer-container">
                <div class="footer-about">

                    <p>We deliver logistics solutions with precision, speed, and care—connecting businesses across the
                        globe.</p>
                </div>
                <div class="footer-links">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="/about">About</a></li>
                        <li><a href="/careers">Careers</a></li>
                        <li><a href="/compliance">Compliance</a></li>
                        <li><a href="/dashboard">Dashboard</a></li>
                    </ul>
                </div>
                <div class="footer-contact">
                    <h3>Contact Info</h3>
                    <p>📍 UK</p>
                    <p>📞 + xxx-xxx-xxxx</p>
                    <p>✉️ support@jdlogistics.com</p>
                </div>
                <div class="footer-social">
                    <h3>Follow Us</h3>
                    <a href="#"><img src="facebook-icon.png" alt="Facebook"></a>
                    <a href="#"><img src="linkedin-icon.png" alt="LinkedIn"></a>
                    <a href="#"><img src="twitter-icon.png" alt="Twitter"></a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2025 JD Logistics. All rights reserved.</p>
            </div>
        </footer>

    </section>

    @if (session('login_error'))
    <script>
        $(document).ready(function() {
            $('#loginSidebar').addClass('active');
        });
    </script>
    @endif

    <script src="script.js"></script>

</body>

</html>