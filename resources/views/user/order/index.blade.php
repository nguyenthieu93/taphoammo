@extends('user.layout')
@section('title', __('order.title-index'))

@section('body')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        {{ __('order.title-index') }}
                    </h2>
                </div>

                {{-- <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <div class="dropdown">
                            <a href="#" class="btn dropdown-toggle btn btn-indigo {{ \App\Helpers\CommonHelper::getClassMustLogin() }}" data-bs-toggle="dropdown"
                               data-intro='{{ __('order.tour-index') }}'>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                     viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 5l0 14"/>
                                    <path d="M5 12l14 0"/>
                                </svg>
                                {{ __('order.button-new-order') }}
                            </a>
                            <div class="dropdown-menu" style="height: 400px; overflow-y: scroll">
                                <span class="dropdown-header">{{ __('order.select-service') }}</span>
                                @foreach(\App\Enums\OrderServiceEnum::items() as $service)
                                    <a class="dropdown-item  {{ \App\Helpers\CommonHelper::getClassMustLogin() }}" href="{{ route('user.orders.new', [$service['key']]) }}">
                                        {{ $service['name'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>   --}}

            </div>
        </div>
    </div>
    <div class="container-xl mt-4">
        <div class="row">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('user.orders.index') }}" method="get">
                        <div class="row g-2">
                            <label class="form-label"></label>
                            <div class="col-sm-6 col-md-2">
                                <input name="filter[id]" type="text" class="form-control"
                                       placeholder="ID Order" value="{{ request()->input('filter.id') }}">
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <select name="filter[category_id]" class="form-select" id="select-service">
                                    <option value="">{{ __('order.select-service') }}</option>
                                    @foreach(\App\Models\Category::getCategory() as $category)
                                        <option value="{{ $category['key'] }}" 
                                                @selected(request()->input('filter.category_id', '') == $category['key'])>
                                            {{ $category['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <select name="filter[status][]" class="form-select" id="select-states" multiple>
                                    @foreach(\App\Enums\OrderStatusEnum::items() as $key => $item)
                                        <option
                                                value="{{ $key }}" @selected(in_array($item['key'], request()->input('filter.status', [])))>{{ $item['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <a href="{{ route('user.orders.index') }}" class="btn btn-secondary  mb-md-0"
                                   style="width: 84px">{{ __('filter.reset') }}</a>
                                <button class="btn btn-info" type="submit"
                                        style="width: 84px">{{ __('filter.filter') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            <div class="row">
                @if($orders->isEmpty())
                    @include('user.common.empty', [
                        'title' => 'Chưa có đơn hàng nào',
                        'description' => 'Bạn chưa có đơn hàng nào. Hãy chọn dịch vụ và khởi tạo đơn hàng ngay bây giờ.',
                        //'button' => 'Đặt mua đơn hàng',
                        //'href' => route('user.orders.index')
                    ])
                @else
                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table" style="width: 100%">
                            <thead>
                            <tr>
                                <th>ORDER ID</th>
                                <th>{{ __('table.product') }}</th>
                                <th>{{ __('table.price') }}</th>
                                <th>{{ __('table.quantity') }}</th>
                                <th>{{ __('table.amount') }}</th>
                                <th>{{ __('table.status') }}</th>
                                <th>{{ __('table.created_at') }}</th>
                                <th>{{ __('table.updated_at') }}</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($orders as $index =>  $order)
                                <tr>
                                    <td>{{ $order->id }}</td>
                                    <td>{{ $order->product_name }}</td>
                                    <td>{{ $order->price_formatted }}</td>
                                    <td>{{ $order->quantity_formatted }}</td>
                                    <td>{{ $order->amount_formatted }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $order->status_color }}">{{ $order->status_text }}</span>
                                        @if($order->tickets()->where('status', 'pending')->exists())
                                            <span class="d-block badge bg-danger mt-1 ms-1">⚠ Khiếu nại</span>
                                        @endif
                                    </td>
                                    <td>{{ $order->created_at_formatted }}</td>
                                    <td>{{ $order->updated_at_formatted }}</td>
                                    <td>
                                        <a href="{{ route('user.orders.show', $order->id) }}" class="btn btn-sm btn-indigo">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-id" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M3 4m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v10a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z"></path>
                                            <path d="M9 10m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                                            <path d="M15 8l2 0"></path>
                                            <path d="M15 12l2 0"></path>
                                            <path d="M7 16l10 0"></path>
                                        </svg>
                                        Chi tiết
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
        @if($check_new_user)
        introJs().start();
        @endif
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

@if($check_new_user)
      @endif