@if(!auth()->check())
<header class="navbar navbar-expand-md d-none d-lg-flex d-print-none">
    <div class="container-xl">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu" aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="navbar-nav flex-row order-md-last">
            <div class="nav-item mx-2">
                                    <a href="{{ route('user.login')}}" class="px-4 text-white nav-link badge bg-green ">
                        <svg style="margin-right: 4px" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-login-2">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M9 8v-2a2 2 0 0 1 2 -2h7a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-2"></path>
                            <path d="M3 12h13l-3 -3"></path>
                            <path d="M13 15l3 -3"></path>
                        </svg>
                        ĐĂNG NHẬP NGAY
                    </a>
                            </div>
            <div class="d-none d-md-flex">
                <div class="nav-item dropdown d-none d-md-flex me-1">
                <div class="dropdown">
                        <a href="#" class="btn dropdown-toggle" data-bs-toggle="dropdown">
                            @if(\App\Models\User::currentUser()->options['lang'] == 'vi')
                                <span class="flag flag-country-vn me-1"></span>
                                Việt Nam
                            @else
                                <span class="flag flag-country-us me-1"></span>
                                English
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-arrow ">
                            <a class="dropdown-item" href="{{ route('user.change-lang', 'vi') }}">
                                <span class="flag flag-country-vn me-1"></span>
                                Việt Nam
                            </a>
                            <a class="dropdown-item" href="{{ route('user.change-lang', 'en') }}">
                                <span class="flag flag-country-us me-1"></span>
                                English
                            </a>
                        </div>
                    </div>
                </div>
                            </div>
                    </div>
        <div class="collapse navbar-collapse" id="navbar-menu">
            <div>               
            </div>
        </div>
    </div>
