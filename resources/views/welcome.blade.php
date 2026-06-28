<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Al Wasef — E-commerce, stock management, and hotel management in one platform.">
    <title>{{ config('app.name', 'Al Wasef') }} — E-commerce · Stock · Hotel</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --wasef-primary: #0d9488;
            --wasef-primary-dark: #0f766e;
            --wasef-accent: #f59e0b;
            --wasef-accent-light: #fcd34d;
            --wasef-dark: #0f172a;
            --wasef-muted: #64748b;
            --glass-bg: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.18);
        }
        body { font-family: var(--bs-body-font-family); background: #0f172a; color: #f1f5f9; min-height: 100vh; }
        .font-display { font-family: 'Outfit', sans-serif; }
        .gradient-mesh {
            background: radial-gradient(ellipse 80% 50% at 50% -20%, rgba(13, 148, 136, 0.35), transparent),
                        radial-gradient(ellipse 60% 40% at 100% 50%, rgba(245, 158, 11, 0.2), transparent),
                        radial-gradient(ellipse 50% 30% at 0% 80%, rgba(13, 148, 136, 0.2), transparent);
        }
        .navbar-glass {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .navbar-glass .navbar-nav .nav-link { color: rgba(226, 232, 240, 0.9) !important; }
        .navbar-glass .navbar-nav .nav-link:hover { color: #fff !important; }
        .btn-wasef-primary { background: var(--wasef-primary); border-color: var(--wasef-primary); color: #fff; }
        .btn-wasef-primary:hover { background: var(--wasef-primary-dark); border-color: var(--wasef-primary-dark); color: #fff; }
        .card-glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .card-glass:hover { background: rgba(255, 255, 255, 0.08); border-color: rgba(13, 148, 136, 0.3); }
        .card-glass.card-teal:hover { border-color: rgba(13, 148, 136, 0.4); }
        .card-glass.card-amber:hover { border-color: rgba(245, 158, 11, 0.4); }
        .card-glass.card-emerald:hover { border-color: rgba(16, 185, 129, 0.4); }
        .text-teal-400 { color: #2dd4bf; }
        .text-amber-400 { color: #fbbf24; }
        .text-emerald-400 { color: #34d399; }
        .bg-teal-500-20 { background: rgba(13, 148, 136, 0.2); }
        .bg-amber-500-20 { background: rgba(245, 158, 11, 0.2); }
        .bg-emerald-500-20 { background: rgba(16, 185, 129, 0.2); }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-glass fixed-top" id="nav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-white text-decoration-none" href="{{ url('/') }}">
                @if(file_exists(public_path('images/wasef-logo.png')))
                    <img src="{{ asset('images/wasef-logo.png') }}" alt="{{ config('app.name', 'Al Wasef') }}" class="d-inline-block" style="height: 2rem;">
                @else
                    <span class="font-display fw-bold fs-5">Al Wasef</span>
                @endif
            </a>
            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list" style="font-size: 1.5rem;"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="#platform">Platform</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#solutions">Solutions</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-light rounded-pill px-3">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-wasef-primary rounded-pill px-3">Log in</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero -->
        <section class="gradient-mesh position-relative min-vh-100 d-flex align-items-center pt-5 pb-5 overflow-hidden">
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25" style="z-index: 0;"></div>
            <div class="container position-relative" style="z-index: 1;">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6 text-center text-lg-start">
                        <p class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-4 card-glass small">
                            <span class="rounded-circle bg-success d-inline-block" style="width: 8px; height: 8px; animation: pulse 1.5s ease-in-out infinite;"></span>
                            E-commerce · Stock · Hotel — one platform
                        </p>
                        <h1 class="font-display fw-bold display-4 lh-tight text-white mb-4">
                            One platform for
                            <span class="text-teal-400">commerce</span>,
                            <span class="text-amber-400">inventory</span>,
                            and <span class="text-teal-400">hospitality</span>
                        </h1>
                        <p class="lead text-secondary mb-4">
                            Sell online, manage stock in real time, and run your hotel operations — all in one place. Built for businesses that do more.
                        </p>
                        <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                            @guest
                                <a href="{{ route('login') }}" class="btn btn-wasef-primary btn-lg rounded-3 px-4 d-inline-flex align-items-center gap-2">
                                    Log in <i class="bi bi-arrow-right"></i>
                                </a>
                            @endguest
                            <a href="#features" class="btn btn-outline-light btn-lg rounded-3 px-4">See features</a>
                        </div>
                    </div>
                    <div class="col-lg-6 d-flex justify-content-center">
                        <div class="card card-glass rounded-3 p-4 p-sm-5 w-100" style="max-width: 28rem;">
                            <div class="row g-3 text-center">
                                <div class="col-4">
                                    <div class="card-glass rounded-3 p-3">
                                        <div class="font-display fw-bold fs-5 text-teal-400">Shop</div>
                                        <small class="text-secondary">E-commerce</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="card-glass rounded-3 p-3">
                                        <div class="font-display fw-bold fs-5 text-amber-400">Stock</div>
                                        <small class="text-secondary">Inventory</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="card-glass rounded-3 p-3">
                                        <div class="font-display fw-bold fs-5 text-emerald-400">Hotel</div>
                                        <small class="text-secondary">Hospitality</small>
                                    </div>
                                </div>
                            </div>
                            <p class="text-secondary small text-center mt-4 mb-0">Unified dashboard · Real-time sync · One login</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Platform -->
        <section id="platform" class="py-5 scroll-mt-5">
            <div class="container text-center py-5">
                <h2 class="font-display fw-bold display-6 text-white">One platform, three pillars</h2>
                <p class="text-secondary mt-3 mx-auto" style="max-width: 36rem;">Al Wasef brings e-commerce, stock management, and hotel operations together so you can focus on growth.</p>
            </div>
        </section>

        <!-- Features -->
        <section id="features" class="py-5 scroll-mt-5">
            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card card-glass card-teal rounded-3 h-100 p-4">
                            <div class="bg-teal-500-20 rounded-3 d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px;">
                                <i class="bi bi-bag-check text-teal-400 fs-4"></i>
                            </div>
                            <h3 class="font-display fw-semibold h5 text-white">E-commerce</h3>
                            <p class="text-secondary small mb-0">Sell products online with catalog, cart, checkout, and payments. Manage orders and customers in one place.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-glass card-amber rounded-3 h-100 p-4">
                            <div class="bg-amber-500-20 rounded-3 d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px;">
                                <i class="bi bi-boxes text-amber-400 fs-4"></i>
                            </div>
                            <h3 class="font-display fw-semibold h5 text-white">Stock management</h3>
                            <p class="text-secondary small mb-0">Track inventory in real time, set reorder points, manage warehouses, and keep stock levels accurate across sales and hotels.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-glass card-emerald rounded-3 h-100 p-4">
                            <div class="bg-emerald-500-20 rounded-3 d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px;">
                                <i class="bi bi-building text-emerald-400 fs-4"></i>
                            </div>
                            <h3 class="font-display fw-semibold h5 text-white">Hotel management</h3>
                            <p class="text-secondary small mb-0">Reservations, room management, housekeeping, and billing — everything you need to run your property smoothly.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Solutions -->
        <section id="solutions" class="py-5 scroll-mt-5">
            <div class="container py-5">
                <div class="card card-glass rounded-4 p-4 p-md-5 p-lg-5">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6">
                            <h2 class="font-display fw-bold display-6 text-white">Built for hybrid businesses</h2>
                            <p class="text-secondary mt-3">Whether you run a shop with a warehouse, a hotel with a gift store, or a chain that needs both inventory and bookings — Al Wasef connects your operations in one dashboard.</p>
                            <ul class="list-unstyled mt-4">
                                <li class="d-flex align-items-center gap-3 text-light mb-3">
                                    <span class="rounded-circle bg-teal-500-20 d-flex align-items-center justify-content-center text-teal-400 fw-bold" style="width: 28px; height: 28px; font-size: 0.75rem;">1</span>
                                    Sync stock between store and hotel
                                </li>
                                <li class="d-flex align-items-center gap-3 text-light mb-3">
                                    <span class="rounded-circle bg-amber-500-20 d-flex align-items-center justify-content-center text-amber-400 fw-bold" style="width: 28px; height: 28px; font-size: 0.75rem;">2</span>
                                    One customer view across sales and stays
                                </li>
                                <li class="d-flex align-items-center gap-3 text-light mb-3">
                                    <span class="rounded-circle bg-emerald-500-20 d-flex align-items-center justify-content-center text-emerald-400 fw-bold" style="width: 28px; height: 28px; font-size: 0.75rem;">3</span>
                                    Reports that span commerce, inventory, and rooms
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-6">
                            <div class="card-glass rounded-3 p-4 ratio ratio-16x9 d-flex align-items-center justify-content-center">
                                <span class="text-secondary small">Dashboard preview</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section id="contact" class="py-5 scroll-mt-5">
            <div class="container py-5">
                <div class="card card-glass rounded-4 p-5 text-center mx-auto" style="max-width: 40rem;">
                    <h2 class="font-display fw-bold display-6 text-white">Ready to unify your business?</h2>
                    <p class="text-secondary mt-3">Join Al Wasef and run e-commerce, stock, and hotel in one place.</p>
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-wasef-primary btn-lg rounded-3 px-5 mt-4 d-inline-flex align-items-center gap-2">
                            Log in <i class="bi bi-arrow-right"></i>
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-wasef-primary btn-lg rounded-3 px-5 mt-4">Go to Dashboard</a>
                    @endguest
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-top border-secondary py-4">
        <div class="container">
            <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                <a href="{{ url('/') }}" class="text-white text-decoration-none d-flex align-items-center">
                    @if(file_exists(public_path('images/wasef-logo.png')))
                        <img src="{{ asset('images/wasef-logo.png') }}" alt="{{ config('app.name', 'Al Wasef') }}" class="me-2 opacity-75" style="height: 1.75rem;">
                    @else
                        <span class="font-display fw-bold">Al Wasef</span>
                    @endif
                </a>
                <p class="text-secondary small mb-0">E-commerce · Stock · Hotel — one platform.</p>
                <div class="d-flex gap-3 small">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-secondary text-decoration-none">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-secondary text-decoration-none">Log in</a>
                    @endauth
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS (vanilla) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
    </style>
</body>
</html>
