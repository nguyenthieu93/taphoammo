@extends('user.layout')
@section('title', __('account.title-profile-page'))

@section('body')

    @if(auth()->user()->telegram)
        <div class="page-body">
            <div class="container-xl">
                <div class="alert alert-info alert-dismissible" role="alert">
                    <h3 class="mb-1">Liên kết Telegram</h3>
                    <p>Tài khoản của bạn đã dược liên kết tới Telegram: <b>{{ auth()->user()->telegram->telegram_name }}
                            ({{ auth()->user()->telegram->telegram_username }})</b></p>
                    <div class="btn-list btn-danger">
                        <a href="{{ route('user.account.unlink-telegram') }}" class="btn">Huỷ liên kết</a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="page-body">
        <div class="container-xl">
        @if(auth()->user()->secret_code)
        <div class="card card-md">
                <div class="card-header">
                    <h3 class="card-title">
                    {{ __('account.2fa.verify-two-factor-auth') }}</h3>
                </div>
                <div class="row g-0">
                    <div class="col d-flex flex-column">
                        <div class="card-body">
                            <div>
                                                                    <p>{{ __('account.2fa.status-on-two-factor-auth') }}</p>
                                    <a href="{{ route('user.two-factor-auth.disable')}}" class="btn btn-danger">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-auth-2fa me-2">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M7 16h-4l3.47 -4.66a2 2 0 1 0 -3.47 -1.54" /><path d="M10 16v-8h4" />
                                            <path d="M10 12l3 0" /><path d="M17 16v-6a2 2 0 0 1 4 0v6" /><path d="M17 13l4 0" />
                                        </svg>
                                        {{ __('account.2fa.button-disable') }}
                                    </a>
                                                            </div>
                        </div>
                    </div>
                </div>
        </div>
        @else
        <div class="card card-md">
                <div class="card-header">
                    <h3 class="card-title">{{ __('account.2fa.verify-two-factor-auth') }}</h3>
                </div>
                <div class="row g-0">
                    <div class="col d-flex flex-column">
                        <div class="card-body">
                            <div>
                                                                    <p>{{ __('account.2fa.status-off-two-factor-auth') }}</p>
                                    <a href="{{ route('user.two-factor-auth.enable')}}" class="btn btn-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-auth-2fa me-2">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M7 16h-4l3.47 -4.66a2 2 0 1 0 -3.47 -1.54" /><path d="M10 16v-8h4" />
                                            <path d="M10 12l3 0" /><path d="M17 16v-6a2 2 0 0 1 4 0v6" /><path d="M17 13l4 0" />
                                        </svg>
                                        {{ __('account.2fa.button-enable') }}
                                    </a>
                                                            </div>
                        </div>
                    </div>
                </div>
        </div>
        @endif
            <div class="card mt-3">
                <div class="row g-0">
                    <div class="col d-flex flex-column">
                    <div class="card-header">
                            <h3 class="card-title">{{ __('account.title-profile-page') }}</h3>
                        </div>
                        <div class="card-body">
                            @include('shared.flash-message')
                            <form method="post" action="{{ route('user.profile.post') }}">
                                {{ csrf_field() }}
                                <div class="row g-3 mb-3">
                                    <div class="col-md">
                                        <div class="form-label">{{ __('general.select-lang') }}</div>
                                        <div class="dropdown w-100 text-left">
                                            <a href="#" class="btn dropdown-toggle w-100 text-left"
                                               style="justify-content: left" data-bs-toggle="dropdown">
                                                @if(auth()->user()->options['lang'] == 'vi')
                                                    <span class="flag flag-country-vn me-1"></span>
                                                    Tiếng việt
                                                @else
                                                    <span class="flag flag-country-us me-1"></span>
                                                    English
                                                @endif
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-arrow ">
                                                <a class="dropdown-item" href="{{ route('user.change-lang', 'vi') }}">
                                                    <span class="flag flag-country-vn me-1"></span>
                                                    Tiếng việt
                                                </a>
                                                <a class="dropdown-item" href="{{ route('user.change-lang', 'en') }}">
                                                    <span class="flag flag-country-us me-1"></span>
                                                    English
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md">
                                        <div class="form-label required">{{ __('account.select-timezone') }}</div>
                                        <select class="form-select" name="timezone" id="select-timezone">
                                            @foreach(config('timezones') as $area => $timezones)
                                                <optgroup label="">
                                                    {{ $area }}
                                                    @foreach($timezones as $timezone)
                                                        <option value="{{ $timezone }}"
                                                                @if(auth()->user()->options['timezone'] == $timezone) selected @endif>{{ $timezone }}</option>
                                                    @endforeach
                                                </optgroup>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md">
                                        <div class="form-label required">{{ __('account.fullname') }}</div>
                                        <input type="text" class="form-control" value="{{ auth()->user()->name }}"
                                               name="name" placeholder="{{ __('account.input-fullname') }}">
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md">
                                        <div class="form-label required">{{ __('account.text-email') }}</div>
                                        <input type="email" class="form-control" value="{{ auth()->user()->email }}"
                                               name="email" placeholder="{{ __('account.input-email') }}">
                                    </div>
                                    <div>
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md">
                                        <div class="form-label required">{{ __('account.text-password') }}</div>
                                        <p class="card-subtitle"
                                           style="margin-bottom: 4px">{!!  __('account.note-password', ['route' => route('user.forgot-password')]) !!}</p>
                                        <input type="password" class="form-control"
                                               name="password" placeholder="{{ __('auth.input-password') }}">
                                    </div>
                                </div>
                                <div class="card-title">{{ __('account.text-change-password') }}</div>
                                <p class="card-subtitle">{{ __('account.note-change-password') }}</p>
                                <div class="row g-3">
                                    <div class="col-md">
                                        <input type="password" class="form-control" value="" name="new_password"
                                               placeholder="{{ __('auth.input-new-password') }}">
                                    </div>
                                    <div class="col-md">
                                        <input type="password" class="form-control" value=""
                                               name="new_password_confirmation"
                                               placeholder="{{ __('auth.input-confirm-new-password') }}">
                                    </div>
                                    <div>
                                    </div>
                                </div>

                                <div class="card-footer bg-transparent mt-auto">
                                    <div class="btn-list justify-content-end">
                                        <button type="submit" class="btn btn-primary">
                                            {{ __('general.button-update') }}
                                        </button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
@endpush
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $('#select-timezone').select2({});
    </script>
@endpush
