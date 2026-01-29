<?php

$pending_withdraw_count = \App\Models\SellerTransaction::getPendingWithdrawCount();
$pending_ticket = \App\Models\Ticket::getPendingTicket();

$menu = [
    [
        'name' => 'Dashboard',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-dashboard">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
        <path d="M12 13m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
        <path d="M13.45 11.55l2.05 -2.05"></path>
        <path d="M6.4 20a9 9 0 1 1 11.2 0z"></path>
        </svg>',
        'route' => 'admin.dashboard',
        'active' => 'admin.dashboard',
        'permissions' => ['Dashboard' => ['view']],
        'sub_menu' => []
    ],
    [
        'name' => 'Giao dịch',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-wallet" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
        <path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12"></path>
        <path d="M20 12v4h-4a2 2 0 0 1 0 -4h4"></path>
        </svg>',
        'route' => 'admin.wallet.index',
        'active' => 'admin.wallet.index',
        'permissions' => ['Dashboard' => ['view']],
        'sub_menu' => []
    ],
    [
        'name' => 'Thành viên',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-users" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" /></svg>',
        'route' => 'admin.members.index',
        'active' => 'admin.members.index',
        'permissions' => ['Dashboard' => ['view']],
        'sub_menu' => []
    ],
    [
        'name' => 'Đơn hàng',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-shopping-cart-search" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 19a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M11 17h-5v-14h-2" /><path d="M6 5l14 1l-.718 5.023m-6.282 1.977h-7" /><path d="M18 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" /><path d="M20.2 20.2l1.8 1.8" /></svg>',
        'route' => 'admin.orders.index',
        'active' => 'admin.orders.index',
        'permissions' => ['Dashboard' => ['view']],
        'sub_menu' => []
    ],
    [
        'name' => 'Quản lí shop',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-building-store"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0" /><path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4" /><path d="M5 21l0 -10.15" /><path d="M19 21l0 -10.15" /><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4" /></svg>',
        'route' => 'admin.shop.index',
        'active' => 'admin.shop.index',
        'permissions' => ['Dashboard' => ['view']],
        'sub_menu' => []
    ],
    [
        'name' => 'Giao dịch seller',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-cash-banknote-move-back"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M12 18h-7a2 2 0 0 1 -2 -2v-8a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v4.5" /><path d="M18 12h.01" /><path d="M6 12h.01" /><path d="M16 19h6" /><path d="M19 16l-3 3l3 3" /></svg>',
        'route' => 'admin.seller.transactions-withdraw',
        'active' => 'admin.seller.transactions-withdraw',
        'permissions' => ['Dashboard' => ['view']],
        'sub_menu' => [],
        'sub_title' => $pending_withdraw_count
    ],
    [
        'name' => 'Xử lý khiếu nại',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-ticket"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 5l0 2" /><path d="M15 11l0 2" /><path d="M15 17l0 2" /><path d="M5 5h14a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-3a2 2 0 0 0 0 -4v-3a2 2 0 0 1 2 -2" /></svg>',
        'route' => 'admin.tickets.index',
        'active' => 'admin.tickets.index',
        'permissions' => ['Dashboard' => ['view']],
        'sub_menu' => [],
        'sub_title' => $pending_ticket
    ],
    [
        'name' => 'Quản lý danh mục',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-category-plus"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 4h6v6h-6v-6" /><path d="M14 4h6v6h-6v-6" /><path d="M4 14h6v6h-6v-6" /><path d="M14 17h6m-3 -3v6" /></svg>',
        'route' => 'admin.category.index',
        'active' => 'admin.category.index',
        'permissions' => ['Dashboard' => ['view']],
        'sub_menu' => []
    ],
    [
        'name' => 'Quản lý banner',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-photo"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 8h.01" /><path d="M3 6a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v12a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3v-12" /><path d="M3 16l5 -5c.928 -.893 2.072 -.893 3 0l5 5" /><path d="M14 14l1 -1c.928 -.893 2.072 -.893 3 0l3 3" /></svg>',
        'route' => 'admin.banner.index',
        'active' => 'admin.banner.index',
        'permissions' => ['Dashboard' => ['view']],
        'sub_menu' => []
    ],
    [
        'name' => 'Gửi thông báo',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-bell-ringing" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 5a2 2 0 0 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" /><path d="M9 17v1a3 3 0 0 0 6 0v-1" /><path d="M21 6.727a11.05 11.05 0 0 0 -2.794 -3.727" /><path d="M3 6.727a11.05 11.05 0 0 1 2.792 -3.727" /></svg>',
        'route' => 'admin.alerts.index',
        'active' => 'admin.alerts.index',
        'permissions' => ['Dashboard' => ['view']],
        'sub_menu' => []
    ],
    [
        'name' => 'Đăng xuất',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-logout-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
   <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
   <path d="M10 8v-2a2 2 0 0 1 2 -2h7a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-2"></path>
   <path d="M15 12h-12l3 -3"></path>
   <path d="M6 15l-3 -3"></path>
</svg>',
        'route' => 'admin.logout',
        'active' => 'admin.logout',
        'sub_menu' => []
    ]
]
?>

<aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu"
                aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <h1 class="navbar-brand navbar-brand-autodark">
            <a href=".">
                <img src="{{ asset('/assets/img/logo.png?v=2.0.0') }}" width="110" height="32" alt="Tabler"
                     class="navbar-brand-image">
            </a>
        </h1>
        <div class="navbar-nav flex-row d-lg-none">

            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown"
                   aria-label="Open user menu">
                    <span class="avatar avatar-sm"
                          style="background-image: url({{ auth()->guard('admin')->user()->avatar }})"></span>
                    <div class="d-none d-xl-block ps-2">
                        <div>{{ auth()->guard('admin')->user()->name }} </div>
                        <div class="mt-1 small text-muted">VIP</div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a data-bs-toggle="offcanvas" href="#modalNotification" role="button"
                       aria-controls="modalNotification" class="dropdown-item">Thông báo</a>
                    <a href="{{ route('admin.profile') }}" class="dropdown-item">Cá nhân</a>
                    <a href="{{ route('admin.logout') }}" class="dropdown-item">Đăng xuất</a>
                </div>
            </div>
        </div>
        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">
                @foreach($menu as $item)
                    @php
                        $route = explode('|', $item['route']);
                        $href = '';
                        if (isset($route[1])) {
                            $params = explode(',', $route[1]);
                            $href = route($route[0], $params);
                        } else {
                            $href = route($route[0]);
                        }

                    @endphp
                    <li class="nav-item dropdown">
                        <a class="nav-link @if(count($item['sub_menu'])) dropdown-toggle @endif"
                           href="@if(count($item['sub_menu'])) #navbar-base @else {{ $href }} @endif"
                           @if(count($item['sub_menu']))data-bs-toggle="dropdown"
                           data-bs-auto-close="false" role="button" aria-expanded="false" @endif>
                  <span class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler-icons.io/i/package -->
                    {!!  $item['icon']  !!}
                  </span>
                            <span class="nav-link-title d-flex">
                    {!!  $item['name']  !!}
                  </span>
                            @if(isset($item['sub_title']) && $item['sub_title'] != '')
                                <span
                                    class="badge badge-sm bg-orange text-uppercase ms-auto">{{ $item['sub_title'] }}</span>
                            @endif
                        </a>
                        @if(count($item['sub_menu']) > 0)
                            <div class="dropdown-menu">
                                <div class="dropdown-menu-column">
                                    @foreach($item['sub_menu'] as $sub_item)
                                        @php
                                            $route = explode('|', $sub_item['route']);
                                            $href = '';
                                            if (isset($route[1])) {
                                                $params = explode(',', $route[1]);
                                                $href = route($route[0], $params);
                                            } else {
                                                $href = route($route[0]);
                                            }

                                        @endphp
                                        <a class="dropdown-item" href="{{ route($sub_item['route']) }}">
                                            {{ $sub_item['name'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</aside>
