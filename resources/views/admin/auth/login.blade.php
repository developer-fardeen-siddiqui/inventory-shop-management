<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{__('labels.login')}} | {{__('labels.inventory_pro')}}</title>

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

                <span>{{ __('labels.inventory_pro') }}</span>

            </div>

            <div class="auth-left-content">

                {{-- Introduction --}}
                <div class="auth-intro">

                    <h1>
                        {{__('labels.manage_your_inventory_smarter')}}
                       
                    </h1>

                    <p>
                        {{__('labels.everything_you_need_to_manage_your')}}
                        {{__('labels.stock_sales_and_buisness_in_one_place')}}
                    </p>

                </div>

                {{-- Features --}}
                <div class="auth-features">

                    <ul>

                        <li>
                            <i class="bi bi-box-seam"></i>
                            <span>{{__('labels.inventory_management')}}</span>
                        </li>

                        <li>
                            <i class="bi bi-cart3"></i>
                            <span>{{__('labels.sales_and_purchases')}}</span>
                        </li>

                        <li>
                            <i class="bi bi-bar-chart"></i>
                            <span>{{__('labels.real_time_reports')}}</span>
                        </li>

                        <li>
                            <i class="bi bi-shield-check"></i>
                            <span>{{__('labels.secure_and_reliable')}}</span>
                        </li>

                    </ul>

                </div>

            </div>

            {{-- Footer --}}
            <div class="auth-footer">

                &copy; {{ date('Y') }} {{ __('labels.inventory_pro') }}.
               {{ __('labels.all_rights_reserved') }}

            </div>

        </div>

        {{-- ========================================
             Right Column
        ======================================== --}}

        <div class="auth-right">

            <div class="auth-content">

                {{-- Login Heading --}}
                <div class="auth-heading">

                    <h2>{{ __('labels.welcome_back') }}</h2>

                    <p>{{ __('labels.sign_in_to_your_account') }}</p>

                </div>

                {{-- Session Message --}}
                @if(session('status'))

                    <div class="auth-alert">

                        {{ session('status') }}

                    </div>

                @endif

                {{-- Login Form --}}
                <form method="POST"
                      action="{{route('admin.post-login')}}"
                      class="auth-form">

                    @csrf

                    {{-- Email Address --}}
                    <div class="auth-form-group">

                        <label for="email">
                            {{ __('labels.email_address') }}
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
                            {{ __('labels.password') }}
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

                            <span>{{ __('labels.remember_me') }}</span>

                        </label>

                        @if(Route::has('password.request'))

                            <a href="{{ route('password.request') }}"
                               class="auth-link">

                                {{ __('labels.forgot_password') }}

                            </a>

                        @endif

                    </div>

                    {{-- Login Button --}}
                    <button type="submit"
                            class="auth-submit-btn">

                        <span>{{ __('buttons.sign_in') }}</span>

                        <i class="bi bi-arrow-right"></i>

                    </button>

                </form>

                {{-- Register Link --}}
                @if(Route::has('register'))

                    <div class="auth-bottom">

                        {{ __('labels.dont_have_account') }}

                        <a href="{{ route('register') }}"
                           class="auth-link">

                            {{ __('labels.create_account') }}

                        </a>

                    </div>

                @endif

            </div>

        </div>

    </div>

    @vite('resources/js/admin/admin.js')

</body>

</html>