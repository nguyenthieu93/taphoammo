@extends('user.layout')
@section('title', __('wallet.title') )

@section('body')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        {{ __('wallet.title') }}
                    </h2>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                  <span class="d-none d-sm-inline">
                  </span>
                        <a href="#" class="btn btn-red  d-sm-inline-block {{ \App\Helpers\CommonHelper::getClassMustLogin() }}" data-bs-toggle="modal"
                           data-bs-target="#modal-deposit" data-intro='Bấm vào đây để nạp tiền vào tài khoản'>
                            <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-coins"
                                 width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                 fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M9 14c0 1.657 2.686 3 6 3s6 -1.343 6 -3s-2.686 -3 -6 -3s-6 1.343 -6 3z"/>
                                <path d="M9 14v4c0 1.656 2.686 3 6 3s6 -1.344 6 -3v-4"/>
                                <path
                                    d="M3 6c0 1.072 1.144 2.062 3 2.598s4.144 .536 6 0c1.856 -.536 3 -1.526 3 -2.598c0 -1.072 -1.144 -2.062 -3 -2.598s-4.144 -.536 -6 0c-1.856 .536 -3 1.526 -3 2.598z"/>
                                <path d="M3 6v10c0 .888 .772 1.45 2 2"/>
                                <path d="M3 11c0 .888 .772 1.45 2 2"/>
                            </svg>
                            {{ __('wallet.deposit') }}
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-xl mt-4">
        <div class="row g-2">
            <div class="col-md-12 col-xl-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                        <span class="bg-green text-white avatar"><!-- Download SVG icon from http://tabler-icons.io/i/currency-dollar -->
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                               viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                               stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z"
                                                                                    fill="none"></path><path
                                  d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"></path><path
                                  d="M12 3v3m0 12v3"></path></svg>
                        </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    {{ number_format($wallet->balance) }} VNĐ
                                </div>
                                <div class="text-muted">
                                    {{ __('wallet.balance') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 col-xl-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                        <span class="bg-primary text-white avatar"><!-- Download SVG icon from http://tabler-icons.io/i/currency-dollar -->
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-businessplan"
                               width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                               fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none"
                                                                                                d="M0 0h24v24H0z"
                                                                                                fill="none"/><path
                                  d="M16 6m-5 0a5 3 0 1 0 10 0a5 3 0 1 0 -10 0"/><path
                                  d="M11 6v4c0 1.657 2.239 3 5 3s5 -1.343 5 -3v-4"/><path
                                  d="M11 10v4c0 1.657 2.239 3 5 3s5 -1.343 5 -3v-4"/><path
                                  d="M11 14v4c0 1.657 2.239 3 5 3s5 -1.343 5 -3v-4"/><path
                                  d="M7 9h-2.5a1.5 1.5 0 0 0 0 3h1a1.5 1.5 0 0 1 0 3h-2.5"/><path
                                  d="M5 15v1m0 -8v1"/></svg>
                        </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    {{ number_format($total_deposit) }} VNĐ
                                </div>
                                <div class="text-muted">
                                    {{ __('wallet.total_deposit') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 col-xl-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                        <span class="bg-teal text-white avatar">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-building-store">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0" />
                                <path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4" />
                                <path d="M5 21l0 -10.15" /><path d="M19 21l0 -10.15" /><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4" />
                            </svg>
                        </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    {{ number_format($balance_shop) }} VNĐ
                                </div>
                                <div class="text-muted">
                                    {{ __('wallet.balance_shop') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="container-xl mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('user.wallet.index') }}" method="get">
                            <div class="row g-2">
                                <label class="form-label"></label>
                                <div class="col-sm-6 col-md-3">
                                    <select name="filter[transaction_type]" class="form-select"
                                            id="select-transaction-type">
                                        <option value="" @selected(request()->input('filter.transaction_type') == '')>
                                            {{ __('filter.select_transaction_type') }}
                                        </option>
                                        @foreach(\App\Enums\TransactionTypeEnum::items() as $item)
                                            <option
                                                value="{{ $item['key'] }}" @selected(request()->input('filter.transaction_type') == $item['key'])>
                                                {{ $item['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <select name="filter[status]" class="form-select">
                                        <option value="" @selected(request()->input('filter.status') == '')>{{ __('filter.select_status') }}
                                        </option>
                                        <option value="0" @selected(request()->input('filter.status') == '0')>{{ __('filter.pending') }}
                                        </option>
                                        <option value="1" @selected(request()->input('filter.status') == '1')>{{ __('filter.success') }}
                                        </option>
                                        <option value="2" @selected(request()->input('filter.status') == '2')>{{ __('filter.cancel') }}
                                        </option>
                                    </select>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <div class="input-icon mb-2">
                                        <input class="form-control " name="filter[created_at]"
                                               placeholder="{{ __('filter.select-date') }}" id="select-created-at"
                                               value="{{ request()->input('filter.created_at') }}">
                                        <span class="input-icon-addon"><!-- Download SVG icon from http://tabler-icons.io/i/calendar -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                     viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                     stroke-linecap="round" stroke-linejoin="round"><path stroke="none"
                                                                                          d="M0 0h24v24H0z"
                                                                                          fill="none"></path><path
                                        d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z"></path><path
                                        d="M16 3v4"></path><path d="M8 3v4"></path><path d="M4 11h16"></path><path
                                        d="M11 15h1"></path><path d="M12 15v3"></path></svg>
                              </span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <a href="{{ route('user.wallet.index') }}" class="btn btn-secondary mb-1 mb-md-0"
                                       style="width: 84px">{{ __('filter.reset') }}</a>
                                    <button class="btn btn-info" type="submit" style="width: 84px">{{ __('filter.filter') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead>
                                <tr>
                                    <th style="width: 80px">ID</th>
                                    <th style="width: 180px">{{ __('table.transaction_type') }}</th>
                                    <th style="width: 180px">{{ __('table.status') }}</th>
                                    <th style="width: 180px">{{ __('table.amount') }}</th>
                                    <th>{{ __('table.note') }}</th>
                                    <th style="width: 180px;">{{ __('table.created_at') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($transactions as $transaction)
                                    <tr>
                                        <td>{{ $transaction->id }}</td>
                                        <td>{{ $transaction->transaction_type_text }}</td>
                                        <td><span
                                                class="badge bg-{{ $transaction->status_color }}">{{ $transaction->status_text }}</span>
                                        </td>
                                        <td><span
                                                style="color: {{ $transaction->color_transaction_type }}">{{ $transaction->amount_text }}</span>
                                        </td>
                                        <td>{!!  $transaction->note  !!}</td>
                                        <td>{{ \App\Helpers\CommonHelper::convertTimeByTimezone($transaction->created_at, auth()->user()->timezone) }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer d-flex align-items-center">
                            {!! $transactions->appends(request()->input())->links() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="/assets/libs/litepicker/dist/litepicker.js?1684106062" defer></script>
    <script>
        @if($check_new_user)
        introJs().start();
        @endif
        $(document).ready(function () {
            $('#select-transaction-type').select2();

            new Litepicker({
                element: document.getElementById('select-created-at'),
                buttonText: {
                    previousMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-left -->
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg>`,
                    nextMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-right -->
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg>`,
                },
            });
        })
    </script>

@endpush

