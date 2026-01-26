@extends('seller.layout')
@section('title', 'Quản lý đơn hàng')

@section('body')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        Quản lý đơn hàng
                    </h2>
                    <div class="text-muted mt-1">Shop: {{ auth()->user()->shop->name }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Thống kê nhanh --}}
    <div class="container-xl mt-4">
        <div class="row row-cards">
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-blue text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M3 21l18 0"/>
                                        <path d="M3 10l18 0"/>
                                        <path d="M5 6l7 -3l7 3"/>
                                        <path d="M4 10l0 11"/>
                                        <path d="M20 10l0 11"/>
                                        <path d="M8 14l0 3"/>
                                        <path d="M12 14l0 3"/>
                                        <path d="M16 14l0 3"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    {{ number_format($stats['total']) }}
                                </div>
                                <div class="text-muted">Tổng đơn hàng</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-yellow text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                        <path d="M12 7l0 5l3 3"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    {{ number_format($stats['pending']) }}
                                </div>
                                <div class="text-muted">Đang chờ</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-info text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z"/>
                                        <path d="M15 12l-3 -3"/>
                                        <path d="M12 9l0 6"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    {{ number_format($stats['processing']) }}
                                </div>
                                <div class="text-muted">Đang xử lý</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-danger text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 9v4"/>
                                        <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/>
                                        <path d="M12 16h.01"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    {{ number_format($stats['has_complaint']) }}
                                </div>
                                <div class="text-muted">Có khiếu nại</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bộ lọc --}}
    <div class="container-xl mt-4">
        <div class="row">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('user.seller.order') }}" method="get">
                        <div class="row g-2">
                            <div class="col-sm-6 col-md-2">
                                <input name="filter[id]" type="text" class="form-control"
                                       placeholder="ID Order" value="{{ request()->input('filter.id') }}">
                            </div>
                            <div class="col-sm-6 col-md-2">
                                <input name="filter[product_name]" type="text" class="form-control"
                                       placeholder="Tên sản phẩm" value="{{ request()->input('filter.product_name') }}">
                            </div>

                            <div class="col-sm-6 col-md-2">
                                <select name="filter[status][]" class="form-select" id="select-states" multiple>
                                    @foreach(\App\Enums\OrderStatusEnum::items() as $key => $item)
                                        <option value="{{ $item['key'] }}" @selected(in_array($item['key'], request()->input('filter.status', [])))>
                                            {{ $item['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6 col-md-2">
                                <input name="filter[from_date]" type="date" class="form-control"
                                       placeholder="Từ ngày" value="{{ request()->input('filter.from_date') }}">
                            </div>
                            <div class="col-sm-6 col-md-2">
                                <input name="filter[to_date]" type="date" class="form-control"
                                       placeholder="Đến ngày" value="{{ request()->input('filter.to_date') }}">
                            </div>
                            <div class="col-sm-6 col-md-2">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="has_complaint" 
                                           id="has_complaint" value="1" @checked(request()->boolean('has_complaint'))>
                                    <label class="form-check-label" for="has_complaint">
                                        Có khiếu nại
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="row g-2 mt-2">
                            <div class="col-auto">
                                <a href="{{ route('user.seller.order') }}" class="btn btn-secondary" style="width: 84px">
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

    {{-- Danh sách đơn hàng --}}
    <div class="page-body">
        <div class="container-xl">
            <div class="row">
                @if($orders->isEmpty())
                    @include('user.common.empty', [
                        'title' => 'Chưa có đơn hàng nào',
                        'description' => 'Shop của bạn chưa có đơn hàng nào.',
                    ])
                @else
                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Khách hàng</th>
                                <th>Sản phẩm</th>
                                <th>Số lượng</th>
                                <th>Giá</th>
                                <th>Tổng tiền</th>
                                <th class="text-center">Trạng thái</th>
                                <th>Ngày tạo</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>
                                        <span class="text-muted">#{{ $order->id }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <div>{{ $order->user->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>{{ $order->product_name }}</div>
                                        {{-- <div class="text-muted small">{{ $order->category_name }}</div> --}}
                                    </td>
                                    <td>{{ $order->quantity_formatted }}</td>
                                    <td>{{ $order->price_formatted }}</td>
                                    <td><strong>{{ $order->amount_formatted }}</strong></td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column gap-1 align-items-center">
                                            <span class="badge bg-{{ $order->status_color }}">
                                                {{ $order->status_text }}
                                            </span>
                                            @if($order->tickets->isNotEmpty())
                                                <span class="badge badge-sm bg-danger">⚠ Khiếu nại</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div>{{ $order->created_at->format('d/m/Y') }}</div>
                                        <div class="text-muted small">{{ $order->created_at->format('H:i') }}</div>
                                    </td>
                                    <td>
                                        <a href="{{ route('user.seller.order.show', $order->id) }}" 
                                           class="btn btn-sm btn-indigo">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                                            </svg>
                                            Xem
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer d-flex align-items-center">
                        {!! $orders->appends(request()->input())->links() !!}
                    </div>
                </div>
                @endif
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
        $(document).ready(function () {
            $('#select-states').select2({
                placeholder: '{{ __('filter.select_status') }}'
            });
            $('#select-service').select2({
                placeholder: '{{ __('order.select-service') }}'
            });
        });
    </script>
@endpush