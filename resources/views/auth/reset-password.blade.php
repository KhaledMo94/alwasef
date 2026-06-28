<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset password — {{ config('app.name', 'Al Wasef') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --wasef-primary: #0d9488;
            --wasef-primary-dark: #0f766e;
        }
        body {
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 1.0625rem;
            font-weight: 500;
            background: #020617;
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
            -webkit-font-smoothing: antialiased;
        }
        .login-bg {
            background: #020617;
            background-image: radial-gradient(ellipse 70% 40% at 50% -10%, rgba(13, 148, 136, 0.15), transparent 50%),
                              radial-gradient(ellipse 50% 30% at 100% 50%, rgba(245, 158, 11, 0.08), transparent 50%);
        }
        .card-glass {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .login-logo {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }
        .login-logo img:not(.d-none) { height: 4.5rem; width: auto; display: block; }
        .login-logo .brand-name {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 2rem;
            color: #fff;
            letter-spacing: -0.03em;
            line-height: 1.2;
            text-shadow: 0 1px 2px rgba(0,0,0,0.2);
        }
        .login-card { min-width: 100%; }
        @media (min-width: 576px) { .login-card { min-width: 420px; max-width: 440px; } }
        .btn-wasef-primary { background: var(--wasef-primary); border-color: var(--wasef-primary); color: #fff; }
        .btn-wasef-primary:hover { background: var(--wasef-primary-dark); border-color: var(--wasef-primary-dark); color: #fff; }
        .form-control, .form-control:focus {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.15);
            color: #f1f5f9;
            padding: 0.65rem 1rem;
        }
        .form-control::placeholder { color: rgba(148, 163, 184, 0.8); }
        .form-control:focus { box-shadow: 0 0 0 0.2rem rgba(13, 148, 136, 0.25); }
        .form-label { color: #fff; font-weight: 600; font-size: 1rem; }
        .invalid-feedback { color: #f87171; }
        .form-control.is-invalid { border-color: #f87171; }
    </style>
</head>
<body class="login-bg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-10 col-md-8 col-lg-5 col-xl-5">
                <div class="card card-glass rounded-4 shadow-lg border-0 p-4 p-sm-5 login-card mx-auto">
                    <div class="login-logo">
                        <a href="{{ url('/') }}" class="text-decoration-none d-flex flex-column align-items-center">
                            <img src="{{ asset('images/wasef-logo.png') }}"
                                 alt=""
                                 class="login-logo-img d-none"
                                 onload="this.classList.remove('d-none'); var f=document.getElementById('logo-fallback'); if(f) f.classList.add('d-none');"
                                 onerror="this.classList.add('d-none'); var f=document.getElementById('logo-fallback'); if(f) f.classList.remove('d-none');">
                            <div id="logo-fallback" class="rounded-3 d-flex align-items-center justify-content-center border border-white/30" style="width: 5rem; height: 5rem; background: rgba(13, 148, 136, 0.3);">
                                <span style="font-family: 'Outfit', sans-serif; font-weight: 800; font-size: 2rem; color: #fff;">A</span>
                            </div>
                            <span class="brand-name">{{ config('app.name', 'Al Wasef') }}</span>
                        </a>
                    </div>

                    <h1 class="text-center mb-1" style="font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 1.75rem; color: #fff;">Reset password</h1>
                    <p class="text-center mb-4" style="color: #94a3b8; font-size: 1rem; font-weight: 500;">Enter your new password below.</p>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small mb-3">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.store') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $request->route('token') }}">

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $request->email) }}"
                                   class="form-control form-control-lg rounded-2 @error('email') is-invalid @enderror"
                                   placeholder="you@example.com"
                                   required
                                   autofocus
                                   autocomplete="username">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">New password</label>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control form-control-lg rounded-2 @error('password') is-invalid @enderror"
                                   placeholder="••••••••"
                                   required
                                   autocomplete="new-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Confirm password</label>
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   class="form-control form-control-lg rounded-2"
                                   placeholder="••••••••"
                                   required
                                   autocomplete="new-password">
                        </div>

                        <button type="submit" class="btn btn-wasef-primary btn-lg w-100 rounded-2 fw-semibold py-3">
                            Reset password
                        </button>
                    </form>
                </div>

                <p class="text-center mt-4">
                    <a href="{{ route('login') }}" class="text-decoration-none" style="color: #94a3b8; font-size: 1rem; font-weight: 500;">
                        <i class="bi bi-arrow-left me-1"></i> Back to login
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