</header>
@else
<header class="navbar navbar-expand-md d-none d-lg-flex d-print-none">
    <div class="container-xl">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu"
                aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="navbar-nav flex-row order-md-last">
            <div class="nav-item mx-2">
                <a href="#" class="px-4 text-white nav-link badge bg-green {{ \App\Helpers\CommonHelper::getClassMustLogin() }}" data-bs-toggle="modal"
                   data-bs-target="#modal-deposit" id="btn-deposit-header">
                    <svg style="margin-right: 4px" xmlns="http://www.w3.org/2000/svg"
                         class="icon icon-tabler icon-tabler-wallet" width="24" height="24" viewBox="0 0 24 24"
                         stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path
                            d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12"/>
                        <path d="M20 12v4h-4a2 2 0 0 1 0 -4h4"/>
                    </svg>
                    {{ __('header.deposit') }}
                </a>
            </div>
            <div class="d-none d-md-flex">
                <div class="nav-item dropdown d-none d-md-flex me-1">
                    <div class="dropdown">
                        <a href="#" class="btn dropdown-toggle" data-bs-toggle="dropdown">
                            @if(\App\Models\User::currentUser()->options['lang'] == 'vi')
                                <span class="flag flag-country-vn me-1"></span>
                                Việt Nam
                            @else
                                <span class="flag flag-country-us me-1"></span>
                                English
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-arrow ">
                            <a class="dropdown-item" href="{{ route('user.change-lang', 'vi') }}">
                                <span class="flag flag-country-vn me-1"></span>
                                Việt Nam
                            </a>
                            <a class="dropdown-item" href="{{ route('user.change-lang', 'en') }}">
                                <span class="flag flag-country-us me-1"></span>
                                English
                            </a>
                        </div>
                    </div>
                </div>
                <div class="nav-item dropdown d-none d-md-flex ml-3">
                    <a title="{{ __('header.notification_system') }}" class="nav-link px-0" data-bs-toggle="offcanvas" href="#modalNotificationSystem"
                       role="button" aria-controls="modalNotificationSystem">
                        <span class="svg-icon svg-icon-primary svg-icon-2x">
                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-mail">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" /><path d="M3 7l9 6l9 -6" />
                            </svg>
                        </span>
                        <span class="badge bg-green "></span>
                    </a>
                </div>
                <div class="nav-item dropdown d-none d-md-flex me-1">
                    <a title="{{ __('header.notification') }}" class="nav-link px-0" data-bs-toggle="offcanvas" href="#modalNotification"
                       role="button" aria-controls="modalNotification">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18"
                             color="currentColor" fill="none">
                            <path
                                d="M2.52992 14.394C2.31727 15.7471 3.268 16.6862 4.43205 17.1542C8.89481 18.9486 15.1052 18.9486 19.5679 17.1542C20.732 16.6862 21.6827 15.7471 21.4701 14.394C21.3394 13.5625 20.6932 12.8701 20.2144 12.194C19.5873 11.2975 19.525 10.3197 19.5249 9.27941C19.5249 5.2591 16.1559 2 12 2C7.84413 2 4.47513 5.2591 4.47513 9.27941C4.47503 10.3197 4.41272 11.2975 3.78561 12.194C3.30684 12.8701 2.66061 13.5625 2.52992 14.394Z"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"/>
                            <path d="M9 21C9.79613 21.6219 10.8475 22 12 22C13.1525 22 14.2039 21.6219 15 21"
                                  stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                        <span class="badge bg-red "></span>
                    </a>
                </div>

            </div>
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0 {{ \App\Helpers\CommonHelper::getClassMustLogin() }}" data-bs-toggle="dropdown"
                   aria-label="Open user menu">
                    <span class="avatar avatar-sm" style="background-image: url({{ \App\Models\User::currentUser()->avatar }})"></span>
                    <div class="d-none d-xl-block ps-2">
                        <div>{!!  \App\Models\User::currentUser()->name_with_label  !!}
                        </div>
                        <div class="mt-1 small text-muted">{{ \App\Models\User::currentUser()->wallet->balance_formatted }}</div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a data-bs-toggle="offcanvas" href="#modalNotification" role="button"
                       aria-controls="modalNotification" class="dropdown-item">
                       <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6"></path>
                            <path d="M9 17v1a3 3 0 0 0 6 0v-1"></path>
                        </svg>
                        {{ __('header.notification') }}
                    </a>
                    <a data-bs-toggle="offcanvas" href="#modalNotificationSystem" role="button"
                       aria-controls="modalNotification"
                       class="dropdown-item">
                       <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler me-2">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M12 19h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v5.5"></path>
                            <path d="M19 16v6"></path><path d="M22 19l-3 3l-3 -3"></path><path d="M3 7l9 6l9 -6"></path>
                        </svg>
                        {{ __('header.notification_system') }}
                    </a>
                    <a href="{{ route('user.profile') }}" class="dropdown-item {{ \App\Helpers\CommonHelper::getClassMustLogin() }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"></path>
                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
                        </svg>
                        {{ __('header.profile') }}
                    </a>
                    <a href="{{ route('user.wallet.index') }}" class="dropdown-item {{ \App\Helpers\CommonHelper::getClassMustLogin() }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12"></path>
                            <path d="M20 12v4h-4a2 2 0 0 1 0 -4h4"></path>
                        </svg>
                        {{ __('header.wallet') }}
                    </a>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#modal-deposit"
                       class="dropdown-item {{ \App\Helpers\CommonHelper::getClassMustLogin() }}">
                       <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler me-2">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M4 6c0 1.657 3.582 3 8 3s8 -1.343 8 -3s-3.582 -3 -8 -3s-8 1.343 -8 3"></path>
                            <path d="M4 6v6c0 1.657 3.582 3 8 3c.415 0 .822 -.012 1.22 -.035"></path><path d="M20 10v-4"></path>
                            <path d="M4 12v6c0 1.657 3.582 3 8 3c.352 0 .698 -.009 1.037 -.025"></path>
                            <path d="M21 15h-2.5a1.5 1.5 0 0 0 0 3h1a1.5 1.5 0 0 1 0 3h-2.5"></path><path d="M19 21v1m0 -8v1"></path>
                        </svg>
                        {{ __('header.deposit') }}
                    </a>
                    <a href="{{route('user.bank')}}" class="dropdown-item {{ \App\Helpers\CommonHelper::getClassMustLogin() }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M3 21l18 0"></path>
                            <path d="M3 10l18 0"></path>
                            <path d="M5 6l7 -3l7 3"></path>
                            <path d="M4 10l0 11"></path>
                            <path d="M20 10l0 11"></path>
                            <path d="M8 14l0 3"></path>
                            <path d="M12 14l0 3"></path>
                            <path d="M16 14l0 3"></path>
                        </svg>
                        {{ __('header.banks') }}
                    </a>
                    <a href="{{ route('user.logout') }}" class="dropdown-item {{ \App\Helpers\CommonHelper::getClassMustLogin() }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"></path>
                            <path d="M9 12h12l-3 -3"></path>
                            <path d="M18 15l3 -3"></path>
                        </svg>
                        {{ __('header.logout') }}
                    </a>
                </div>
            </div>
        </div>
        <div class="collapse navbar-collapse" id="navbar-menu">
            <div>
                {{--                <form action="./" method="get" autocomplete="off" novalidate="">--}}
                {{--                    <div class="input-icon">--}}
                {{--                  <span class="input-icon-addon">--}}
                {{--                    <!-- Download SVG icon from http://tabler-icons.io/i/search -->--}}
                {{--                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"></path><path d="M21 21l-6 -6"></path></svg>--}}
                {{--                  </span>--}}
                {{--                        <input type="text" value="" class="form-control" placeholder="Search…" aria-label="Search in website">--}}
                {{--                    </div>--}}
                {{--                </form>--}}
            </div>
        </div>
    </div>
</header>
<div class="offcanvas offcanvas-end" tabindex="-1" id="modalNotificationSystem"
     aria-labelledby="modalNotificationSystemLabel">
    <div class="offcanvas-header">
        <h1 class="offcanvas-title" id="modalNotificationSystemLabel">
            <b>{{ __('header.update-system') }}</b>
        </h1> <br>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body" style="padding: 0">

        <div class="list-group list-group-flush list-group-hoverable">
            @foreach($alerts as $alert)
                <div class="list-group-item border-bottom">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-body d-block" style="font-weight: bold">{!! $alert->title !!}</div>
                            <div class="d-block text-muted  mt-n1" style="font-size: 12px">
                                {{ $alert->created_at_formatted }}
                            </div>
                            <div class="d-block"
                                 style="background: #f8f5ff;padding: 8px 10px;border-radius: 5px;margin-top: 5px;">{!! $alert->content !!}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<div class="offcanvas offcanvas-end" tabindex="-1" id="modalNotification" aria-labelledby="modalNotificationLabel">
    <div class="offcanvas-header">
        <h1 class="offcanvas-title" id="modalNotificationLabel">
            <b>{{ __('header.my_notifications') }}</b> <br><a href="#" id="mark-all-read"
                                                              class="text-sm text-blue">{{ __('header.mark_read_all') }}</a>
        </h1> <br>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body" style="padding: 0">

        <div id="notification_list" class="list-group list-group-flush list-group-hoverable"></div>
        <div class="mt-3 mb-3">
            <a href="#" class="btn btn-outline-info btn-sm d-block w-100"
               id="show_more_notification">{{ __('header.load_more') }}</a>
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="modal-detail-notification" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-success"></div>
            <div class="modal-body text-center py-4">
                <!-- Download SVG icon from http://tabler-icons.io/i/circle-check -->
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-bell-ringing" width="24"
                     height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10 5a2 2 0 0 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6"/>
                    <path d="M9 17v1a3 3 0 0 0 6 0v-1"/>
                    <path d="M21 6.727a11.05 11.05 0 0 0 -2.794 -3.727"/>
                    <path d="M3 6.727a11.05 11.05 0 0 1 2.792 -3.727"/>
                </svg>
                <h3 class="title-notification"></h3>
                <div class="text-muted" id="content-notification"></div>
            </div>
        </div>
    </div>
</div>
@endif