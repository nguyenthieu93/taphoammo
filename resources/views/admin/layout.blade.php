<!doctype html>
<html lang="en">
@include('admin.includes.head')
<body class=" ">
<script src="/assets/js/demo-theme.min.js?1684106062"></script>
<div class="page">
    <input type="hidden" id="user_id" value="1">
    @include('admin.includes.left-sidebar')
    @include('admin.includes.header')

    <div class="page-wrapper">
        @yield('body')
        @include('admin.includes.footer')
    </div>
</div>

<!-- Libs JS -->
@include('shared.scripts')
</body>
</html>
