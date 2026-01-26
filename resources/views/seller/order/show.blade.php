@extends('seller.layout')

@section('title', 'Chi tiết đơn hàng #' . $order->id)

@section('body')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">Chi tiết đơn hàng #{{ $order->id }}</h4>
                    <p class="text-muted mb-0">
                        <i class="fas fa-clock me-1"></i>
                        Tạo lúc: {{ $order->created_at_formatted }}
                    </p>
                </div>
                <div>
                    <a href="{{ route('user.seller.order') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Quay lại
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Trạng thái và cảnh báo -->
    <div class="row mb-4">
        <div class="col-12">

            @if($order->tickets->count() > 0)
                <div class="alert alert-danger">
                    <i class="fas fa-ticket-alt me-2"></i>
                    <strong>Có {{ $order->tickets->count() }} khiếu nại</strong> từ người mua
                    <a href="{{ route('user.seller.tickets.show', $order->tickets->first()->id)}}" class="alert-link">Xem chi tiết</a>
                </div>
            @endif
        </div>
    </div>

    <div class="row">
        <!-- Cột trái -->
        <div class="col-lg-8">
            <!-- Thông tin đơn hàng -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Thông tin đơn hàng</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Trạng thái</label>
                            <div>
                                <span class="badge bg-{{ $order->status_color }} fs-6">
                                    {{ $order->status_text }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Mã đơn hàng</label>
                            <div class="fw-bold">#{{ $order->id }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Sản phẩm</label>
                            <div>
                                <a href="{{ route('user.product', $order->product_id)}}" class="text-decoration-none">
                                    {{ $order->product_name }}
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Danh mục</label>
                            <div>{{ $order->category_name }}</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="text-muted small">Số lượng</label>
                            <div class="fw-bold">{{ $order->quantity_formatted }}</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="text-muted small">Đơn giá</label>
                            <div class="fw-bold">{{ $order->price_formatted }}</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="text-muted small">Tổng tiền</label>
                            <div class="fw-bold text-primary fs-4">{{ $order->amount_formatted }}</div>
                        </div>
                        @if($order->note)
                        <div class="col-12">
                            <label class="text-muted small">Ghi chú</label>
                            <div class="p-2 bg-light rounded">{{ $order->note }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Thông tin tài khoản đã bán -->
            @if($order->productItems->count() > 0)
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Tài khoản đã giao</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($order->productItems as $index => $item)
                        <div class="list-group-item">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="badge bg-blue badge-pill">{{ $index + 1 }}</span>
                                </div>
                                <div class="col">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-fill font-monospace">
                                            {{-- Content đã tự động giải mã nhờ cast 'encrypted' --}}
                                            {{ $item->content }}
                                        </div>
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
            </div>
            @endif

            <!-- Đánh giá -->
            @if($review)
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Đánh giá từ khách hàng</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <img src="{{ $buyer->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($buyer->name) }}" 
                            alt="{{ $buyer->name }}" 
                            class="avatar avatar-md rounded-circle me-3">
                        <div class="flex-fill">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <strong class="d-block">{{ $buyer->name }}</strong>
                                    <div class="text-muted small">{{ $review->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            
                            <!-- Rating stars -->
                            <div class="mb-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-filled text-yellow" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="currentColor">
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
                                <span class="text-muted ms-2">({{ $review->rating }}/5)</span>
                            </div>

                            @if($review->comment)
                            <div class="text-muted">
                                {{ $review->comment }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Timeline -->
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Lịch sử đơn hàng</h5>
                </div>
                <div class="card-body">
                    <ul class="steps steps-counter steps-vertical">
                        <!-- Bước 1: Đơn hàng được khởi tạo -->
                        <li class="step-item">
                            <div class="h4 mb-0">Đơn hàng được khởi tạo</div>
                            <div class="text-muted">{{ $order->created_at->format('d/m/Y H:i:s') }}</div>
                        </li>

                        <!-- Bước 2: Đã gửi cho khách -->
                        <li class="step-item">
                            <div class="h4 mb-0">Đã gửi cho khách</div>
                            <div class="text-muted">{{ $order->created_at->format('d/m/Y H:i:s') }}</div>
                        </li>

                        <!-- Bước 3: Đang khiếu nại (nếu có) -->
                        @if($order->tickets->where('status', 'pending')->count() > 0)
                        <li class="step-item active">
                            <div class="h4 mb-0">Đang khiếu nại</div>
                            <div class="text-muted">{{ $order->tickets->first()->created_at->format('d/m/Y H:i:s') }}</div>
                            <div class="text-muted small">
                                <span class="badge bg-warning text-white">
                                    {{ $order->tickets->count() }} khiếu nại đang chờ xử lý
                                </span>
                            </div>
                        </li>
                        @endif

                        <!-- Bước cuối: Hoàn thành -->
                        <li class="step-item {{ $order->status->value === 'completed' ? 'active' : '' }}">
                            <div class="h4 mb-0">
                                @if($order->status->value === 'completed')
                                    Hoàn thành
                                @elseif($order->status->value === 'canceled')
                                    Đã hủy
                                @elseif($order->status->value === 'refunded')
                                    Đã hoàn tiền
                                @else
                                    Hoàn thành
                                @endif
                            </div>
                            @if($order->status->value === 'completed')
                                <div class="text-muted">{{ $order->updated_at->format('d/m/Y H:i:s') }}</div>
                                <div class="text-muted small">Đơn hàng đã được hoàn thành thành công</div>
                            @elseif($order->status->value === 'canceled')
                                <div class="text-muted">{{ $order->updated_at->format('d/m/Y H:i:s') }}</div>
                                <div class="text-muted small">
                                    <span class="badge bg-danger">Đơn hàng đã bị hủy</span>
                                </div>
                            @elseif($order->status->value === 'refunded')
                                <div class="text-muted">{{ $order->updated_at->format('d/m/Y H:i:s') }}</div>
                                <div class="text-muted small">
                                    <span class="badge bg-orange">Đơn hàng đã được hoàn tiền</span>
                                </div>
                            @else
                                <div class="text-muted small">Chờ hoàn thành</div>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Cột phải -->
        <div class="col-lg-4">
            <!-- Thông tin khách hàng -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Thông tin khách hàng</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="{{ $buyer->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($buyer->name) }}" 
                             alt="{{ $buyer->name }}" 
                             class="rounded-circle mb-2" 
                             width="80" 
                             height="80">
                        <h6 class="mb-0">{{ $buyer->name }}</h6>
                    </div>
                    <hr>
                    <div class="mb-2">
                        <small class="text-muted">Tổng đơn hàng</small>
                        <div class="fw-bold">{{ $buyer->orders->count() }} đơn</div>
                    </div>
                </div>
            </div>

            <!-- Thông tin tài chính -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Thông tin tài chính</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Tổng đơn hàng:</span>
                            <strong>{{ $order->amount_formatted }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Phí sàn ({{ $commission_rate }}%):</span>
                            <strong class="text-danger">-{{ number_format($commission_amount, 0, ',', '.') }}₫</strong>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold">Doanh thu thực nhận:</span>
                        <strong class="text-success fs-5">{{ number_format($seller_revenue, 0, ',', '.') }}₫</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 9px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    padding-bottom: 20px;
}

.timeline-item:last-child {
    padding-bottom: 0;
}

.timeline-marker {
    position: absolute;
    left: -25px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 3px solid #fff;
}

.timeline-content {
    padding-left: 15px;
}
</style>
@endsection

@push('scripts')
<script>
    // Auto refresh nếu đơn hàng đang xử lý
    @if(in_array($order->status->value, ['pending', 'processing']))
    setTimeout(() => {
        location.reload();
    }, 60000); // Refresh sau 60 giây
    @endif
</script>
@endpush