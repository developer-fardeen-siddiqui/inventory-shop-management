<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login | Inventory Pro</title>

    @vite('resources/scss/admin/admin.scss')

</head>

<body class="auth-body">

    <div class="auth-wrapper">

        {{-- ========================================
             Left Column
        ======================================== --}}

        <div class="auth-left">

            {{-- Brand --}}
            <div class="auth-brand">

                <i class="bi bi-box-seam"></i>

                <span>Inventory Pro</span>

            </div>

            <div class="auth-left-content">

                {{-- Introduction --}}
                <div class="auth-intro">

                    <h1>
                        Manage your inventory smarter.
                    </h1>

                    <p>
                        Everything you need to manage your
                        stock, sales and business in one place.
                    </p>

                </div>

                {{-- Features --}}
                <div class="auth-features">

                    <ul>

                        <li>
                            <i class="bi bi-box-seam"></i>
                            <span>Inventory Management</span>
                        </li>

                        <li>
                            <i class="bi bi-cart3"></i>
                            <span>Sales & Purchases</span>
                        </li>

                        <li>
                            <i class="bi bi-bar-chart"></i>
                            <span>Real-time Reports</span>
                        </li>

                        <li>
                            <i class="bi bi-shield-check"></i>
                            <span>Secure & Reliable</span>
                        </li>

                    </ul>

                </div>

            </div>

            {{-- Footer --}}
            <div class="auth-footer">

                &copy; {{ date('Y') }} Inventory Pro.
                All rights reserved.

            </div>

        </div>

        {{-- ========================================
             Right Column
        ======================================== --}}

        <div class="auth-right">

            <div class="auth-content">

                {{-- Login Heading --}}
                <div class="auth-heading">

                    <h2>Welcome back!</h2>

                    <p>Sign in to your account to continue.</p>

                </div>

                {{-- Session Message --}}
                @if(session('status'))

                    <div class="auth-alert">

                        {{ session('status') }}

                    </div>

                @endif

                {{-- Login Form --}}
                <form method="POST"
                      action="#"
                      class="auth-form">

                    @csrf

                    {{-- Email Address --}}
                    <div class="auth-form-group">

                        <label for="email">
                            Email Address
                        </label>

                        <div class="auth-input-group
                            @error('email') is-invalid @enderror">

                            <i class="bi bi-envelope"></i>

                            <input type="email"
                                   name="email"
                                   id="email"
                                   value="{{ old('email') }}"
                                   placeholder="Enter your email"
                                   autocomplete="email"
                                   required
                                   autofocus>

                        </div>

                        @error('email')

                            <span class="auth-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                    {{-- Password --}}
                    <div class="auth-form-group">

                        <label for="password">
                            Password
                        </label>

                        <div class="auth-input-group
                            @error('password') is-invalid @enderror">

                            <i class="bi bi-lock"></i>

                            <input type="password"
                                   name="password"
                                   id="password"
                                   placeholder="Enter your password"
                                   autocomplete="current-password"
                                   required>

                            <button type="button"
                                    class="password-toggle"
                                    data-target="#password"
                                    aria-label="Show password"
                                    aria-pressed="false">

                                <i class="bi bi-eye"></i>

                            </button>

                        </div>

                        @error('password')

                            <span class="auth-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                    {{-- Remember Me & Forgot Password --}}
                    <div class="auth-options">

                        <label class="auth-remember">

                            <input type="checkbox"
                                   name="remember"
                                   value="1"
                                   {{ old('remember') ? 'checked' : '' }}>

                            <span>Remember me</span>

                        </label>

                        @if(Route::has('password.request'))

                            <a href="{{ route('password.request') }}"
                               class="auth-link">

                                Forgot password?

                            </a>

                        @endif

                    </div>

                    {{-- Login Button --}}
                    <button type="submit"
                            class="auth-submit-btn">

                        <span>Sign In</span>

                        <i class="bi bi-arrow-right"></i>

                    </button>

                </form>

                {{-- Register Link --}}
                @if(Route::has('register'))

                    <div class="auth-bottom">

                        Don't have an account?

                        <a href="{{ route('register') }}"
                           class="auth-link">

                            Create account

                        </a>

                    </div>

                @endif

            </div>

        </div>

    </div>

    @vite('resources/js/admin/admin.js')

</body>

</html>