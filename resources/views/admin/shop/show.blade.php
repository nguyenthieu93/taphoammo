@extends('admin.layout')
@section('title', 'Chi tiết Shop #' . $shop->id)

@section('body')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">Chi tiết Shop: {{ $shop->name }}</h2>
                <div class="text-muted mt-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                        <path d="M12 7l0 5l3 3"/>
                    </svg>
                    Tạo lúc: {{ $shop->created_at->format('d/m/Y H:i:s') }}
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="{{ route('admin.shop.index') }}" class="btn btn-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M5 12l14 0"/><path d="M5 12l6 6"/><path d="M5 12l6 -6"/>
                    </svg>
                    Quay lại
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <!-- Cột trái -->
            <div class="col-lg-8">
                <!-- Thông tin Shop -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Thông tin Shop</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center mb-3">
                                @if($shop->logo)
                                    <img src="{{ asset('storage/' . $shop->logo) }}" 
                                         alt="{{ $shop->name }}" 
                                         class="rounded"
                                         style="width: 120px; height: 120px; object-fit: cover;">
                                @else
                                    <div class="avatar avatar-xl">
                                        {{ strtoupper(substr($shop->name, 0, 2)) }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-9">
                                <div class="mb-3">
                                    <div class="text-muted small mb-1">Tên Shop</div>
                                    <div class="fw-bold fs-3">{{ $shop->name }}</div>
                                </div>
                                <div class="mb-3">
                                    <div class="text-muted small mb-1">Slug</div>
                                    <div><code>{{ $shop->slug }}</code></div>
                                </div>
                                <div class="mb-3">
                                    <div class="text-muted small mb-1">Mô tả</div>
                                    <div>{{ $shop->description ?: 'Chưa có mô tả' }}</div>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="text-muted small mb-1">Trạng thái</div>
                                <div>{!! $shop->status_html !!}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="text-muted small mb-1">ID Shop</div>
                                <div class="fw-bold">#{{ $shop->id }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Thống kê -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Thống kê</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center mb-3">
                                <div class="h1 mb-0 text-primary">{{ $stats['total_products'] }}</div>
                                <div class="text-muted small">Sản phẩm</div>
                            </div>
                            <div class="col-md-3 text-center mb-3">
                                <div class="h1 mb-0 text-success">{{ $stats['total_orders'] }}</div>
                                <div class="text-muted small">Đơn hàng</div>
                            </div>
                            <div class="col-md-3 text-center mb-3">
                                <div class="h1 mb-0 text-info">{{ number_format($stats['total_revenue'], 0, ',', '.') }}₫</div>
                                <div class="text-muted small">Doanh thu</div>
                            </div>
                            <div class="col-md-3 text-center mb-3">
                                <div class="h1 mb-0 text-yellow">{{ number_format($stats['avg_rating'], 1) }}⭐</div>
                                <div class="text-muted small">{{ $stats['total_reviews'] }} đánh giá</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sản phẩm gần đây -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Sản phẩm gần đây ({{ $shop->products->count() }} / {{ $stats['total_products'] }})</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Giá</th>
                                    <th>Tồn kho</th>
                                    <th>Đã bán</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($shop->products as $product)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($product->image)
                                                    <span class="avatar avatar-sm me-2" 
                                                          style="background-image: url({{ asset('storage/' . $product->image) }})">
                                                    </span>
                                                @endif
                                                <div>{{ $product->name }}</div>
                                            </div>
                                        </td>
                                        <td>{{ number_format($product->price, 0, ',', '.') }}₫</td>
                                        <td>
                                            <span class="badge {{ $product->stock > 10 ? 'bg-success' : ($product->stock > 0 ? 'bg-warning' : 'bg-danger') }}">
                                                {{ $product->stock }}
                                            </span>
                                        </td>
                                        <td>{{ $product->sold ?? 0 }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Chưa có sản phẩm</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Đơn hàng gần đây -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Đơn hàng gần đây ({{ $shop->orders->count() }} / {{ $stats['total_orders'] }})</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Mã ĐH</th>
                                    <th>Khách hàng</th>
                                    <th>Sản phẩm</th>
                                    <th>Tổng tiền</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($shop->orders as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.orders.show', $order->id) }}">
                                                #{{ $order->id }}
                                            </a>
                                        </td>
                                        <td>{!! $order->buyer->href !!}</td>
                                        <td>{{ Str::limit($order->product_name, 30) }}</td>
                                        <td>{{ number_format($order->amount, 0, ',', '.') }}₫</td>
                                        <td>
                                            <span class="badge bg-{{ $order->status_color }}">
                                                {{ $order->status_text }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Chưa có đơn hàng</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Đánh giá gần đây -->
                @if($shop->reviews->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Đánh giá gần đây ({{ $shop->reviews->count() }} / {{ $stats['total_reviews'] }})</h3>
                    </div>
                    <div class="card-body">
                        @foreach($shop->reviews as $review)
                            <div class="d-flex mb-3 pb-3 border-bottom">
                                <span class="avatar avatar-md me-3" style="background-image: url({{ $review->reviewer->avatar }})"></span>
                                <div class="flex-fill">
                                    <div class="d-flex justify-content-between mb-2">
                                        <div>
                                            <strong>{!! $review->reviewer->href !!}</strong>
                                            <div class="text-muted small">{{ $review->created_at->diffForHumans() }}</div>
                                        </div>
                                        <div>
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if($i <= $review->rating)
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-filled text-yellow" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M8.243 7.34l-6.38 .925l-.113 .023a1 1 0 0 0 -.44 1.684l4.622 4.499l-1.09 6.355l-.013 .11a1 1 0 0 0 1.464 .944l5.706 -3l5.693 3l.1 .046a1 1 0 0 0 1.352 -1.1l-1.091 -6.355l4.624 -4.5l.078 -.085a1 1 0 0 0 -.633 -1.62l-6.38 -.926l-2.852 -5.78a1 1 0 0 0 -1.794 0l-2.853 5.78z"/>
                                                    </svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/>
                                                    </svg>
                                                @endif
                                            @endfor
                                        </div>
                                    </div>
                                    @if($review->comment)
                                        <div class="text-muted">{{ $review->comment }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Cột phải -->
            <div class="col-lg-4">
                <!-- Chủ Shop -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Chủ Shop</h3>
                    </div>
                    <div class="card-body text-center">
                        <span class="avatar avatar-xl mb-3" style="background-image: url({{ $shop->user->avatar }})"></span>
                        <h3 class="m-0 mb-1">{!! $shop->user->href !!}</h3>
                        <div class="text-muted">{{ $shop->user->email }}</div>
                        <div class="mt-3">
                            <div class="row">
                                <div class="col">
                                    <div class="text-muted small">Trạng thái</div>
                                    <div>{!! $shop->user->status_html !!}</div>
                                </div>
                                <div class="col">
                                    <div class="text-muted small">Tham gia</div>
                                    <div class="fw-bold">{{ $shop->user->created_at->format('d/m/Y') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Liên hệ -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Thông tin liên hệ</h3>
                    </div>
                    <div class="card-body">
                        {!! $shop->contact_html !!}
                    </div>
                </div>

                <!-- Đánh giá chi tiết -->
                @if($shop->rating_count > 0)
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Phân tích đánh giá</h3>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <div class="h1 mb-0">{{ number_format($shop->rating_avg, 1) }}</div>
                            <div class="text-muted">{{ $shop->rating_count }} đánh giá</div>
                        </div>
                        
                        @php
                            $percentages = $shop->ratingPercentage();
                        @endphp
                        
                        @foreach([5, 4, 3, 2, 1] as $star)
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-2" style="width: 60px;">{{ $star }} sao</div>
                                <div class="progress flex-fill" style="height: 8px;">
                                    <div class="progress-bar bg-yellow" 
                                         style="width: {{ $percentages[$star] }}%">
                                    </div>
                                </div>
                                <div class="ms-2 small text-muted" style="width: 50px;">{{ $percentages[$star] }}%</div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Quản lý trạng thái -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Quản lý Shop</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.shop.update-status', $shop->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Thay đổi trạng thái</label>
                                <select name="status" class="form-select">
                                    <option value="{{ \App\Models\Shop::STATUS_ACTIVE }}" 
                                        {{ $shop->status == \App\Models\Shop::STATUS_ACTIVE ? 'selected' : '' }}>
                                        Hoạt động
                                    </option>
                                    <option value="{{ \App\Models\Shop::STATUS_INACTIVE }}" 
                                        {{ $shop->status == \App\Models\Shop::STATUS_INACTIVE ? 'selected' : '' }}>
                                        Chưa kích hoạt
                                    </option>
                                    <option value="{{ \App\Models\Shop::STATUS_BANNED }}" 
                                        {{ $shop->status == \App\Models\Shop::STATUS_BANNED ? 'selected' : '' }}>
                                        Khóa Shop
                                    </option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                Cập nhật trạng thái
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection