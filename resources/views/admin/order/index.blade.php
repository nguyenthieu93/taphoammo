@extends('admin.layout')
@section('title', 'Danh sách đơn hàng')

@section('body')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        Danh sách đơn hàng
                    </h2>
                </div>

                <!-- <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <div class="dropdown">
                            <a href="#" class="btn dropdown-toggle btn btn-primary" data-bs-toggle="dropdown">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                     viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 5l0 14"/>
                                    <path d="M5 12l14 0"/>
                                </svg>
                                Đặt hàng mới
                            </a>
                            <div class="dropdown-menu">
                                <span class="dropdown-header">Chọn dịch vụ</span>
                                <a class="dropdown-item" href="{{ route('admin.orders.new', ['views']) }}">
                                    Tăng view
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.orders.new', ['followers']) }}">
                                    Tăng follow
                                </a>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
    <div class="container-xl mt-4">
        <div class="row">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.orders.index') }}" method="get">
                        <div class="row g-2 align-items-end">
                            <div class="col-sm-6 col-md-3">
                                @include('admin.partials.input-search-user')
                            </div>
                            <div class="col-sm-6 col-md-1">
                                <input name="filter[id]" type="text" class="form-control"
                                       placeholder="ID order" value="{{ request()->input('filter.id') }}">
                            </div>
                            <div class="col-sm-6 col-md-2">
                                <input name="filter[link]" type="text" class="form-control"
                                       placeholder="Nhập link cần tìm" value="{{ request()->input('filter.link') }}">
                            </div>
                            <div class="col-sm-6 col-md-2">
                                <select name="filter[service]" class="form-select" id="select-service">
                                    <option value="">Chọn dịch vụ</option>
                                    @foreach(\App\Enums\OrderServiceEnum::items() as $service)
                                        <option value="{{ $service['key'] }}" @selected(request()->input('filter.service') == $service['key'])>{{ $service['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6 col-md-2">
                                <select name="filter[status][]" class="form-select" id="select-states" multiple>
                                    @foreach(\App\Models\Order::$statuses as $key => $status)
                                        <option value="{{ $key }}" @selected(in_array($key, request()->input('filter.status', [])))>{{ $status }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-auto ms-auto">
                                <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary"
                                   style="width: 84px">Làm lại</a>
                                <button class="btn btn-info" type="submit" style="width: 84px">Lọc</button>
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
                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table" style="width: 100%">
                            <thead>
                            <tr>
                                <th>ORDER ID</th>
                                <th>Người mua</th>
                                <th>Người bán</th>
                                <th>Shop bán</th>
                                <th>Danh mục</th>
                                <th>Sản phẩm</th>
                                <th>Số lượng</th>
                                <th>Giá tiền</th>
                                <th>Thành tiền</th>
                                <th>Trạng thái</th>
                                <th>Ghi chú</th>
                                <th>Thời gian tạo</th>
                                <th>Cập nhật lần cuối</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($orders as $index =>  $order)
                                <tr>
                                    <td>{{ $order->id }}</td>
                                    <td>{!!  $order->buyer->href  !!}</td>
                                    <td>{!!  $order->seller->href  !!}</td>
                                    <td>{!!  $order->shop->href  !!}</td>
                                    <td>{{ $order->category->name_label }}</td>
                                    <td>{{ $order->product->name_label }}</td>
                                    <td>{{ $order->quantity_formatted }}</td>
                                    <td>{{ $order->price_formatted }}</td>
                                    <td>{{ $order->amount_formatted }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $order->status_color }}">{{ $order->status_text }}</span>
                                    </td>
                                    <td>{{ $order->note }}</td>
                                    <td>{{ $order->created_at_formatted }}</td>
                                    <td>{{ $order->updated_at_formatted }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-indigo show-detail-order" data-bs-toggle="offcanvas"
                                           href="#offcanvasEnd"
                                           role="button" aria-controls="offcanvasEnd">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="icon icon-tabler icon-tabler-id" width="24" height="24"
                                                 viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                 fill="none"
                                                 stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path
                                                        d="M3 4m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v10a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z"></path>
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
            </div>
        </div>
    </div>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel">
        <div class="offcanvas-header">
            <h2 class="offcanvas-title" id="offcanvasEndLabel">Chi tiết đơn hàng</h2>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div id="detail-order"></div>
            <div class="mt-3">
                <button class="btn btn-primary" type="button" data-bs-dismiss="offcanvas">
                    Đóng
                </button>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        function copyToClipboard2(content) {
            var aux = document.createElement("input");
            aux.setAttribute("value", content);
            document.body.appendChild(aux);
            aux.select();
            document.execCommand("copy");
            document.body.removeChild(aux);
        }
        // $(document).ready(function() {
        //     $('#select-states').select2();
        //     $('#select-service').select2();
        // });
        $(document).ready(function () {
            $('#select-states').select2({
                placeholder: '{{ __('filter.select_status') }}'
            });
            $('#select-service').select2({
                placeholder: '{{ __('order.select-service') }}'
            });


            $('body').on('click', '.copy-text-2', function () {
                copyToClipboard2($(this).data('content'));
                butterup.toast({
                    title: 'Đã sao chép',
                    type: 'success',
                    icon: true,
                });
            });
        });
        $(document).on('click', '.show-detail-order', function (e) {
            e.preventDefault();
            let order_id = $(this).closest('tr').find('td:first').text();
            $.ajax({
                url: '/orders/' + order_id,
                method: 'get',
                success: function (response) {
                    $('#detail-order').html(response);
                }
            })
        })
    </script>
@endpush
