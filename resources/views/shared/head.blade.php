<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <meta name="cryptomus" content="35b00630"/>
    <title>@yield('title',__('meta.title'))</title>
    <meta property="og:url" content=""/>
    <meta property="og:type" content="website"/>
    <meta property="og:title" content="@yield('title', __('meta.title'))"/>
    <meta property="og:description" content="{{ __('meta.description') }}"/>
    <meta property="og:image" content="{{ asset('/assets/img/website-screenshot.jpg') }}"/>
    <link rel="shortcut icon" href="{{ asset('/assets/img/favicon.png') }}?v={{ filemtime(public_path('assets/img/favicon.png')) }}"/>
    <!-- CSS files -->
    <link href="/assets/css/tabler.min.css?1684106062" rel="stylesheet"/>
    <link href="/assets/css/tabler-flags.min.css?1684106062" rel="stylesheet"/>
    <link href="/assets/css/tabler-payments.min.css?1684106062" rel="stylesheet"/>
    <link href="/assets/css/tabler-vendors.min.css?1684106062" rel="stylesheet"/>
    <link href="/assets/css/demo.min.css?1684106062" rel="stylesheet"/>
    <link href="{{ asset('/assets/libs/butterup-main/butterup.css') }}" rel="stylesheet"/>
    <link href="{{ asset('/assets/css/main.css') }}?v={{ filemtime(public_path('assets/css/main.css')) }}" rel="stylesheet"/>
    @vite('resources/css/app.css')
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
    />
    <style>
        @import url('https://rsms.me/inter/inter.css');
        :root {
            --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }

        body {
            font-feature-settings: "cv03", "cv04", "cv11";
        }

        .list-alerts {
            display: flex;
            align-items: center;
        }

        .list-alerts span {
            margin-right: 10px;
        }

        .list-alerts p {
            margin-bottom: 0 !important;
            display: inline-block;
        }
        .button-action {
            --animate-repeat: 4;
            --animate-delay: 0.9s;
            animation: headShake;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/intro.js@7.2.0/intro.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intro.js@7.2.0/minified/introjs.min.css">
    @stack('styles')

    <style>
        .select2-container .select2-selection--single {
            box-sizing: border-box;
            cursor: pointer;
            display: block;
            height: 36px;
            user-select: none;
            -webkit-user-select: none;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #444;
            line-height: 36px;
        }


        .navbar .navbar-nav .nav-link .badge {
            transform: none !important;
        }
    </style>
</head>
