<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Custom Styles -->
    <style>
        :root {
            --primary-color: #1b1b18;
            --secondary-color: #706f6c;
            --bg-color: #FDFDFC;
            --card-bg: #ffffff;
            --border-color: rgba(25, 20, 0, 0.21);
        }
        
        [data-bs-theme="dark"] {
            --primary-color: #EDEDEC;
            --secondary-color: #A1A09A;
            --bg-color: #0a0a0a;
            --card-bg: #161615;
            --border-color: #3E3E3A;
        }
        
        body {
            background-color: var(--bg-color);
            color: var(--primary-color);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            min-height: 100vh;
        }
        
        .navbar {
            background-color: var(--card-bg) !important;
            border-bottom: 1px solid var(--border-color);
        }
        
        .navbar-brand, .nav-link {
            color: var(--primary-color) !important;
        }
        
        .card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            background-color: #1b1b18;
            border-color: #1b1b18;
        }
        
        .btn-primary:hover {
            background-color: #000;
            border-color: #000;
        }
        
        .form-control, .form-select {
            background-color: var(--card-bg);
            border-color: var(--border-color);
            color: var(--primary-color);
        }
        
        .form-control:focus, .form-select:focus {
            background-color: var(--card-bg);
            border-color: #1b1b18;
            color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(27, 27, 24, 0.25);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand fw-semibold" href="{{ route('home') }}">
                {{ config('app.name', 'Laravel') }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="ms-auto d-flex align-items-center gap-3">
                    <div id="authLinks"> 
                        <a href="{{ route('login') }}" class="nav-link">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                            Register
                        </a>
                    </div>
                    <div id="userInfo" class="d-none">
                        <div class="d-flex align-items-center gap-3">
                            <span id="navUserName" class="text-muted small"></span>
                            <button id="navLogoutBtn" class="btn btn-outline-danger btn-sm">
                                Logout
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </nav>

    <main class="container-fluid py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Helper functions to toggle nav state
        function showLoggedOutNav() {
            const authLinks = document.getElementById('authLinks');
            const userInfo  = document.getElementById('userInfo');
            if (authLinks) authLinks.classList.remove('d-none');
            if (userInfo)  userInfo.classList.add('d-none');
        }

        function showLoggedInNav(userName) {
            const authLinks = document.getElementById('authLinks');
            const userInfo  = document.getElementById('userInfo');
            if (authLinks) authLinks.classList.add('d-none');
            if (userInfo)  userInfo.classList.remove('d-none');
            const navUserName = document.getElementById('navUserName');
            if (navUserName) navUserName.textContent = 'Welcome, ' + userName;
        }

        // Simple navigation state based on token presence only
        (function() {
            const token = localStorage.getItem('auth_token');
            const path  = window.location.pathname;
            const isLoginPage    = path === '/login' || path.endsWith('/login');
            const isRegisterPage = path === '/register' || path.endsWith('/register');
            const isDashboardPage = path === '/dashboard' || path.endsWith('/dashboard');

            if (isDashboardPage) {
                return;
            }

            if ((isLoginPage || isRegisterPage) && token) {
                window.location.href = '{{ route("dashboard") }}';
                return;
            }

            if (token) {
                const navUserName = document.getElementById('navUserName');
                if (navUserName && !navUserName.textContent) {
                    navUserName.textContent = 'Welcome, User';
                }
                showLoggedInNav('User');
            } else {
                showLoggedOutNav();
            }
        })();

        // Logout handler for nav
        document.getElementById('navLogoutBtn')?.addEventListener('click', async function() {
            const token = localStorage.getItem('auth_token');
            
            if (token) {
                try {
                    await fetch('{{ route("logout") }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': 'Bearer ' + token,
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                } catch (error) {
                    // Ignore errors
                }
            }
            
            localStorage.removeItem('auth_token');
            showLoggedOutNav();
            window.location.href = '{{ route("login") }}';
        });
    </script>
</body>
</html>

