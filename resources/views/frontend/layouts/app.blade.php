<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ShopHub - Your Online Store')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --dark-navbar: #0d0d1a;
            --dark-footer: #080812;
            --dark-card-hover: #252540;
        }
        body {
            background: #12121e;
            color: #e0e0ec;
        }
        .navbar {
            background: var(--dark-navbar) !important;
        }
        .navbar .nav-link,
        .navbar .navbar-brand {
            color: rgba(255,255,255,0.85) !important;
        }
        .navbar .nav-link:hover {
            color: #fff !important;
        }
        .navbar .dropdown-menu {
            background: #1a1a2e;
            border-color: #2a2a45;
        }
        .navbar .dropdown-item {
            color: #ccc;
        }
        .navbar .dropdown-item:hover {
            background: #252540;
            color: #fff;
        }
        footer {
            background: var(--dark-footer) !important;
        }
        .card {
            background: #1a1a2e;
            border-color: #2a2a45;
        }
        .card-header {
            background: #222238 !important;
            border-color: #2a2a45 !important;
        }
        .card-footer {
            background: #1e1e32 !important;
            border-color: #2a2a45 !important;
        }
        .modal-content {
            background: #1a1a2e;
            border-color: #2a2a45;
        }
        .modal-header {
            border-color: #2a2a45;
        }
        .modal-footer {
            border-color: #2a2a45;
        }
        .form-control, .form-select {
            background: #12121e;
            border-color: #2a2a45;
            color: #e0e0ec;
        }
        .form-control:focus, .form-select:focus {
            background: #1a1a2e;
            border-color: #6366f1;
            color: #fff;
        }
        .form-control::placeholder {
            color: #6a6a80;
        }
        .form-check-input {
            background-color: #2a2a45;
            border-color: #3a3a55;
        }
        .input-group-text {
            background: #222238;
            border-color: #2a2a45;
            color: #a0a0b8;
        }
        .table {
            color: #e0e0ec;
        }
        .table thead th {
            border-color: #2a2a45;
        }
        .table tbody td {
            border-color: #2a2a45;
        }
        .table-hover tbody tr:hover {
            background: #252540;
            color: #fff;
        }
        .alert-info {
            background: #1a2a3e;
            border-color: #2a4a6e;
            color: #b0d0f0;
        }
        .alert-success {
            background: #1a2e1e;
            border-color: #2a4e3e;
            color: #a0e0b0;
        }
        .alert-danger {
            background: #2e1a1a;
            border-color: #4e2a2a;
            color: #f0a0a0;
        }
        .breadcrumb {
            background: transparent;
        }
        .breadcrumb-item a {
            color: #818cf8;
        }
        .breadcrumb-item.active {
            color: #a0a0b8;
        }
        .breadcrumb-item+.breadcrumb-item::before {
            color: #6a6a80;
        }
        .text-muted {
            color: #9898b0 !important;
        }
        .list-unstyled a {
            color: #ccc;
        }
        .list-unstyled a:hover {
            color: #818cf8;
        }
        .dropdown-menu {
            background: #1a1a2e;
            border-color: #2a2a45;
        }
        .dropdown-item {
            color: #ccc;
        }
        .dropdown-item:hover {
            background: #252540;
            color: #fff;
        }
        .dropdown-divider {
            border-color: #2a2a45;
        }
        .page-link {
            background: #1a1a2e;
            border-color: #2a2a45;
            color: #ccc;
        }
        .page-link:hover {
            background: #252540;
            border-color: #3a3a55;
            color: #fff;
        }
        .page-item.active .page-link {
            background: #6366f1;
            border-color: #6366f1;
        }
        .page-item.disabled .page-link {
            background: #12121e;
            border-color: #2a2a45;
            color: #6a6a80;
        }
        hr {
            border-color: #2a2a45;
        }
        .btn-close {
            filter: invert(1);
        }
        a.text-white:hover {
            color: #818cf8 !important;
        }
        .btn-outline-light {
            color: #ccc;
            border-color: #555;
        }
        .btn-outline-light:hover {
            background: #333;
            border-color: #555;
            color: #fff;
        }
        .btn-outline-secondary {
            color: #a0a0b8;
            border-color: #3a3a55;
        }
        .btn-outline-secondary:hover {
            background: #252540;
            border-color: #3a3a55;
            color: #fff;
        }
        .btn-outline-primary {
            color: #818cf8;
            border-color: #4f46e5;
        }
        .btn-outline-primary:hover {
            background: #4f46e5;
            border-color: #4f46e5;
            color: #fff;
        }
        .btn-outline-danger {
            color: #f87171;
            border-color: #b91c1c;
        }
        .btn-outline-danger:hover {
            background: #b91c1c;
            border-color: #b91c1c;
            color: #fff;
        }
        .badge.bg-danger {
            background: #b91c1c !important;
        }
        .badge.bg-warning {
            color: #000 !important;
        }
        @media print {
            body { background: #fff !important; color: #000 !important; }
            .navbar, footer, .btn, .btn-close, .modal, .no-print { display: none !important; }
            .card { background: #fff !important; border: 1px solid #ddd !important; box-shadow: none !important; }
            .card-header { background: #f5f5f5 !important; color: #000 !important; border-bottom: 1px solid #ddd !important; }
            .card-body { color: #000 !important; }
            .table { color: #000 !important; }
            .table thead th { background: #f5f5f5 !important; color: #000 !important; border-bottom: 2px solid #ddd !important; }
            .table tbody td { border-bottom: 1px solid #eee !important; color: #000 !important; }
            .table-hover tbody tr:hover { background: transparent !important; }
            .text-muted { color: #666 !important; }
            .text-success { color: #16a34a !important; }
            .text-danger { color: #dc2626 !important; }
            .text-warning { color: #d97706 !important; }
            .fw-bold { color: #000 !important; }
            .container { max-width: 100% !important; padding: 0 !important; }
            .print-only { display: block !important; }
            h1, h2, h3, h4, h5, h6, p, span, strong { color: #000 !important; }
            .badge { border: 1px solid #999 !important; background: #f5f5f5 !important; color: #000 !important; }
            hr { border-color: #ddd !important; }
            .print-receipt { max-width: 800px; margin: 0 auto; }
        }
        .print-only { display: none; }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-bag"></i> ShopHub
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Categories</a>
                        <ul class="dropdown-menu">
                            @php
                                $categories = \App\Models\Category::active()->root()->with('children')->get();
                            @endphp
                            @foreach($categories as $category)
                                <li><a class="dropdown-item" href="{{ route('products.index', ['category' => $category->slug]) }}">{{ $category->name }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index') }}">Products</a>
                    </li>
                </ul>
                <form class="d-flex" action="{{ route('products.index') }}" method="GET">
                    <input class="form-control me-2" type="search" name="search" placeholder="Search products...">
                    <button class="btn btn-outline-light" type="submit"><i class="bi bi-search"></i></button>
                </form>
                <ul class="navbar-nav ms-3">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('wishlist.index') }}">
                            <i class="bi bi-heart"></i> Wishlist
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                            <i class="bi bi-cart"></i> Cart
                            @php
                                $cartCount = 0;
                                if(auth()->check()) {
                                    $cart = \App\Models\Cart::where('user_id', auth()->id())->first();
                                } else {
                                    $cart = \App\Models\Cart::where('session_id', session()->getId())->first();
                                }
                                if($cart) {
                                    $cartCount = $cart->item_count;
                                }
                            @endphp
                            @if($cartCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $cartCount }}</span>
                            @endif
                        </a>
                    </li>
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}">My Orders</a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="loginModal.show(); return false;">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="registerModal.show(); return false;">Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>ShopHub</h5>
                    <p>Your one-stop shop for all your needs.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-white">Home</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-white">Products</a></li>
                        <li><a href="{{ route('cart.index') }}" class="text-white">Cart</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact</h5>
                    <p>Email: info@shophub.com</p>
                    <p>Phone: +1 234 567 890</p>
                </div>
            </div>
            <hr>
            <p class="text-center">&copy; {{ date('Y') }} ShopHub. All rights reserved.</p>
        </div>
    </footer>

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="loginForm" method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="loginEmail" name="email" required>
                            <span class="text-danger small" id="loginEmailError"></span>
                        </div>
                        <div class="mb-3">
                            <label for="loginPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="loginPassword" name="password" required>
                            <span class="text-danger small" id="loginPasswordError"></span>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="rememberMe" name="remember">
                            <label class="form-check-label" for="rememberMe">Remember me</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                    <hr>
                    <p class="text-center">Don't have an account? <a href="#" id="switchToRegister" class="text-decoration-none">Register here</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="registerModalLabel">Register</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="registerForm" method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="registerName" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="registerName" name="name" required>
                            <span class="text-danger small" id="registerNameError"></span>
                        </div>
                        <div class="mb-3">
                            <label for="registerEmail" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="registerEmail" name="email" required>
                            <span class="text-danger small" id="registerEmailError"></span>
                        </div>
                        <div class="mb-3">
                            <label for="registerPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="registerPassword" name="password" required>
                            <span class="text-danger small" id="registerPasswordError"></span>
                        </div>
                        <div class="mb-3">
                            <label for="registerPasswordConfirm" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="registerPasswordConfirm" name="password_confirmation" required>
                            <span class="text-danger small" id="registerPasswordConfirmError"></span>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Register</button>
                    </form>
                    <hr>
                    <p class="text-center">Already have an account? <a href="#" id="switchToLogin" class="text-decoration-none">Login here</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Cart Item Modal -->
    <div class="modal fade" id="pendingCartModal" tabindex="-1" aria-labelledby="pendingCartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                    <h5 class="mt-3">Login Successful!</h5>
                    <p>Adding item to cart...</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let pendingCartData = null;
        const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        const registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
        const pendingCartModal = new bootstrap.Modal(document.getElementById('pendingCartModal'));

        // Switch between login and register modals
        document.getElementById('switchToRegister').addEventListener('click', function(e) {
            e.preventDefault();
            loginModal.hide();
            registerModal.show();
        });

        document.getElementById('switchToLogin').addEventListener('click', function(e) {
            e.preventDefault();
            registerModal.hide();
            loginModal.show();
        });

        // Handle login form submission
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            // Clear previous errors
            document.querySelectorAll('[id$="Error"]').forEach(el => el.textContent = '');
            
            fetch('{{ route("login") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => {
                if (response.status === 422) {
                    return response.json().then(data => {
                        if (data.errors) {
                            Object.keys(data.errors).forEach(field => {
                                const errorEl = document.getElementById('login' + field.charAt(0).toUpperCase() + field.slice(1) + 'Error');
                                if (errorEl) {
                                    errorEl.textContent = data.errors[field][0];
                                }
                            });
                        }
                        throw new Error('Validation failed');
                    });
                }
                if (!response.ok) throw new Error('Login failed');
                return response.json();
            })
            .then(data => {
                loginModal.hide();
                if (pendingCartData) {
                    pendingCartModal.show();
                    setTimeout(() => {
                        addToPendingCart();
                    }, 1500);
                } else if (pendingBuyData) {
                    addToPendingBuy();
                } else {
                    location.reload();
                }
            })
            .catch(error => {
                // Errors are already displayed from validation
            });
        });

        // Handle register form submission
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            // Clear previous errors
            document.querySelectorAll('[id^="register"]').forEach(el => {
                if (el.id.endsWith('Error')) el.textContent = '';
            });
            
            fetch('{{ route("register") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => {
                if (response.status === 422) {
                    return response.json().then(data => {
                        if (data.errors) {
                            Object.keys(data.errors).forEach(field => {
                                const fieldName = field === 'password_confirmation' ? 'passwordConfirm' : field;
                                const errorEl = document.getElementById('register' + fieldName.charAt(0).toUpperCase() + fieldName.slice(1) + 'Error');
                                if (errorEl) {
                                    errorEl.textContent = data.errors[field][0];
                                }
                            });
                        }
                        throw new Error('Validation failed');
                    });
                }
                if (!response.ok) throw new Error('Registration failed');
                return response.json();
            })
            .then(data => {
                registerModal.hide();
                if (pendingCartData) {
                    pendingCartModal.show();
                    setTimeout(() => {
                        addToPendingCart();
                    }, 1500);
                } else if (pendingBuyData) {
                    addToPendingBuy();
                } else {
                    location.reload();
                }
            })
            .catch(error => {
                // Errors are already displayed from validation
            });
        });

        // Function to add to cart after login
        function addToPendingCart() {
            if (!pendingCartData) return;
            
            const formData = new FormData();
            formData.append('product_id', pendingCartData.product_id);
            formData.append('quantity', pendingCartData.quantity);
            
            fetch('{{ route("cart.add") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) throw new Error('Error adding to cart');
                return response.json();
            })
            .then(data => {
                pendingCartModal.hide();
                alert('Product added to cart!');
                location.reload();
            })
            .catch(error => {
                pendingCartModal.hide();
                alert('Error adding to cart.');
            });
        }

        // Show login modal for add to cart
        function showLoginForCart(productId, quantity = 1) {
            pendingCartData = {
                product_id: productId,
                quantity: quantity
            };
            pendingBuyData = null;
            loginModal.show();
        }

        // Show login modal for buy now
        function showLoginForBuy(productId, quantity = 1) {
            pendingBuyData = {
                product_id: productId,
                quantity: quantity
            };
            pendingCartData = null;
            loginModal.show();
        }

        // Show login modal for register (register first)
        function showRegisterModal() {
            registerModal.show();
        }

        // Function to buy now after login
        function addToPendingBuy() {
            if (!pendingBuyData) return;

            const formData = new FormData();
            formData.append('product_id', pendingBuyData.product_id);
            formData.append('quantity', pendingBuyData.quantity);
            formData.append('buy_now', '1');

            fetch('{{ route("cart.add") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) throw new Error('Error adding to cart');
                return response.json();
            })
            .then(data => {
                window.location.href = '{{ route("checkout.index") }}';
            })
            .catch(error => {
                alert('Error processing your request.');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
