$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    let currentSlide = 0;
    const slides = $(".custom-slide");
    const indicators = $(".custom-indicators span");
    const totalSlides = slides.length;

    function showSlide(index) {
        slides.removeClass("active").eq(index).addClass("active");
        indicators.removeClass("active").eq(index).addClass("active");
        currentSlide = index;
    }

    // Auto slide every 5s
    setInterval(function () {
        let next = (currentSlide + 1) % totalSlides;
        showSlide(next);
    }, 5000);

    // Indicator click
    indicators.on("click", function () {
        let index = $(this).data("slide");
        showSlide(index);
    });

    // Swipe support
    $("#heroCarousel").swipe({
        swipe: function (event, direction) {
            if (direction === 'left') {
                let next = (currentSlide + 1) % totalSlides;
                showSlide(next);
            }
            if (direction === 'right') {
                let prev = (currentSlide - 1 + totalSlides) % totalSlides;
                showSlide(prev);
            }
        },
        allowPageScroll: "vertical"
    });

    // Scroll handling
    $(window).on("scroll", function () {
        // If About section is showing, skip scrolled styles
        if ($(".navbar").hasClass("about-open")) {
            $(".navbar").removeClass("scrolled");
            return;
        }

        // Apply scrolled class based on scroll position
        if ($(this).scrollTop() > 50) {
            $(".navbar").addClass("scrolled");
        } else {
            $(".navbar").removeClass("scrolled");
        }
    });

    // About/Home link toggle
    $(".nav-link").on("click", function (e) {
        e.preventDefault();
        const linkText = $(this).text().trim();

        if (linkText === "About") {
            $("#heroCarousel, .dummy").hide();
            $("#aboutSection").fadeIn();
            $(".navbar").removeClass("scrolled").addClass("about-open");
            $("#aboutNavItem a").text("Home");
        }
        else if (linkText === "Home" || linkText === "Dashboard") {
            $("#aboutSection").hide();
            $("#heroCarousel, .dummy").show();
            $(".navbar").removeClass("about-open");

            // Reapply scrolled state if needed
            if ($(window).scrollTop() > 50) {
                $(".navbar").addClass("scrolled");
            }
            $("#aboutNavItem a").text("About");
        }
    });

    // Open Login Sidebar
    $(document).on("click", "#loginTrigger", function (e) {
        e.preventDefault();
        const state = $(this).attr("data-state");
        if (state === "in") {
            $("#accountSidebar").addClass("active");
        } else {
            $("#loginSidebar").addClass("active");
        }
    });

    // Close Login Sidebar
    $("#closeLogin, #loginOverlay").on("click", function () {
        $("#loginSidebar").removeClass("active");
    });

    $("#loginForm").on("submit", function (e) {
        e.preventDefault();

        const $btn = $("#loginSubmitBtn");

        // hide button, show loader
        $btn.hide();
        $("#loginLoader").show();

        $.ajax({
            type: "POST",
            url: "/login",
            data: $(this).serialize(),
            success: function (res) {
                // close login sidebar
                $("#loginSidebar").removeClass("active");
                $("#loginEmail, #loginPassword").val("");
                $("#loginError").hide().text("");

                // Update header
                const name = res?.user?.name || "";
                setAuthLinkLoggedIn(name);

                // hide other sections
                $("#dashboard-section, #admin-dashboard-section").hide();
                if (res.role === "admin") {
                    $("#admin-dashboard-section").fadeIn();
                } else {
                    renderAccountLoggedIn(res.user);
                    // open account sidebar for normal user
                    $("#accountSidebar").addClass("active");
                }
            },
            error: function (xhr) {
                let msg = "Invalid credentials. Please try again.";

                if (xhr.status === 419) {
                    // CSRF/session issue
                    msg = "Your session has expired. Please refresh the page and try again.";
                } else if (xhr.responseJSON?.message) {
                    msg = xhr.responseJSON.message;
                }

                // keep sidebar open, just show the message
                $("#loginError").text(msg).show();
            },
            complete: function () {
                // Show button, hide loader
                $("#loginLoader").hide();
                $btn.show();
            }
        });
    });

    // Close Account Sidebar
    $("#closeAccount, #accountOverlay").on("click", function (e) {
        e.preventDefault();
        $("#accountSidebar").removeClass("active");
    });

    // Open register sidebar
    $("#showRegister").on("click", function (e) {
        e.preventDefault();
        $("#loginSidebar").removeClass("active");
        $("#registerSidebar").addClass("active");
    });

    // Switch back to login
    $("#showLogin").on("click", function (e) {
        e.preventDefault();
        $("#registerSidebar").removeClass("active");
        $("#loginSidebar").addClass("active");
    });

    // Close register sidebar
    $("#closeRegister, #registerOverlay").on("click", function () {
        $("#registerSidebar").removeClass("active");
    });

    $(document).on("click", "#logoutBtn", function (e) {
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: "/logout",
            headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
            success: function () {
                // update UI in-place
                renderAccountLoggedOut?.();
                setAuthLinkLoggedOut?.();

                $("#accountSidebar").removeClass("active");
                $("#loginSidebar").addClass("active");
                $("#loginEmail, #loginPassword").val("");
                $("#loginError").hide().text("");
            },
            error: function () {
                // even if something goes wrong, fall back to showing login
                $("#accountSidebar").removeClass("active");
                $("#loginSidebar").addClass("active");
            }
        });
    });

    $('#showLogin').on('click', function (e) {
        e.preventDefault();
        $('#registerSidebar').removeClass('active');
        $('#loginSidebar').addClass('active');
    });

    $("#registerForm").on("submit", function (e) {
        e.preventDefault();

        const password = $("#registerPassword").val();
        const confirmPassword = $("#registerConfirmPassword").val();
        $("#registerError").hide().text("");

        if (password !== confirmPassword) {
            $("#registerError").text("Passwords do not match.").show();
            return;
        }

        $.ajax({
            url: '/register',
            method: 'POST',
            data: $(this).serialize(),
            success: function (res) {
                // Close register sidebar
                $('#registerSidebar').removeClass('active');
                $('#registerOverlay').hide();

                // Open login sidebar
                $('#loginSidebar').addClass('active');
                $('#loginOverlay').show();

                // Clear register fields
                $('#registerName, #registerEmail, #registerPassword, #registerConfirmPassword').val('');

                // Optional: show a success message in login sidebar
                $('#loginError').hide().text('');
                $('<p class="success-message" style="color:green; margin-bottom:10px;">Registration successful! Please login.</p>')
                    .insertBefore('#loginForm');
            },
            error: function (xhr) {
                let errorMsg = "Registration failed. Please try again.";
                if (xhr.responseJSON?.errors) {
                    const errors = xhr.responseJSON.errors;
                    errorMsg = Object.values(errors).flat()[0];
                } else if (xhr.responseJSON?.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                $("#registerError").text(errorMsg).show();
            }
        });
    });

    $(document).on("click", ".toggle-password", function () {
        const targetId = $(this).data("target");
        const $input = $("#" + targetId);
        const $icon = $(this).find("i");

        if ($input.attr("type") === "password") {
            $input.attr("type", "text");
            $icon.removeClass("bi-eye").addClass("bi-eye-slash");
        } else {
            $input.attr("type", "password");
            $icon.removeClass("bi-eye-slash").addClass("bi-eye");
        }
    });

    // On initial load, reflect real server state
    $(function () {
        if (window.APP_AUTH?.isLoggedIn) {
            renderAccountLoggedIn({ name: APP_AUTH.name, email: APP_AUTH.email });
        } else {
            renderAccountLoggedOut();
        }
    });
});

function formatAuthGreeting(name) {
    if (!name) return "Hi, User";
    return name.length > 10 ? "Hi, User" : "Hi, " + name;
}

function setAuthLinkLoggedIn(name) {
    $("#loginTrigger")
        .text(formatAuthGreeting(name))
        .attr("data-state", "in")
        .attr("data-username", name || "");
}

function setAuthLinkLoggedOut() {
    $("#loginTrigger")
        .text("Login")
        .attr("data-state", "out")
        .attr("data-username", "");
}

function renderAccountLoggedIn(user) {
    $("#accountName").text(user?.name || "User");
    $("#accountEmail").text(user?.email || "");
    $("#accountLoggedOut").hide();
    $("#accountLoggedIn").show();
}

function renderAccountLoggedOut() {
    $("#accountLoggedIn").hide();
    $("#accountLoggedOut").show();
}