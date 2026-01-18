<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title>Đăng nhập tài khoản admin</title>
    <link rel="shortcut icon" href="{{ asset('/assets/img/favicon.png?v=2.0.4') }}">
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
    </style>
</head>
<body class=" d-flex flex-column">
<script src="/assets/js/demo-theme.min.js?1684106062"></script>
<div class="page page-center">
    <div class="container container-normal py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg">
                <div class="container-tight">
                    <div class="text-center mb-4">
                        <a href="." class="navbar-brand navbar-brand-autodark"><img src="/assets/img/logo-dark.png?v=2.0.4" height="36"
                                                                                    alt=""></a>
                    </div>
                    <div class="card card-md">
                        <div class="card-body">
                            <h2 class="h2 text-center mb-4">Đăng nhập tài khoản</h2>
                            @include('shared.flash-message')
                            <form action="{{ route('admin.login.post') }}" method="post" autocomplete="off" novalidate>
                                {{ csrf_field() }}
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" placeholder="your@email.com"
                                           autocomplete="off" name="email" value="{{ old('email') }}">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">
                                        Mật khẩu
                                    </label>
                                    <div class="input-group input-group-flat">
                                        <input type="password" class="form-control" placeholder="Mật khẩu"
                                               autocomplete="off" name="password">
                                        <span class="input-group-text">
                          <a href="#" class="link-secondary" title="Show password" data-bs-toggle="tooltip"><!-- Download SVG icon from http://tabler-icons.io/i/eye -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                 viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                 stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z"
                                                                                      fill="none"/><path
                                    d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path
                                    d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                          </a>
                        </span>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label class="form-check">
                                        <input type="checkbox" class="form-check-input" checked name="remember"/>
                                        <span class="form-check-label">Nhớ đăng nhập</span>
                                    </label>
                                </div>
                                <div class="form-footer">
                                    <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg d-none d-lg-block">
                <img src="/static/illustrations/undraw_secure_login_pdn4.svg" height="300" class="d-block mx-auto"
                     alt="">
            </div>
        </div>
    </div>
</div>
<script src="https://www.google.com/recaptcha/api.js"></script>

<script src="/assets/js/tabler.min.js?1684106062" defer></script>
<script src="/assets/js/demo.min.js?1684106062" defer></script>
</body>
</html>
