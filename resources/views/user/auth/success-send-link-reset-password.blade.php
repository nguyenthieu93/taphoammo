<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
    <link rel="shortcut icon" href="{{ asset('/assets/img/favicon.png') }}?v={{ filemtime(public_path('assets/img/favicon.png')) }}"/>
    <title>{{ __('auth.title-send-link-reset-password-page') }}</title>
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
</head>
<body class=" d-flex flex-column">
<script src="/assets/js/demo-theme.min.js?1684106062"></script>
<div class="page page-center">
    <div class="container container-tight py-4">
        <div class="card card-md" >
            {{ csrf_field() }}
            <div class="card-body">
                <div class="text-center mb-4">
                    <a href="." class="navbar-brand navbar-brand-autodark"><img src="/assets/img/logo-dark.png" width="195px" height="auto" alt=""></a>
                </div>
                <h2 class="card-title text-center mb-4">{{ __('auth.h2-send-link-reset-password') }}</h2>
                <p class="fs-h3 text-secondary text-center">
                    {!!  __('auth.note-send-link-reset-password')  !!}
                </p>
            </div>
        </div>
        @include('user.common.select-lang')
        <div class="text-center text-muted mt-3">
            {!!  __('auth.button-back-login', ['route' => route('user.login')])  !!}
        </div>
    </div>
</div>

<script src="/assets/js/tabler.min.js?1684106062" defer></script>
<script src="/assets/js/demo.min.js?1684106062" defer></script>
</body>
</html>
