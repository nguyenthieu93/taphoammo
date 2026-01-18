<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <meta name="robots" content="noindex, nofollow" />
    <link rel="shortcut icon" href="{{ asset('/assets/img/favicon.png?v=2.0.0') }}">
    <title>@yield('title', 'Admin Dashboard')</title>
    <!-- CSS files -->
    <link href="/assets/css/tabler.min.css?1684106062" rel="stylesheet"/>
    <link href="/assets/css/tabler-flags.min.css?1684106062" rel="stylesheet"/>
    <link href="/assets/css/tabler-payments.min.css?1684106062" rel="stylesheet"/>
    <link href="/assets/css/tabler-vendors.min.css?1684106062" rel="stylesheet"/>
    <link href="/assets/css/demo.min.css?1684106062" rel="stylesheet"/>
    <link href="{{ asset('/assets/libs/butterup-main/butterup.css') }}" rel="stylesheet"/>
    <link href="{{ asset('/assets/css/main.css') }}" rel="stylesheet"/>
    <link rel="stylesheet" href="/assets/libs/autocomplete/autoComplete.css">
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
        .navbar .navbar-nav .nav-link .badge {
            transform: none !important;
        }
        /* Dark theme cho Select2 - Single Select */
        [data-bs-theme="dark"] .select2-container--default .select2-selection--single,
        .theme-dark .select2-container--default .select2-selection--single {
            background-color: #1d2630 !important;
            border-color: #2d3748 !important;
            color: #ffffff !important;
        }

        /* Dark theme cho Select2 - Multiple Select */
        [data-bs-theme="dark"] .select2-container--default .select2-selection--multiple,
        .theme-dark .select2-container--default .select2-selection--multiple {
            background-color: #1d2630 !important;
            border-color: #2d3748 !important;
        }

        /* Các tag đã chọn trong multiple select */
        [data-bs-theme="dark"] .select2-container--default .select2-selection--multiple .select2-selection__choice,
        .theme-dark .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #2d3748 !important;
            border-color: #4299e1 !important;
            color: #ffffff !important;
        }

        /* Nút xóa tag */
        [data-bs-theme="dark"] .select2-container--default .select2-selection--multiple .select2-selection__choice__remove,
        .theme-dark .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: #ffffff !important;
        }

        [data-bs-theme="dark"] .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover,
        .theme-dark .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            color: #ff6b6b !important;
        }

        /* Placeholder trong multiple select */
        [data-bs-theme="dark"] .select2-container--default .select2-selection--multiple .select2-selection__placeholder,
        .theme-dark .select2-container--default .select2-selection--multiple .select2-selection__placeholder {
            color: #94a3b8 !important;
        }

        /* Input search trong multiple select */
        [data-bs-theme="dark"] .select2-container--default .select2-search--inline .select2-search__field,
        .theme-dark .select2-container--default .select2-search--inline .select2-search__field {
            color: #ffffff !important;
        }

        [data-bs-theme="dark"] .select2-container--default .select2-selection--single .select2-selection__rendered,
        .theme-dark .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #ffffff !important;
        }

        [data-bs-theme="dark"] .select2-container--default .select2-selection--single .select2-selection__arrow b,
        .theme-dark .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #ffffff transparent transparent transparent !important;
        }

        /* Dropdown của Select2 */
        [data-bs-theme="dark"] .select2-container--default .select2-dropdown,
        .theme-dark .select2-container--default .select2-dropdown {
            background-color: #1d2630 !important;
            border-color: #2d3748 !important;
        }

        [data-bs-theme="dark"] .select2-container--default .select2-results__option,
        .theme-dark .select2-container--default .select2-results__option {
            background-color: #1d2630 !important;
            color: #ffffff !important;
        }

        [data-bs-theme="dark"] .select2-container--default .select2-results__option--highlighted,
        .theme-dark .select2-container--default .select2-results__option--highlighted {
            background-color: #2d3748 !important;
            color: #ffffff !important;
        }

        [data-bs-theme="dark"] .select2-container--default .select2-results__option[aria-selected="true"],
        .theme-dark .select2-container--default .select2-results__option[aria-selected="true"] {
            background-color: #4299e1 !important;
            color: #ffffff !important;
        }

        /* Search box trong Select2 */
        [data-bs-theme="dark"] .select2-container--default .select2-search--dropdown .select2-search__field,
        .theme-dark .select2-container--default .select2-search--dropdown .select2-search__field {
            background-color: #1d2630 !important;
            border-color: #2d3748 !important;
            color: #ffffff !important;
        }

        /* Focus state */
        [data-bs-theme="dark"] .select2-container--default.select2-container--focus .select2-selection--single,
        [data-bs-theme="dark"] .select2-container--default.select2-container--focus .select2-selection--multiple,
        .theme-dark .select2-container--default.select2-container--focus .select2-selection--single,
        .theme-dark .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: #4299e1 !important;
        }
        /* Đồng bộ chiều cao cho Select2 với Tabler form-control */
        .select2-container--default .select2-selection--single,
        .select2-container--default .select2-selection--multiple {
            min-height: 38px !important;
            height: auto !important;
        }

        .select2-container--default .select2-selection--single {
            height: 38px !important;
        }

        /* Căn giữa nội dung trong single select */
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px !important;
            padding-left: 12px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }

        /* Multiple select padding */
        .select2-container--default .select2-selection--multiple {
            padding: 4px 8px !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__rendered {
            padding: 0 !important;
        }

        /* Căn chỉnh cho tag trong multiple select */
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            margin-top: 2px !important;
            margin-bottom: 2px !important;
        }

    </style>

    @stack('styles')
</head>
