@extends('admin.layout')
@section('title', 'Ví tiền - Giao dịch ' . $user?->name)

@section('body')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        Ví tiền - Giao dịch
                    </h2>
                </div>
            </div>
        </div>
    </div>
    <div class="container-xl mt-4">
        <div class="row g-2">
            <div class="col-md-6 col-xl-4">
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
                                    {{ number_format($cost_this_month) }} VNĐ
                                </div>
                                <div class="text-muted">
                                    TỔNG CHI THÁNG NÀY
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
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
                                    {{ number_format($deposit_this_month) }} VNĐ
                                </div>
                                <div class="text-muted">
                                    TỔNG NẠP THÁNG NÀY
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
                        <form action="{{ route('admin.wallet.index') }}" method="get">
                            <div class="row g-2">
                                <label class="form-label"></label>
                                <div class="col-sm-6 col-md-3">
                                    @include('admin.partials.input-search-user')
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <select name="filter[transaction_type]" class="form-select" id="select-transaction-type">
                                        <option value="" @selected(request()->input('filter.transaction_type') == '')>Chọn loại
                                            giao dịch
                                        </option>
                                        @foreach(\App\Enums\TransactionTypeEnum::items() as $item)
                                            <option
                                                value="{{ $item['key'] }}" @selected(request()->input('filter.transaction_type') == $item['key'])>
                                                {{ $item['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-6 col-md-2">
                                    <select name="filter[status]" class="form-select">
                                        <option value="" @selected(request()->input('filter.status') == '')>Chọn trạng
                                            thái
                                        </option>
                                        <option value="0" @selected(request()->input('filter.status') == '0')>Chờ xử
                                            lý
                                        </option>
                                        <option value="1" @selected(request()->input('filter.status') == '1')>Thành
                                            công
                                        </option>
                                        <option value="2" @selected(request()->input('filter.status') == '2')>Bị huỷ
                                        </option>
                                    </select>
                                </div>
                                <div class="col-sm-6 col-md-2">
                                    <div class="input-icon mb-2">
                                        <input class="form-control " name="filter[created_at]"
                                               placeholder="Chọn ngày giao dịch" id="datepicker"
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
                                <div class="col-sm-6 col-md-2">
                                    <a href="{{ route('admin.wallet.index') }}" class="btn btn-secondary mb-1 mb-md-0"
                                       style="width: 84px">Làm lại</a>
                                    <button class="btn btn-info" type="submit" style="width: 84px">Lọc</button>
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
                                    <th>USER ID</th>
                                    <th style="width: 180px">THÀNH VIÊN</th>
                                    <th style="width: 180px">LOẠI GIAO DỊCH</th>
                                    <th style="width: 180px">Trạng thái</th>
                                    <th style="width: 180px">GIÁ TRỊ</th>
                                    <th>Ghi chú</th>
                                    <th style="width: 180px;">Thời gian tạo</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($transactions as $transaction)
                                    <tr>
                                        <td>{{ $transaction->id }}</td>
                                        <td>{{ $transaction->user_id }}</td>
                                        <td>{!!  $transaction->user->href  !!}</td>
                                        <td>{{ $transaction->transaction_type_text }}</td>
                                        <td><span
                                                class="badge bg-{{ $transaction->status_color }}">{{ $transaction->status_text }}</span>
                                        </td>
                                        <td><span style="color: {{ $transaction->color_transaction_type }}">{{ $transaction->amount_text }}</span></td>
                                        <td>{!!  $transaction->note  !!}</td>
                                        <td>{{ $transaction->created_at }}</td>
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
        $('#select-transaction-type').select2();

        document.addEventListener("DOMContentLoaded", function () {
            window.Litepicker && (new Litepicker({
                element: document.getElementById('datepicker'),
                buttonText: {
                    previousMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-left -->
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg>`,
                    nextMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-right -->
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg>`,
                },
            }));
        });

    </script>

@endpush

