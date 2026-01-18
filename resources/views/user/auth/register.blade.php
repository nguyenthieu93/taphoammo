<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
    <meta property="og:url" content=""/>
    <meta property="og:type" content="website"/>
    <meta property="og:title" content="{{ __('auth.title-register-page') }}"/>
    <meta property="og:description" content="{{ __('auth.title-login-page') }}"/>
    <meta property="og:image" content="{{ asset('/assets/img/website-screenshot.jpg') }}"/>
    <link rel="shortcut icon" href="{{ asset('/assets/img/favicon.png') }}?v={{ filemtime(public_path('assets/img/favicon.png')) }}"/>
    <title>{{ __('auth.title-register-page') }}</title>
    <!-- CSS files -->
    <link href="/assets/css/tabler.min.css?1684106062" rel="stylesheet"/>
    <link href="/assets/css/tabler-flags.min.css?1684106062" rel="stylesheet"/>
    <link href="/assets/css/tabler-payments.min.css?1684106062" rel="stylesheet"/>
    <link href="/assets/css/tabler-vendors.min.css?1684106062" rel="stylesheet"/>
    <link href="/assets/css/demo.min.css?1684106062" rel="stylesheet"/>
    <style>
        @import url('https://rsms.me/inter/inter.css');

        :root {
            --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }

        body {
            font-feature-settings: "cv03", "cv04", "cv11";
        }

        .cf-turnstile > iframe {
            width: 100% !important;
        }

        .password-strength {
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .strength-weak {
            background-color: #d63939;
            width: 33%;
        }

        .strength-medium {
            background-color: #f76707;
            width: 66%;
        }

        .strength-strong {
            background-color: #2fb344;
            width: 100%;
        }
    </style>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
</head>
<body class="d-flex flex-column">
<script src="/assets/js/demo-theme.min.js?1684106062"></script>
<div class="page page-center">
    <div class="container container-tight py-4">
        <div class="text-center mb-4">
            <a href="." class="navbar-brand navbar-brand-autodark">
                <img src="/assets/img/logo-dark.png?v=111" width="195px" height="auto" alt="">
            </a>
        </div>
        <form class="card card-md" action="{{ route('user.register.post') }}" method="post" autocomplete="off" novalidate>
            {{ csrf_field() }}
            <div class="card-body">
                <h2 class="card-title text-center mb-4"><b>{{ __('auth.h2-register') }}</b></h2>
                @include('shared.flash-message')

                {{-- Name Input --}}
                <div class="mb-3">
                    <label class="form-label">{{ __('auth.name') }}</label>
                    <div class="input-group input-group-flat">
                        <span class="input-group-text">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/>
                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                            </svg>
                        </span>
                        <input type="text" class="form-control" placeholder="{{ __('auth.input-name') }}" name="name" value="{{ old('name') }}">
                    </div>
                </div>

                {{-- Email Input --}}
                <div class="mb-3">
                    <label class="form-label">{{ __('auth.text-email') }}</label>
                    <div class="input-group input-group-flat">
                        <span class="input-group-text">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z"/>
                                <path d="M3 7l9 6l9 -6"/>
                            </svg>
                        </span>
                        <input type="email" class="form-control" placeholder="{{ __('auth.input-email') }}" name="email" value="{{ old('email') }}" id="email">
                    </div>
                </div>

                {{-- Password Input --}}
                <div class="mb-3">
                    <label class="form-label">{{ __('auth.text-password') }}</label>
                    <div class="input-group input-group-flat">
                        <span class="input-group-text">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z"/>
                                <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0"/>
                                <path d="M8 11v-4a4 4 0 1 1 8 0v4"/>
                            </svg>
                        </span>
                        <input type="password" class="form-control" placeholder="{{ __('auth.input-password') }}" autocomplete="off" name="password" id="password">
                        <span class="input-group-text show-password" style="cursor: pointer;" data-target="password">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-eye" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-eye-off d-none" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M10.585 10.587a2 2 0 0 0 2.829 2.828"/>
                                <path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87"/>
                                <path d="M3 3l18 18"/>
                            </svg>
                        </span>
                    </div>
                    {{-- Password Strength Indicator --}}
                    <div class="mt-2">
                        <div class="password-strength" id="password-strength-bar"></div>
                        <small class="text-muted" id="password-strength-text"></small>
                    </div>
                </div>

                {{-- Confirm Password Input --}}
                <div class="mb-3">
                    <label class="form-label">{{ __('auth.text-confirm-password') }}</label>
                    <div class="input-group input-group-flat">
                        <span class="input-group-text">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z"/>
                                <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0"/>
                                <path d="M8 11v-4a4 4 0 1 1 8 0v4"/>
                            </svg>
                        </span>
                        <input type="password" class="form-control" placeholder="{{ __('auth.input-confirm-password') }}" autocomplete="off" name="password_confirmation" id="password_confirmation">
                        <span class="input-group-text show-password" style="cursor: pointer;" data-target="password_confirmation">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-eye" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-eye-off d-none" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M10.585 10.587a2 2 0 0 0 2.829 2.828"/>
                                <path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87"/>
                                <path d="M3 3l18 18"/>
                            </svg>
                        </span>
                    </div>
                </div>

                {{-- Turnstile --}}
                <div class="mb-3">
                    <div class="cf-turnstile" data-sitekey="{{ config('core.turnstile_site_key') }}"></div>
                </div>

                {{-- Agree Terms --}}
                <div class="mb-3">
                    <label class="form-check">
                        <input type="checkbox" class="form-check-input" name="agree_terms" checked/>
                        <span class="form-check-label">{!! __('auth.agree-terms') !!}</span>
                    </label>
                </div>

                {{-- Submit Button --}}
                <div class="form-footer">
                    <button type="submit" class="btn btn-primary w-100">{{ __('auth.button-register') }}</button>
                </div>

                <div class="hr-text">{{ __('auth.or') }}</div>

                {{-- Google Register --}}
                <div class="row g-2">
                    <div class="col-12">
                        <a href="{{ $link_register_google }}" class="btn w-100 bg-google text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-brand-google">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M20.945 11a9 9 0 1 1 -3.284 -5.997l-2.655 2.392a5.5 5.5 0 1 0 2.119 6.605h-4.125v-3h7.945z"/>
                            </svg>
                            {{ __('auth.register-google') }}
                        </a>
                    </div>
                </div>
            </div>
        </form>

        @include('user.common.select-lang')

        <div class="text-center text-muted mt-3">
            {!! __('auth.link-login', ['route' => route('user.login')]) !!}
        </div>
    </div>
</div>

<script src="/assets/js/tabler.min.js?1684106062" defer></script>
<script src="/assets/js/demo.min.js?1684106062" defer></script>
<script>
    // Toggle show/hide password with eye icon
    document.querySelectorAll('.show-password').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const eyeIcon = this.querySelector('.icon-eye');
            const eyeOffIcon = this.querySelector('.icon-eye-off');

            if (input.type === 'password') {
                input.type = 'text';
                eyeIcon.classList.add('d-none');
                eyeOffIcon.classList.remove('d-none');
            } else {
                input.type = 'password';
                eyeIcon.classList.remove('d-none');
                eyeOffIcon.classList.add('d-none');
            }
        });
    });

    // Email validation
    const emailInput = document.getElementById('email');
    
    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    emailInput.addEventListener('input', function() {
        const email = this.value;
        
        if (email.length === 0) {
            // Xóa tất cả class bg
            this.classList.remove('bg-danger-lt', 'bg-success-lt');
            return;
        }

        if (validateEmail(email)) {
            // Email hợp lệ - nền xanh nhạt
            this.classList.remove('bg-danger-lt');
            this.classList.add('bg-success-lt');
        } else {
            this.classList.remove('bg-success-lt');
            this.classList.add('bg-danger-lt');
        }
    });

    // Password strength checker
    const passwordInput = document.getElementById('password');
    const passwordStrengthBar = document.getElementById('password-strength-bar');
    const passwordStrengthText = document.getElementById('password-strength-text');

    function checkPasswordStrength(password) {
        let strength = 0;
        
        if (password.length >= 8) strength++;
        if (password.length >= 12) strength++;
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
        if (/\d/.test(password)) strength++;
        if (/[^a-zA-Z0-9]/.test(password)) strength++;

        return strength;
    }

    passwordInput.addEventListener('input', function() {
        const password = this.value;
        
        if (password.length === 0) {
            passwordStrengthBar.className = 'password-strength';
            passwordStrengthText.textContent = '';
            return;
        }

        const strength = checkPasswordStrength(password);

        passwordStrengthBar.className = 'password-strength';
        
        if (strength <= 2) {
            passwordStrengthBar.classList.add('strength-weak');
            passwordStrengthText.textContent = 'Mật khẩu yếu';
            passwordStrengthText.style.color = '#d63939';
        } else if (strength <= 4) {
            passwordStrengthBar.classList.add('strength-medium');
            passwordStrengthText.textContent = 'Mật khẩu trung bình';
            passwordStrengthText.style.color = '#f76707';
        } else {
            passwordStrengthBar.classList.add('strength-strong');
            passwordStrengthText.textContent = 'Mật khẩu mạnh';
            passwordStrengthText.style.color = '#2fb344';
        }

        // Check password match
        checkPasswordMatch();
    });

    // Password match checker
    const passwordConfirmInput = document.getElementById('password_confirmation');

    function checkPasswordMatch() {
        const password = passwordInput.value;
        const confirmPassword = passwordConfirmInput.value;

        if (confirmPassword.length === 0) {
            // Xóa tất cả class bg
            passwordConfirmInput.classList.remove('bg-danger-lt', 'bg-success-lt');
            return;
        }

        if (password === confirmPassword) {
            // Mật khẩu khớp - nền xanh nhạt
            passwordConfirmInput.classList.remove('bg-danger-lt');
            passwordConfirmInput.classList.add('bg-success-lt');
        } else {
            // Mật khẩu không khớp - nền đỏ nhạt
            passwordConfirmInput.classList.remove('bg-success-lt');
            passwordConfirmInput.classList.add('bg-danger-lt');
        }
    }

    passwordConfirmInput.addEventListener('input', checkPasswordMatch);
</script>
</body>
</html>