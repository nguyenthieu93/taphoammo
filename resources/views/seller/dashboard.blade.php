@extends('seller.layout')
@section('title', 'Kênh bán hàng')
@section('body')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">Dashboard</h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('user.seller.add-product') }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 5l0 14"/>
                            <path d="M5 12l14 0"/>
                        </svg>
                        Thêm sản phẩm mới
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-xl mt-4">
    <!-- HÔM NAY THẾ NÀO -->
    <div class="row">
        <div class="col-12">
            <div class="row g-2 align-items-center mb-3">
                <div class="col">
                    <div class="page-pretitle">HÔM NAY THẾ NÀO?</div>
                </div>
            </div>
            <div class="row g-2">
                <!-- Đơn hàng -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-green text-white avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M4 19a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>
                                            <path d="M15 19a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>
                                            <path d="M17 17h-11v-14h-2"/>
                                            <path d="M6 5l14 1l-1 7h-13"/>
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium d-flex">
                                        <div>
                                            ĐƠN HÀNG:
                                            {{ number_format($order_today) }}
                                        </div>
                                        <div class="ms-auto">
                                            <span class="text-{{ $percent_order > 0 ? 'green' : 'red' }} d-inline-flex align-items-center lh-1">
                                                {{ $percent_order }}%
                                                @if($percent_order > 0)
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M3 17l6 -6l4 4l8 -8"/>
                                                        <path d="M14 7l7 0l0 7"/>
                                                    </svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M3 7l6 6l4 -4l8 8"/>
                                                        <path d="M21 10l0 7l-7 0"/>
                                                    </svg>
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-muted">
                                        (Hôm qua: {{ number_format($order_yesterday) }})
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Doanh số -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-purple text-white avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M4 6c0 1.657 3.582 3 8 3s8 -1.343 8 -3s-3.582 -3 -8 -3s-8 1.343 -8 3"/>
                                            <path d="M4 6v6c0 1.657 3.582 3 8 3c.415 0 .822 -.012 1.22 -.035"/>
                                            <path d="M20 10v-4"/>
                                            <path d="M4 12v6c0 1.657 3.582 3 8 3c.352 0 .698 -.009 1.037 -.025"/>
                                            <path d="M21 15h-2.5a1.5 1.5 0 0 0 0 3h1a1.5 1.5 0 0 1 0 3h-2.5"/>
                                            <path d="M19 21v1m0 -8v1"/>
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium d-flex">
                                        <div>
                                            DOANH SỐ:
                                            {{ number_format($total_amount_today) }} ₫
                                        </div>
                                        <div class="ms-auto">
                                            <span class="text-{{ $percent_sale > 0 ? 'green' : 'red' }} d-inline-flex align-items-center lh-1">
                                                {{ $percent_sale }}%
                                                @if($percent_sale > 0)
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M3 17l6 -6l4 4l8 -8"/>
                                                        <path d="M14 7l7 0l0 7"/>
                                                    </svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M3 7l6 6l4 -4l8 8"/>
                                                        <path d="M21 10l0 7l-7 0"/>
                                                    </svg>
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-muted">
                                        (Hôm qua: {{ number_format($total_amount_yesterday) }} ₫)
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chờ duyệt -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-orange text-white avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M21 15h-2.5c-.398 0 -.779 .158 -1.061 .439c-.281 .281 -.439 .663 -.439 1.061c0 .398 .158 .779 .439 1.061c.281 .281 .663 .439 1.061 .439h1c.398 0 .779 .158 1.061 .439c.281 .281 .439 .663 .439 1.061c0 .398 -.158 .779 -.439 1.061c-.281 .281 -.663 .439 -1.061 .439h-2.5"/>
                                            <path d="M19 21v1m0 -8v1"/>
                                            <path d="M13 21h-7c-.53 0 -1.039 -.211 -1.414 -.586c-.375 -.375 -.586 -.884 -.586 -1.414v-10c0 -.53 .211 -1.039 .586 -1.414c.375 -.375 .884 -.586 1.414 -.586h2m12 3.12v-1.12c0 -.53 -.211 -1.039 -.586 -1.414c-.375 -.375 -.884 -.586 -1.414 -.586h-2"/>
                                            <path d="M16 10v-6c0 -.53 -.211 -1.039 -.586 -1.414c-.375 -.375 -.884 -.586 -1.414 -.586h-4c-.53 0 -1.039 .211 -1.414 .586c-.375 .375 -.586 .884 -.586 1.414v6m8 0h-8m8 0h1m-9 0h-1"/>
                                            <path d="M8 14v.01"/>
                                            <path d="M8 17v.01"/>
                                            <path d="M12 13.99v.01"/>
                                            <path d="M12 17v.01"/>
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium">
                                        CHỜ DUYỆT:
                                        {{ number_format($amount_holding) }} ₫
                                    </div>
                                    <div class="text-muted">
                                        Số tiền tạm giữ chưa trừ phí
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ĐÁNH GIÁ MỚI NHẤT -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="row g-2 align-items-center mb-3">
                <div class="col">
                    <div class="page-pretitle">ĐÁNH GIÁ MỚI NHẤT</div>
                </div>
            </div>
            <div class="row g-2">
                @if($latest_reviews->count() > 0)
                    @foreach($latest_reviews as $review)
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <span class="avatar" style="background-image: url({{ $review->reviewer->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($review->reviewer->name) }})"></span>
                                        </div>
                                        <div class="col">
                                            <div class="d-flex align-items-center mb-2">
                                                <strong class="me-2">{{ $review->reviewer->name }}</strong>
                                                <div class="text-warning">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        @if($i <= $review->rating)
                                                            ★
                                                        @else
                                                            ☆
                                                        @endif
                                                    @endfor
                                                </div>
                                                <small class="text-muted ms-auto">{{ $review->created_at->diffForHumans() }}</small>
                                            </div>
                                            <div class="text-secondary mb-2">{{ $review->comment }}</div>
                                            <div class="text-muted small">
                                                Sản phẩm: <a href="{{ route('user.seller.edit-product', $review->product_id) }}">{{ $review->product->name }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-muted mb-3" width="48" height="48" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/>
                                </svg>
                                <h3 class="text-muted">Chưa có đánh giá nào</h3>
                                <p class="text-muted">Đánh giá từ khách hàng sẽ xuất hiện ở đây</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- PHIẾU KHIẾU NẠI -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="row g-2 align-items-center mb-3">
                <div class="col">
                    <div class="page-pretitle">PHIẾU KHIẾU NẠI</div>
                </div>
                <div class="col-auto">
                    <a href="{{ route('user.seller.tickets.index') }}" class="btn btn-sm btn-outline-primary">
                        Xem tất cả
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M9 6l6 6l-6 6"/>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="row g-2">
                @if($latest_tickets->count() > 0)
                    @foreach($latest_tickets as $ticket)
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <span class="badge bg-{{ $ticket->status == 'pending' ? 'primary' : ($ticket->status == 'completed' ? 'success' : 'danger') }}">
                                                #{{ $ticket->id }}
                                            </span>
                                        </div>
                                        <div class="col">
                                            <div class="d-flex align-items-center mb-1">
                                                <strong class="me-2">{{ $ticket->title }}</strong>
                                                @if($ticket->escalated)
                                                    <span class="badge bg-danger ms-2">Cần Admin hỗ trợ</span>
                                                @endif
                                                <small class="text-muted ms-auto">{{ $ticket->created_at->diffForHumans() }}</small>
                                            </div>
                                            <div class="text-secondary small mb-2">{{ Str::limit($ticket->content, 100) }}</div>
                                            <div class="text-muted small">
                                                Khách hàng: <strong>{{ $ticket->user->name }}</strong> | 
                                                Đơn hàng: <a href="{{ route('user.seller.order.show', $ticket->order_id) }}">#{{ $ticket->order_id }}</a>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <a href="{{ route('user.seller.tickets.show', $ticket->id) }}" class="btn btn-sm btn-primary">
                                                Chi tiết
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-muted mb-3" width="48" height="48" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M15 5l0 2"/>
                                    <path d="M15 11l0 2"/>
                                    <path d="M15 17l0 2"/>
                                    <path d="M5 5h14a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-3a2 2 0 0 0 0 -4v-3a2 2 0 0 1 2 -2"/>
                                </svg>
                                <h3 class="text-muted">Không có khiếu nại nào</h3>
                                <p class="text-muted">Khiếu nại từ khách hàng sẽ xuất hiện ở đây</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- ĐƠN HÀNG MỚI -->
    <div class="row mt-4 mb-4">
        <div class="col-12">
            <div class="row g-2 align-items-center mb-3">
                <div class="col">
                    <div class="page-pretitle">ĐƠN HÀNG MỚI</div>
                </div>
                <div class="col-auto">
                    <a href="{{ route('user.seller.order') }}" class="btn btn-sm btn-outline-primary">
                        Xem tất cả
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M9 6l6 6l-6 6"/>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="row g-2">
                @if($latest_orders->count() > 0)
                    <div class="col-12">
                        <div class="card">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead>
                                        <tr>
                                            <th>Mã đơn</th>
                                            <th>Khách hàng</th>
                                            <th>Sản phẩm</th>
                                            <th>Số tiền</th>
                                            <th>Trạng thái</th>
                                            <th>Thời gian</th>
                                            <th class="w-1"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($latest_orders as $order)
                                        <tr>
                                            <td><strong>#{{ $order->id }}</strong></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="avatar avatar-sm me-2" style="background-image: url({{ $order->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($order->user->name) }})"></span>
                                                    <div>
                                                        <div>{{ $order->user->name }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div>{{ Str::limit($order->product->name, 40) }}</div>
                                                <div class="text-muted small">SL: {{ $order->quantity }}</div>
                                            </td>
                                            <td><strong>{{ number_format($order->amount) }} ₫</strong></td>
                                            <td>
                                                {{-- ✅ TẬN DỤNG METHOD CÓ SẴN --}}
                                                <span class="badge bg-{{ $order->status->getColor($order->status) }}">
                                                    {{ $order->status->getDescription($order->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div>{{ $order->created_at->format('d/m/Y') }}</div>
                                                <div class="text-muted small">{{ $order->created_at->format('H:i') }}</div>
                                            </td>
                                            <td>
                                                <a href="{{ route('user.seller.order.show', $order->id) }}" class="btn btn-sm btn-ghost-primary">
                                                    Chi tiết
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-muted mb-3" width="48" height="48" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M4 19a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>
                                    <path d="M15 19a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>
                                    <path d="M17 17h-11v-14h-2"/>
                                    <path d="M6 5l14 1l-1 7h-13"/>
                                </svg>
                                <h3 class="text-muted">Chưa có giao dịch nào</h3>
                                <p class="text-muted">Đơn hàng mới sẽ xuất hiện ở đây</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection