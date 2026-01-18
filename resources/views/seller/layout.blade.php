<!doctype html>
<html lang="en">

@include('shared.head')
<body class=" ">
<script src="/assets/js/demo-theme.min.js?1684106062"></script>
<div class="page">
    <input type="hidden" id="user_id" value="{{ \App\Models\User::currentUser()->id }}">
    @include('seller.includes.left-sidebar')
    @include('seller.includes.header')
    <div class="page-wrapper">
        @yield('body')
        @include('shared.footer')
    </div>
</div>
@include('shared.scripts')
</body>
</html>
