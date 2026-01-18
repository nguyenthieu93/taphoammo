<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
    <link rel="shortcut icon" href="{{ asset('/assets/img/favicon.png') }}?v={{ filemtime(public_path('assets/img/favicon.png')) }}"/>
    <title>{{ __('auth.title-reset-password') }}</title>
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
    </style>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
</head>
<body class=" d-flex flex-column">
<script src="/assets/js/demo-theme.min.js?1684106062"></script>
<div class="page page-center">
    <div class="container container-tight py-4">
        <div class="text-center mb-4">
            <a href="." class="navbar-brand navbar-brand-autodark"><img src="/assets/img/logo-dark.png" width="195px" height="auto" alt=""></a>
        </div>
        <form class="card card-md" action="{{ route('user.reset-password.post', [$token]) }}" method="post" autocomplete="off" novalidate>
            {{ csrf_field() }}
            <div class="card-body">
                <h2 class="card-title text-center mb-4">{{ __('auth.h2-reset-password') }}</h2>
                @include('shared.flash-message')
                <div class="mb-3">
                    <label class="form-label required">{{ __('auth.text-new-password') }}</label>
                    <input type="password" name="password" class="form-control" placeholder="{{ __('auth.input-new-password') }}" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label required">{{ __('auth.text-confirm-new-password') }}</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="{{ __('auth.input-confirm-new-password') }}" autocomplete="off">
                </div>
                <div class="mb-4">
                    <div class="cf-turnstile" data-sitekey="{{ config('custom.turnstile.site_key') }}"></div>
                </div>
                <div class="form-footer">
                    <button type="submit" class="btn btn-primary w-100">
                        {{ __('auth.button-reset-password') }}
                    </button>
                </div>
            </div>
        </form>
        @include('user.common.select-lang')
        <div class="text-center text-muted mt-3">
            {!!  __('auth.button-back-login', ['route' => route('user.login')])  !!}
        </div>
    </div>
</div>

<script>
    @if(auth()->check())
    window.fwcrm.on("user:created", function () {
        window.fcWidget.setCustomerId("{{ auth()->user()->id }}");
        window.fcWidget.user.setFirstName("{{ auth()->user()->name }}");
        window.fcWidget.user.setEmail("{{ auth()->user()->email }}");
    });
    @endif
</script>

<script src="/assets/js/tabler.min.js?1684106062" defer></script>
<script src="/assets/js/demo.min.js?1684106062" defer></script>
</body>
</html>
