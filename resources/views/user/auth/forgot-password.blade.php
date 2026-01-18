<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
    <link rel="shortcut icon" href="{{ asset('/assets/img/favicon.png') }}?v={{ filemtime(public_path('assets/img/favicon.png')) }}"/>
    <title>{{ __('auth.title-forgot-password') }}</title>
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
<body  class=" d-flex flex-column">
<script src="/assets/js/demo-theme.min.js?1684106062"></script>
<div class="page page-center">
    <div class="container container-tight py-4">
        <div class="text-center mb-4">
            <a href="." class="navbar-brand navbar-brand-autodark"><img src="/assets/img/logo-dark.png?v=111" width="195px" height="auto" alt=""></a>
        </div>
        <form class="card card-md" action="{{ route('user.forgot-password.post') }}" method="post" autocomplete="off" novalidate>
            {{ csrf_field() }}
            <div class="card-body">
                <h2 class="card-title text-center mb-4">{{ __('auth.h2-forgot-password') }}</h2>
                @include('shared.flash-message')
                <p class="text-muted mb-4">{{ __('auth.forgot-password-note') }}</p>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" placeholder="{{ __('auth.input-email') }}" autocomplete="off" name="email">
                </div>
                <div class="mb-4">
                    <div class="cf-turnstile" data-sitekey="{{ config('core.turnstile_site_key') }}"></div>
                </div>
                <div class="form-footer">
                    <button type="submit" class="btn btn-primary w-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" /><path d="M3 7l9 6l9 -6" /></svg>
                        {{ __('auth.button-seng-forgot-password') }}
                    </button>
                </div>
            </div>
        </form>
        @include('user.common.select-lang')

        <div class="text-center text-muted mt-3">
            {!! __('auth.button-back-login', ['route' => route('user.login')])  !!}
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
