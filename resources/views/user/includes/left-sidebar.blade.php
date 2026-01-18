@php
    $menu = \App\Helpers\MenuService::getMenuItems();
@endphp

<aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu"
                aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <h1 class="navbar-brand navbar-brand-autodark">
            <a href="/">
                <img src="{{ asset('/assets/img/logo.png') }}" width="110" height="32" alt="Tabler"
                     class="navbar-brand-image">
            </a>
        </h1>
        <div class="navbar-nav flex-row d-lg-none">
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown"
                   aria-label="Open user menu">
                    <span class="avatar avatar-sm"
                          style="background-image: url({{ \App\Models\User::currentUser()->avatar }})"></span>
                    <div class="d-none d-xl-block ps-2">
                        <div>{{ \App\Models\User::currentUser()->name }} </div>
                        <div class="mt-1 small text-muted">VIP</div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a data-bs-toggle="offcanvas" href="#modalNotification" role="button"
                       aria-controls="modalNotification" class="dropdown-item">{{ __('left_menu.notification') }}</a>
                    <a data-bs-toggle="offcanvas" href="#modalNotificationSystem" role="button"
                       aria-controls="modalNotification"
                       class="dropdown-item">{{ __('left_menu.notification_system') }}</a>
                    <a href="{{ route('user.profile') }}" class="dropdown-item">{{ __('left_menu.profile') }}</a>
                    <a href="{{ route('user.wallet.index') }}" class="dropdown-item">{{ __('left_menu.wallet') }}</a>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#modal-deposit"
                       class="dropdown-item">{{ __('left_menu.deposit') }}</a>
                    <a href="{{route('user.bank')}}" class="dropdown-item">{{ __('left_menu.banks') }}</a>
                    <a href="{{ route('user.logout') }}" class="dropdown-item">{{ __('left_menu.logout') }}</a>
                </div>
            </div>
        </div>
        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">
                @foreach($menu as $item)
                    @php
                        // Generate href for menu item
                        if($item['type_link'] == 'internal' && $item['route'] != '#') {
                            $href = route($item['route']);
                        } else {
                            $href = $item['route'];
                        }

                        // Check if current route is active
                        $isActive = request()->routeIs($item['active']);
                    @endphp
                    <li class="nav-item @if(count($item['sub_menu'])) dropdown @endif">
                        <a @if($item['type_link'] == 'external')target="_blank" @endif 
                           class="nav-link @if(count($item['sub_menu'])) dropdown-toggle @endif @if($isActive) active @endif"
                           href="@if(count($item['sub_menu'])) #navbar-base @else {{ $href }} @endif"
                           @if(count($item['sub_menu']))data-bs-toggle="dropdown"
                           data-bs-auto-close="false" role="button" aria-expanded="false" @endif>
                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                {!! $item['icon'] !!}
                            </span>
                            <span class="nav-link-title">
                                {!! $item['name'] !!}
                            </span>
                            @if(isset($item['sub_title']))
                                <span class="badge badge-sm bg-orange text-uppercase ms-auto">{{ $item['sub_title'] }}</span>
                            @endif
                        </a>

                        @if(count($item['sub_menu']) > 0)
                            <div class="dropdown-menu">
                                <div class="dropdown-menu-column">
                                    @foreach($item['sub_menu'] as $sub_item)
                                        @php
                                            // Generate href for submenu item
                                            if($sub_item['type_link'] == 'internal') {
                                                if(isset($sub_item['route_params'])) {
                                                    $href = route($sub_item['route'], $sub_item['route_params']);
                                                } else {
                                                    $href = route($sub_item['route']);
                                                }
                                            } else {
                                                $href = $sub_item['route'];
                                            }

                                            // Check if submenu is active
                                            $isSubActive = false;
                                            if(isset($sub_item['route_params']['alias'])) {
                                                $isSubActive = request()->route('alias') == $sub_item['route_params']['alias'];
                                            }
                                        @endphp
                                        <a class="dropdown-item @if($isSubActive) active @endif" 
                                           href="{{ $href }}" 
                                           @if($sub_item['type_link'] == 'external')target="_blank" @endif>
                                            {{ $sub_item['name'] }}
                                            @if(isset($sub_item['sub_title']))
                                                <span class="badge badge-sm bg-orange text-uppercase ms-auto">{{ $sub_item['sub_title'] }}</span>
                                            @endif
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