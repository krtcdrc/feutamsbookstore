<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Use @yield('title') so individual pages can set their own title -->
    <title>FEU CAVITE - @yield('title', 'Store')</title> 
    <!-- Link the CSS file using Laravel's asset() helper -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <div class="header-container">
            <!-- Left side: Logo and Site Name -->
            <div class="logo-area">
                <!-- Use asset() helper for image paths -->
                <img src="{{ asset('images/logo.png') }}" alt="FEU Cavite Logo" class="logo">
                <span class="site-name">FEU CAVITE</span>
            </div>

            <!-- Middle: Navigation Links - Use the route() helper -->
            <nav class="main-nav">
                <ul>
                    <!-- Use route('name') helper for links -->
                    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                    <li><a href="#">Products</a></li>
                    <li><a href="#">Order Status</a></li>
                    <!-- Links for your existing routes (optional): -->
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('notes') }}">Notes</a></li>
                </ul>
            </nav>

            <!-- Right side: Login and Search -->
            <div class="user-area">
                <button class="login-btn">Log In</button>
                <div class="search-box">
                    <input type="text" placeholder="Search">
                    <button class="search-icon" aria-label="Search">
                        <span style="font-size: 1.2em;">🔍</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main>
        <!-- CRITICAL: This is where the content from home.blade.php will be injected -->
        @yield('content')
    </main>

    <!-- Simple Footer Placeholder -->
    <footer>
        <p>&copy; {{ date("Y") }} FEU Cavite Merchandise Store. All rights reserved.</p>
    </footer>

</body>
</html>