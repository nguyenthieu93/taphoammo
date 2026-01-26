@extends('seller.layout')
@section('title', 'Quản lý ví' )

@section('body')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        Quản lý ví
                    </h2>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <a href="#" class="btn btn-success d-sm-inline-block" data-bs-toggle="modal"
                           data-bs-target="#modal-withdraw">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-cash"
                                 width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                 fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <rect x="7" y="9" width="14" height="10" rx="2"/>
                                <circle cx="14" cy="14" r="2"/>
                                <path d="M17 9v-2a2 2 0 0 0 -2 -2h-10a2 2 0 0 0 -2 2v6a2 2 0 0 0 2 2h2"/>
                            </svg>
                            Rút tiền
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
                                <span class="bg-green text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                         viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                         stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"></path>
                                        <path d="M12 3v3m0 12v3"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    {{ number_format($balance_seller) }} VNĐ
                                </div>
                                <div class="text-muted">
                                    Số dư khả dụng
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
                                <span class="bg-primary text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-chart-line"
                                         width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                         fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <line x1="4" y1="19" x2="20" y2="19"/>
                                        <polyline points="4 15 8 9 12 11 16 6 20 10"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    {{ number_format($revenue_seller) }} VNĐ
                                </div>
                                <div class="text-muted">
                                    Tổng doanh thu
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
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-wallet"
                                         width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                         fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12"/>
                                        <path d="M20 12v4h-4a2 2 0 0 1 0 -4h4"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    {{ number_format($total_withdraw) }} VNĐ
                                </div>
                                <div class="text-muted">
                                    Tổng đã rút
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
                        <form action="{{ route('user.seller.wallet') }}" method="get">
                            <div class="row g-2">
                                <label class="form-label"></label>
                                <div class="col-sm-6 col-md-3">
                                    <select name="filter[transaction_type]" class="form-select"
                                            id="select-transaction-type">
                                        <option value="" @selected(request()->input('filter.transaction_type') == '')>
                                            {{ __('filter.select_transaction_type') }}
                                        </option>
                                        @foreach(\App\Enums\SellerTransactionTypeEnum::items() as $item)
                                            <option
                                                value="{{ $item['key'] }}" @selected(request()->input('filter.transaction_type') == $item['key'])>
                                                {{ $item['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <select name="filter[status]" class="form-select">
                                        <option value="" @selected(request()->input('filter.status') == '')>
                                            Chọn trạng thái
                                        </option>
                                        <option value="0" @selected(request()->input('filter.status') == '0')>
                                            Chờ xử lý
                                        </option>
                                        <option value="1" @selected(request()->input('filter.status') == '1')>
                                            Thành công
                                        </option>
                                        <option value="2" @selected(request()->input('filter.status') == '2')>
                                            Đã hủy
                                        </option>
                                    </select>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <div class="input-icon mb-2">
                                        <input class="form-control" name="filter[created_at]"
                                               placeholder="Chọn ngày" id="select-created-at"
                                               value="{{ request()->input('filter.created_at') }}">
                                        <span class="input-icon-addon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                 viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                 stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z"></path>
                                                <path d="M16 3v4"></path>
                                                <path d="M8 3v4"></path>
                                                <path d="M4 11h16"></path>
                                                <path d="M11 15h1"></path>
                                                <path d="M12 15v3"></path>
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <a href="{{ route('user.seller.wallet') }}" class="btn btn-secondary mb-1 mb-md-0" style="width: 84px">
                                        Đặt lại
                                    </a>
                                    <button class="btn btn-info" type="submit" style="width: 84px">
                                        Lọc
                                    </button>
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
                                    <th style="width: 180px">Loại giao dịch</th>
                                    <th style="width: 180px">Trạng thái</th>
                                    <th style="width: 180px">Số tiền</th>
                                    <th>Ghi chú</th>
                                    <th style="width: 180px">Thời gian</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($transactions as $transaction)
                                    <tr>
                                        <td>{{ $transaction->id }}</td>
                                        <td>{{ $transaction->transaction_type_text }}</td>
                                        <td>
                                            <span class="badge bg-{{ $transaction->status_color }}">{{ $transaction->status_text }}</span>
                                        </td>
                                        <td>
                                            <span style="color: {{ $transaction->color_transaction_type }}">{{ $transaction->amount_text }}
                                        </td>
                                        <td>{!! $transaction->note !!}</td>
                                        <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            Chưa có giao dịch nào
                                        </td>
                                    </tr>
                                @endforelse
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
        $(document).ready(function () {
            $('#select-transaction-type').select2();

            new Litepicker({
                element: document.getElementById('select-created-at'),
                buttonText: {
                    previousMonth: `<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg>`,
                    nextMonth: `<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg>`,
                },
            });
        });
    </script>
@endpush