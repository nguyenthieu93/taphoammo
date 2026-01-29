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
            </div>
        </div>
    </div>
    
    <div class="container-xl mt-4">
        <div class="row">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.orders.index') }}" method="get">
                        <div class="row g-2 align-items-end">
                            <div class="col-sm-6 col-md-2">
                                <input name="filter[id]" type="text" class="form-control"
                                       placeholder="ID order" value="{{ request()->input('filter.id') }}">
                            </div>
                            <div class="col-sm-6 col-md-3">
                                @include('admin.partials.input-search-user')
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <select name="filter[category]" class="form-select" id="select-category">
                                    <option value="">Chọn danh mục</option>
                                    @foreach(\App\Models\Category::all() as $category)
                                        <option value="{{ $category->id }}" 
                                                @selected(request()->input('filter.category') == $category->id)>
                                            {{ $category->name }}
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
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th style="width: 120px;">Đơn hàng</th>
                                    <th style="width: 150px;">Shop bán</th>
                                    <th style="width: 200px;">Sản phẩm</th>
                                    <th style="width: 150px;">Giá tiền</th>
                                    <th style="width: 120px;">Trạng thái</th>
                                    <th style="width: 180px;">Ghi chú</th>
                                    <th style="width: 140px;">Thời gian</th>
                                    <th style="width: 80px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <!-- Cột Đơn hàng -->
                                        <td class="text-nowrap">
                                            <div class="fw-bold text-primary">#{{ $order->id }}</div>
                                            <div class="text-muted small">{!! $order->buyer->href !!}</div>
                                        </td>
                                        
                                        <!-- Cột Shop bán -->
                                        <td class="text-nowrap">
                                            <div class="fw-bold">{!! $order->shop->href !!}</div>
                                            <div class="text-muted small">{!! $order->seller->href !!}</div>
                                        </td>
                                        
                                        <!-- Cột Sản phẩm -->
                                        <td>
                                            <div class="fw-bold">{!! $order->product->href !!}</div>
                                            <div class="text-muted small">
                                                <span class="badge bg-azure-lt">{{ $order->category->name_label }}</span>
                                            </div>
                                        </td>
                                        
                                        <!-- Cột Giá tiền -->
                                        <td class="text-nowrap">
                                            <div class="text-muted small">
                                                {{ $order->quantity_formatted }} × {{ $order->price_formatted }}
                                            </div>
                                            <div class="fw-bold text-primary">{{ $order->amount_formatted }}</div>
                                        </td>
                                        
                                        <!-- Cột Trạng thái -->
                                        <td class="text-center">
                                            <div class="mb-1">
                                                <span class="badge bg-{{ $order->status_color }}">{{ $order->status_text }}</span>
                                            </div>
                                            @if($order->tickets()->where('status', 'pending')->exists())
                                                <div>
                                                    <span class="badge bg-danger">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M5 14h14l-4.5 -4.5l4.5 -4.5h-14v16" />
                                                        </svg>
                                                        Khiếu nại
                                                    </span>
                                                </div>
                                            @endif
                                        </td>
                                        
                                        <!-- Cột Ghi chú -->
                                        <td>
                                            <div class="text-truncate" style="max-width: 180px;" title="{{ $order->note }}">
                                                {{ $order->note ?: '—' }}
                                            </div>
                                        </td>
                                        
                                        <!-- Cột Thời gian -->
                                        <td class="text-nowrap text-muted small">
                                            <div class="mb-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" />
                                                    <path d="M16 3v4" />
                                                    <path d="M8 3v4" />
                                                    <path d="M4 11h16" />
                                                </svg>
                                                {{ $order->created_at->format('d/m/Y H:i') }}
                                            </div>
                                            <div class="text-muted">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                                    <path d="M12 7l0 5l3 3" />
                                                </svg>
                                                {{ $order->updated_at->format('d/m/Y H:i') }}
                                            </div>
                                        </td>
                                        
                                        <!-- Action -->
                                        <td class="text-center">
                                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-indigo">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                    <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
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
    <style>
        .table td {
            vertical-align: middle;
        }
        .text-truncate {
            display: inline-block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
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
        
        $(document).ready(function () {
            $('#select-states').select2({
                placeholder: 'Chọn trạng thái'
            });
            
            $('#select-category').select2({
                placeholder: 'Chọn danh mục'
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
        
    </script>
@endpush