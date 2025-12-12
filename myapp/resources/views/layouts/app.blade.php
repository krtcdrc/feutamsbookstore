<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FEU TAMS Bookstore - @yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap">
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    {{-- CUSTOM STYLES FOR THE SUCCESS POP-UP --}}
    <style>
        .success-alert {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            padding: 15px 30px;
            background-color: #38a169; /* Dark Green */
            color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.5s ease-in-out;
            font-weight: 600;
        }
        .success-alert.show {
            opacity: 1;
        }
    </style>
</head>
<body>

{{-- SUCCESS ALERT POP-UP --}}
@if(request()->query('login_success') == 1)
<div id="success-message" class="success-alert show">
    ✅ Log in successful! Welcome to FEU TAMS Bookstore.
</div>
@endif

<header>
    <div class="header-inner">
        <a href="{{ route('home') }}" class="logo-wrap">
            <img src="{{ asset('FEUimages/feu logo.png') }}" 
                alt="FEU Cavite Logo" 
                class="header-logo" 
                style="height: 32px; width: 32px; margin-right: 8px;">
            <span class="logo-text">FEU CAVITE</span>
        </a>

        <nav>
            <ul>
                {{-- Home Link --}}
                <li><a href="{{ route('home') }}" class="@yield('nav-home-active')">Home</a></li>
                
                {{-- Products Link --}}
                <li><a href="{{ route('products') }}" class="@yield('nav-products-active')">Products</a></li>

                {{-- Order Status --}}
                <li><a href="{{ route('order.status') }}" class="@yield('nav-order-active') @yield('nav-all-orders-active')">Order Status</a></li>

                {{-- Log In --}}
                <li><a href="{{ route('login') }}" class="btn-login @yield('nav-login-active')">Log In</a></li>

                {{-- Customize Shirt --}}
                <li><a href="{{ route('customize.shirt') }}" class="btn-login @yield('nav-customize-active')">Customize Shirt</a></li>
            </ul>
        </nav>

        {{-- RIGHT SIDE: Search + User menu --}}
        <div class="header-right">
            <div class="search-wrap">
                <input type="search" placeholder="Search">
                <span>🔍</span>
            </div>

            <div class="user-menu">
                <button type="button" class="user-menu-btn" id="userMenuBtn">
                    👤 ▾
                </button>

                <div class="user-dropdown" id="userDropdown">
                    <a href="{{ route('profile') }}">My Profile</a>
                    <a href="#">Settings</a>
                    <a href="#">Log Out</a>
                </div>
            </div>
        </div>
    </div>
</header>


<main class="@yield('main-class')">
    @yield('content')
</main>

{{-- JAVASCRIPT FOR DROPDOWN TOGGLE AND POP-UP HIDING --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dropdownButtons = document.querySelectorAll('.dropdown-toggle');
        const dropdownItems = document.querySelectorAll('.dropdown-menu a');

        // 1. Logic for clicking the main button (toggles menu visibility)
        dropdownButtons.forEach(button => {
            button.addEventListener('click', function(event) {
                event.preventDefault(); 
                const dropdown = this.closest('.dropdown');
                const menu = dropdown.querySelector('.dropdown-menu');

                // 1. Close any other open menus
                document.querySelectorAll('.dropdown-menu').forEach(m => {
                    if (m !== menu) {
                        m.style.display = 'none';
                    }
                });

                // 2. Toggle the visibility of the clicked menu
                if (menu.style.display === 'block') {
                    menu.style.display = 'none';
                } else {
                    menu.style.display = 'block';
                }
            });
        });

        // 2. Close the menu when a link inside it is clicked
        dropdownItems.forEach(item => {
            item.addEventListener('click', function() {
                const menu = this.closest('.dropdown-menu');
                if (menu) {
                    menu.style.display = 'none';
                }
            });
        });

        // 3. Close the menu if the user clicks anywhere else on the document
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu').forEach(m => {
                    m.style.display = 'none';
                });
            }
        });

        // Auto-hide the success alert
        const successMessage = document.getElementById('success-message');
        if (successMessage) {
            // Hide the message after 3 seconds
            setTimeout(() => {
                successMessage.classList.remove('show');
                // Remove it completely after the transition ends (0.5s)
                setTimeout(() => {
                    successMessage.remove();
                }, 500); 
            }, 3000);
        }
    });

                // USER MENU DROPDOWN
            const userBtn = document.getElementById('userMenuBtn');
            const userDropdown = document.getElementById('userDropdown');

            if (userBtn && userDropdown) {
                userBtn.addEventListener('click', function (e) {
                    e.stopPropagation(); // para hindi agad magsara
                    userDropdown.classList.toggle('show');
                });

                // click outside = close
                document.addEventListener('click', function (e) {
                    if (!e.target.closest('.user-menu')) {
                        userDropdown.classList.remove('show');
                    }
                });
            }

</script>






</body>
</html>