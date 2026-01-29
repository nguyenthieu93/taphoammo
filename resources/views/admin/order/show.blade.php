@extends('admin.layout')

@section('title', 'Chi tiết đơn hàng #' . $order->id)

@section('body')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    Chi tiết đơn hàng #{{ $order->id }}
                </h2>
                <div class="text-muted mt-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                        <path d="M12 7l0 5l3 3" />
                    </svg>
                    Tạo lúc: {{ $order->created_at_formatted }}
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M5 12l14 0" />
                        <path d="M5 12l6 6" />
                        <path d="M5 12l6 -6" />
                    </svg>
                    Quay lại
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <!-- Cảnh báo khiếu nại -->
        @if($order->tickets->count() > 0)
        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-danger alert-important">
                    <div class="d-flex">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 14h14l-4.5 -4.5l4.5 -4.5h-14v16" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="alert-title">Có {{ $order->tickets->count() }} khiếu nại</h4>
                            <div class="text-muted">
                                Đơn hàng này đang có khiếu nại từ người mua. 
                                <a href="{{ route('admin.tickets.show', $order->tickets->first()->id) }}" class="alert-link">Xem chi tiết →</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <div class="row">
            <!-- Cột trái -->
            <div class="col-lg-8">
                <!-- Thông tin đơn hàng -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Thông tin đơn hàng</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="mb-2 text-muted small">Trạng thái</div>
                                <span class="badge bg-{{ $order->status_color }} fs-5">
                                    {{ $order->status_text }}
                                </span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="mb-2 text-muted small">Mã đơn hàng</div>
                                <div class="fw-bold fs-4">#{{ $order->id }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="mb-2 text-muted small">Sản phẩm</div>
                                <div>{!! $order->product->href !!}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="mb-2 text-muted small">Danh mục</div>
                                <span class="badge bg-azure-lt">{{ $order->category_name }}</span>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="mb-2 text-muted small">Số lượng</div>
                                <div class="fw-bold">{{ $order->quantity_formatted }}</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="mb-2 text-muted small">Đơn giá</div>
                                <div class="fw-bold">{{ $order->price_formatted }}</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="mb-2 text-muted small">Tổng tiền</div>
                                <div class="fw-bold text-primary fs-3">{{ $order->amount_formatted }}</div>
                            </div>
                            @if($order->note)
                            <div class="col-12">
                                <div class="mb-2 text-muted small">Ghi chú</div>
                                <div class="p-3 bg-light rounded">
                                    {{ $order->note }}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Tài khoản đã giao -->
                @if($order->productItems->count() > 0)
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Tài khoản đã giao ({{ $order->productItems->count() }})</h3>
                    </div>
                    <div class="list-group list-group-flush">
                        @foreach($order->productItems as $index => $item)
                        <div class="list-group-item">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="badge bg-blue badge-pill">{{ $index + 1 }}</span>
                                </div>
                                <div class="col">
                                    <div class="font-monospace">
                                        {{ $item->content }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <span class="badge bg-success">Đã giao</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Đánh giá -->
                @if($order->review)
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Đánh giá từ khách hàng</h3>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-start">
                            <span class="avatar avatar-lg me-3" style="background-image: url({{ $order->buyer->avatar }})"></span>
                            <div class="flex-fill">
                                <div class="d-flex justify-content-between mb-2">
                                    <div>
                                        <strong class="d-block">{!! $order->buyer->href !!}</strong>
                                        <div class="text-muted small">{{ $order->review->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                                
                                <!-- Rating stars -->
                                <div class="mb-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if($i <= $order->review->rating)
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-filled text-yellow" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M8.243 7.34l-6.38 .925l-.113 .023a1 1 0 0 0 -.44 1.684l4.622 4.499l-1.09 6.355l-.013 .11a1 1 0 0 0 1.464 .944l5.706 -3l5.693 3l.1 .046a1 1 0 0 0 1.352 -1.1l-1.091 -6.355l4.624 -4.5l.078 -.085a1 1 0 0 0 -.633 -1.62l-6.38 -.926l-2.852 -5.78a1 1 0 0 0 -1.794 0l-2.853 5.78z" />
                                            </svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z" />
                                            </svg>
                                        @endif
                                    @endfor
                                    <span class="text-muted ms-2">({{ $order->review->rating }}/5)</span>
                                </div>

                                @if($order->review->comment)
                                <div class="text-muted">
                                    {{ $order->review->comment }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Timeline -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Lịch sử đơn hàng</h3>
                    </div>
                    <div class="card-body">
                        <ul class="steps steps-counter steps-vertical">
                            <li class="step-item">
                                <div class="h4 mb-0">Đơn hàng được tạo</div>
                                <div class="text-muted">{{ $order->created_at->format('d/m/Y H:i:s') }}</div>
                            </li>

                            <li class="step-item">
                                <div class="h4 mb-0">Đã giao hàng</div>
                                <div class="text-muted">{{ $order->created_at->format('d/m/Y H:i:s') }}</div>
                            </li>

                            @if($order->tickets->where('status', 'pending')->count() > 0)
                            <li class="step-item active">
                                <div class="h4 mb-0">Đang khiếu nại</div>
                                <div class="text-muted">{{ $order->tickets->first()->created_at->format('d/m/Y H:i:s') }}</div>
                                <div class="mt-1">
                                    <span class="badge bg-warning">
                                        {{ $order->tickets->count() }} khiếu nại
                                    </span>
                                </div>
                            </li>
                            @endif

                            <li class="step-item text-success {{ in_array($order->status->value, ['completed', 'canceled', 'refunded']) ? 'active' : '' }}">
                                <div class="h4 mb-0">
                                    @if($order->status->value === 'completed')
                                        Hoàn thành
                                    @elseif($order->status->value === 'canceled')
                                        Đã hủy
                                    @elseif($order->status->value === 'refunded')
                                        Đã hoàn tiền
                                    @else
                                        Chờ hoàn thành
                                    @endif
                                </div>
                                @if(in_array($order->status->value, ['completed', 'canceled', 'refunded']))
                                    <div class="text-muted">{{ $order->updated_at->format('d/m/Y H:i:s') }}</div>
                                @endif
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Cột phải -->
            <div class="col-lg-4">
                <!-- Người mua -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Người mua</h3>
                    </div>
                    <div class="card-body text-center">
                        <span class="avatar avatar-xl mb-3" style="background-image: url({{ $order->buyer->avatar }})"></span>
                        <h3 class="m-0 mb-1">{!! $order->buyer->href !!}</h3>
                        <div class="text-muted">{{ $order->buyer->email }}</div>
                        <div class="mt-3">
                            <div class="row">
                                <div class="col">
                                    <div class="text-muted small">Tổng đơn</div>
                                    <div class="h3">{{ $order->buyer->orders->count() }}</div>
                                </div>
                                <div class="col">
                                    <div class="text-muted small">Trạng thái</div>
                                    <div>{!! $order->buyer->status_html !!}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Người bán -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Người bán</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <div class="text-muted small">Shop</div>
                            <div class="fw-bold">{!! $order->shop->href !!}</div>
                        </div>
                        <div class="mb-2">
                            <div class="text-muted small">Chủ shop</div>
                            <div>{!! $order->seller->href !!}</div>
                        </div>
                        <div class="mb-2">
                            <div class="text-muted small">Email</div>
                            <div>{{ $order->seller->email }}</div>
                        </div>
                    </div>
                </div>

                <!-- Thông tin tài chính -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Thông tin tài chính</h3>
                    </div>
                    <div class="card-body">
                        @php
                            $commission_rate = config('commission.rate', 5);
                            $commission_amount = $order->amount * ($commission_rate / 100);
                            $seller_revenue = $order->amount - $commission_amount;
                        @endphp
                        
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Tổng đơn:</span>
                                <strong>{{ $order->amount_formatted }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Phí sàn ({{ $commission_rate }}%):</span>
                                <strong class="text-danger">-{{ number_format($commission_amount, 0, ',', '.') }}₫</strong>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">Seller nhận:</span>
                            <strong class="text-success fs-4">{{ number_format($seller_revenue, 0, ',', '.') }}₫</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection