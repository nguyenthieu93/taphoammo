@extends('user.layout')
@section('title', 'Chi tiết đơn hàng #' . $order->id)

@section('body')
<div class="page-body">
    <div class="container-xl">
        <div class="row g-4">
            {{-- Thông tin đơn hàng --}}
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2"/>
                                <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z"/>
                                <path d="M9 12l.01 0"/>
                                <path d="M13 12l2 0"/>
                                <path d="M9 16l.01 0"/>
                                <path d="M13 16l2 0"/>
                            </svg>
                            Đơn hàng #{{ $order->id }}
                        </h3>
                        <div class="card-actions">
                            @if($order->status == \App\Enums\OrderStatusEnum::PROCESSING)
                                <span class="badge bg-azure">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                        <path d="M12 7l0 5l3 3"/>
                                    </svg>
                                    Đang xử lý
                                </span>
                            @elseif($order->status == \App\Enums\OrderStatusEnum::COMPLETED)
                                <span class="badge bg-success">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                        <path d="M9 12l2 2l4 -4"/>
                                    </svg>
                                    Hoàn thành
                                </span>
                            @elseif($order->status == \App\Enums\OrderStatusEnum::CANCELLED)
                                <span class="badge bg-danger">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                        <path d="M10 10l4 4m0 -4l-4 4"/>
                                    </svg>
                                    Đã hủy
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        @include('shared.flash-message')
                        
                        {{-- Thông tin sản phẩm --}}
                        <div class="row mb-4">
                            <div class="col-auto">
                                <img src="{{ asset('storage/' . $order->product->image) }}" 
                                     class="avatar avatar-xl rounded" 
                                     alt="{{ $order->product_name }}">
                            </div>
                            <div class="col">
                                <h3 class="mb-2">{{ $order->product_name }}</h3>
                                <div class="text-muted mb-2">
                                    <span class="badge bg-azure-lt">{{ $order->category_name }}</span>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="text-muted small">Đơn giá</div>
                                        <div class="fw-bold">{{ number_format($order->price, 0, ',', '.') }}đ</div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-muted small">Số lượng</div>
                                        <div class="fw-bold">{{ $order->quantity }}</div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-muted small">Thành tiền</div>
                                        <div class="fw-bold text-primary">{{ number_format($order->amount, 0, ',', '.') }}đ</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if($order->productItems->count() > 0)
                        <div class="mb-4">
                            <h4 class="mb-3">
                                Thông tin tài khoản
                            </h4>
                            
                            <div class="card">
                                <div class="list-group list-group-flush">
                                    @foreach($order->productItems as $index => $item)
                                    <div class="list-group-item">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <span class="badge bg-blue badge-pill">{{ $index + 1 }}</span>
                                            </div>
                                            <div class="col">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-fill">
                                                        {{-- Content đã tự động giải mã nhờ cast 'encrypted' --}}
                                                        {{ $item->content }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <hr>
                        
                        {{-- Thông tin người bán --}}
                        <div class="mb-4">
                            <h4 class="mb-3">Thông tin người bán</h4>
                            <div class="d-flex align-items-center">
                                <span class="avatar avatar-sm me-2" style="background-image: url({{ asset('storage/'. $order->shop->logo) }})">
                                </span>
                                <div class="d-block">
                                    <div class="fw-bold">{{ $order->shop->name ?? 'N/A' }}</div>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Ghi chú --}}
                        @if($order->note)
                        <div class="mb-4">
                            <h4 class="mb-3">Ghi chú</h4>
                            <div class="card bg-light">
                                <div class="card-body">
                                    {{ $order->note }}
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        {{-- Timeline --}}
                        <div class="mb-4">
                            <ul class="timeline">
                                <li class="timeline-item">
                                    <div class="timeline-content">
                                        <div class="fw-bold text-primary">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-shopping-bag-plus">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12.5 21h-3.926a3 3 0 0 1 -2.965 -2.544l-1.255 -8.152a2 2 0 0 1 1.977 -2.304h11.339a2 2 0 0 1 1.977 2.304l-.263 1.708" />
                                                <path d="M16 19h6" /><path d="M19 16v6" /><path d="M9 11v-5a3 3 0 0 1 6 0v5" />
                                            </svg>
                                            Đơn hàng đã được tạo
                                        </div>
                                        <div class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                                    </div>
                                </li>
                                
                                @if($order->status == \App\Enums\OrderStatusEnum::COMPLETED && $order->scan_at)
                                <li class="timeline-item mt-2">
                                    <div class="timeline-content">
                                        <div class="fw-bold text-success">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                                <path d="M9 12l2 2l4 -4"/>
                                            </svg>
                                            Đơn hàng hoàn thành
                                        </div>
                                        <div class="text-muted">{{ \Carbon\Carbon::parse($order->scan_at)->format('d/m/Y H:i') }}</div>
                                    </div>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Sidebar --}}
            <div class="col-lg-4">
                
                {{-- Actions --}}
                @if($order->status == \App\Enums\OrderStatusEnum::PROCESSING)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="alert alert-info mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                                <path d="M12 9h.01"/>
                                <path d="M11 12h1v4h1"/>
                            </svg>
                            <span class="alert-title">Đơn hàng đang xử lý</span>
                            <div>
                                <div class="text-muted">
                                    Đơn hàng sẽ tự động hoàn thành sau 24 giờ hoặc bạn có thể xác nhận ngay nếu không có vấn đề gì.
                                </div>
                            </div>
                        </div>
                        
                        @if(auth()->check() && auth()->id() == $order->user_id)
                        <form id="confirm-order-form-{{ $order->id }}" action="{{ route('user.orders.confirm', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M5 12l5 5l10 -10"/>
                                </svg>
                                Xác nhận đã nhận hàng
                            </button>
                        </form>
                        @endif
                        
                        @if($order->tickets()->where('status', 'pending')->exists())
                        <button type="button" class="btn btn-warning w-100">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-flag-3">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 14h14l-4.5 -4.5l4.5 -4.5h-14v16" />
                            </svg>
                            Đang khiếu nại
                        </button>
                        @else
                        <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#complaintModal">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-flag-3">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 14h14l-4.5 -4.5l4.5 -4.5h-14v16" />
                            </svg>
                            Khiếu nại
                        </button>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Đánh giá --}}
                
                <div class="card mb-3">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Đánh giá đơn hàng</h4>
                        
                        @if($order->review)
                            <div class="alert alert-success mb-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M5 12l5 5l10 -10"/>
                                </svg>
                                Bạn đã đánh giá đơn hàng này
                                <div class="rating-stars mt-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg xmlns="http://www.w3.org/2000/svg" 
                                             width="24" height="24" viewBox="0 0 24 24" 
                                             stroke-width="2" stroke="currentColor" 
                                             {{-- Điền màu nếu $i <= rating --}}
                                             fill="{{ $i <= $order->review->rating ? '#f1c40f' : 'none' }}" 
                                             style="color: {{ $i <= $order->review->rating ? '#f1c40f' : '#ccc' }}">
                                            <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/>
                                        </svg>
                                    @endfor
                                    <span class="text-muted">({{ $order->review->rating }} sao)</span>
                                </div>
                                <p class="mb-0 small text-muted">{{ $order->review->comment }}</p>
                            </div>
                        @else
                            <p class="text-muted mb-3">Hãy chia sẻ trải nghiệm của bạn về đơn hàng này</p>
                            
                            <button type="button" class="btn btn-primary w-100 @if($order->status != \App\Enums\OrderStatusEnum::COMPLETED)reviewed @endif" data-bs-toggle="modal" data-bs-target="#reviewModal" data-order-id="{{ $order->id }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-pencil">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" />
                                    <path d="M13.5 6.5l4 4" />
                                </svg>
                                Đánh giá
                            </button>
                        @endif
                    </div>
                </div>
                {{-- @endif --}}
                
                {{-- Trợ giúp --}}
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Cần trợ giúp?</h4>
                        <div class="text-muted mb-3">
                            Bạn có thể liên hệ cho người bán.
                        </div>
                        {!! $order->shop->contact_html !!}
                        </a>
                    </div>
                </div>

                {{-- Nút quay lại --}}
                <div class="mt-4">
                    <a href="{{ route('user.orders.index') }}" class="btn">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M5 12l14 0"/>
                            <path d="M5 12l6 6"/>
                            <path d="M5 12l6 -6"/>
                        </svg>
                        Quay lại danh sách đơn hàng
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal đánh giá --}}
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Đánh giá đơn hàng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="reviewForm">
                <div class="modal-body">
                    {{-- Đánh giá sao --}}
                    <div class="mb-4 text-center">
                        <label class="form-label fw-bold">Đánh giá của bạn</label>
                        <div class="star-rating d-flex justify-content-center gap-2 mb-2" id="starRating">
                            <svg xmlns="http://www.w3.org/2000/svg" class="star-icon" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" data-value="1">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" class="star-icon" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" data-value="2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" class="star-icon" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" data-value="3">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" class="star-icon" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" data-value="4">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" class="star-icon" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" data-value="5">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/>
                            </svg>
                        </div>
                        <div id="ratingText" class="text-muted small">Chọn số sao</div>
                        <input type="hidden" name="rating" id="ratingInput" required>
                    </div>

                    {{-- Bình luận --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nhận xét của bạn</label>
                        <textarea name="comment" class="form-control" rows="4" placeholder="Chia sẻ trải nghiệm của bạn..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- Modal Khiếu nại --}}
<div class="modal fade" id="complaintModal" tabindex="-1" aria-labelledby="complaintModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="complaintModalLabel">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-flag-3 me-2">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M5 14h14l-4.5 -4.5l4.5 -4.5h-14v16" />
                    </svg>
                    Khiếu nại đơn hàng
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('user.ticket.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                {{-- Hidden inputs --}}
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <input type="hidden" name="category" value="complaint">
                <input type="hidden" name="title" value="Khiếu nại: {{ $order->product_name }}">
                
                <div class="modal-body">
                    {{-- Thông tin đơn hàng --}}
                    <div class="alert alert-info mb-4">
                        <div class="d-flex align-items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                                <path d="M12 9h.01"/>
                                <path d="M11 12h1v4h1"/>
                            </svg>
                            <div>
                                <div class="fw-bold">Thông tin đơn hàng</div>
                                <div class="text-muted small mt-1">
                                    <strong>Mã đơn:</strong> #{{ $order->id }}<br>
                                    <strong>Sản phẩm:</strong> {{ $order->product_name }}<br>
                                    <strong>Người bán:</strong> {{ $order->shop->name ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Nội dung khiếu nại --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Nội dung khiếu nại <span class="text-danger">*</span>
                        </label>
                        <textarea name="content" rows="6" class="form-control @error('content') is-invalid @enderror" 
                                  placeholder="Mô tả chi tiết vấn đề bạn gặp phải với đơn hàng này...&#10;Ví dụ:&#10;- Sản phẩm không hoạt động&#10;- Sai thông tin tài khoản&#10;- Thiếu số lượng&#10;- Khác với mô tả..." required>{{ old('content') }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Vui lòng mô tả rõ ràng để chúng tôi có thể hỗ trợ tốt nhất</small>
                    </div>

                    {{-- Đính kèm hình ảnh bằng chứng --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Hình ảnh bằng chứng
                        </label>
                        <input type="file" name="attachments_file[]" class="form-control @error('attachments_file.*') is-invalid @enderror" 
                               multiple accept="image/*">
                        <small class="text-muted">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                                <path d="M12 9h.01"/>
                                <path d="M11 12h1v4h1"/>
                            </svg>
                            Tối đa 5 ảnh, mỗi ảnh < 2MB. Đính kèm screenshot hoặc ảnh chụp để làm bằng chứng.
                        </small>
                        @error('attachments_file.*')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Lưu ý --}}
                    <div class="alert alert-warning mb-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 9v4"/>
                            <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/>
                            <path d="M12 16h.01"/>
                        </svg>
                        <strong>Lưu ý:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Khiếu nại sẽ được gửi đến bộ phận hỗ trợ và người bán</li>
                            <li>Chúng tôi sẽ xem xét và phản hồi trong vòng 24-48 giờ</li>
                            <li>Vui lòng cung cấp đầy đủ thông tin và bằng chứng</li>
                        </ul>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn" data-bs-dismiss="modal">
                        Hủy
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-send me-2">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M10 14l11 -11"/>
                            <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5"/>
                        </svg>
                        Gửi khiếu nại
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<style>
.star-icon {
    cursor: pointer;
    transition: all 0.2s;
    color: #d1d5db;
}
.star-icon:hover,
.star-icon.active {
    color: #fbbf24;
    fill: #fbbf24;
}
</style>
<script>
$(document).ready(function () {
    $(document).on('click', '.reviewed', function (e) {
        e.preventDefault();
        e.stopPropagation();
        let orderId = $(this).data('order-id');
        let formId = '#confirm-order-form-' + orderId;

        Swal.fire({
            //title: 'Xác nhận đơn hàng',
            text: 'Chỉ có thể đánh giá khi đơn hàng đã hoàn thành. Bạn có muốn xác nhận đã nhận hàng không?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#2fb344',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Xác nhận',
            cancelButtonText: 'Đóng',
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit cái form tương ứng
                if ($(formId).length) {
                    $(formId).submit();
                } else {
                    console.error("Không tìm thấy form: " + formId);
                }
            }
        });
    });

    // Xóa các trigger của Bootstrap để tránh nó tự mở Modal trước khi Swal hiện
    $('.reviewed').each(function() {
        $(this).removeAttr('data-bs-target')
               .removeAttr('data-bs-toggle')
               .attr('href', 'javascript:void(0)');
    });
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const stars = document.querySelectorAll('.star-icon');
        const ratingInput = document.getElementById('ratingInput');
        const ratingText = document.getElementById('ratingText');
        const reviewForm = document.getElementById('reviewForm');
        
        const ratingLabels = {
            1: 'Rất tệ',
            2: 'Tệ',
            3: 'Bình thường',
            4: 'Tốt',
            5: 'Rất tốt'
        };
        
        // Xử lý hover và click sao
        stars.forEach((star, index) => {
            // Hover
            star.addEventListener('mouseenter', function() {
                updateStars(index + 1, false);
            });
            
            // Click
            star.addEventListener('click', function() {
                const value = this.getAttribute('data-value');
                ratingInput.value = value;
                updateStars(value, true);
                ratingText.textContent = ratingLabels[value];
            });
        });
        
        // Reset khi rời chuột khỏi vùng sao
        document.getElementById('starRating').addEventListener('mouseleave', function() {
            const currentValue = ratingInput.value;
            if (currentValue) {
                updateStars(currentValue, true);
            } else {
                stars.forEach(star => star.classList.remove('active'));
            }
        });
        
        function updateStars(value, permanent) {
            stars.forEach((star, index) => {
                if (index < value) {
                    star.classList.add('active');
                } else {
                    star.classList.remove('active');
                }
            });
        }
        
        // Submit form
        reviewForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const rating = ratingInput.value;
            if (!rating) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Vui lòng chọn số sao đánh giá',
                    confirmButtonText: 'Đóng'
                });
                return;
            }
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang gửi...';
            
            try {
                const response = await fetch('/reviews/{{ $order->id }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: formData
                });
                
                // ✅ Lấy response text trước để debug
                const responseText = await response.text();
                console.log('Response status:', response.status);
                console.log('Response text:', responseText);
                
                // ✅ Parse JSON
                let data;
                try {
                    data = JSON.parse(responseText);
                } catch (parseError) {
                    console.error('JSON Parse Error:', parseError);
                    console.error('Response was:', responseText);
                    throw new Error('Server trả về dữ liệu không hợp lệ: ' + responseText.substring(0, 100));
                }
                
                // ✅ Kiểm tra response
                if (response.ok && data.success) {
                    Swal.fire({
                        icon: 'success',
                        //title: 'Đánh giá thành công!',
                        text: 'Cảm ơn bạn đã đánh giá đơn hàng này.',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    // ✅ Hiển thị lỗi từ server
                    console.error('Server error:', data);
                    
                    let errorMessage = data.message || 'Có lỗi xảy ra';
                    
                    // Nếu có errors từ validation
                    if (data.errors) {
                        const errorList = Object.values(data.errors).flat();
                        errorMessage = errorList.join('\n');
                        console.error('Validation errors:', data.errors);
                    }
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        html: errorMessage.replace(/\n/g, '<br>'),
                        confirmButtonText: 'Đóng'
                    });
                    
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            } catch (error) {
                // ✅ DEBUG CHI TIẾT
                console.error('=== ERROR DEBUG ===');
                console.error('Error type:', error.name);
                console.error('Error message:', error.message);
                console.error('Error stack:', error.stack);
                console.error('==================');
                
                // ✅ Hiển thị lỗi cụ thể cho user
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi kết nối!',
                    html: `
                        <p><strong>Loại lỗi:</strong> ${error.name}</p>
                        <p><strong>Chi tiết:</strong> ${error.message}</p>
                        <hr>
                        <small class="text-muted">Vui lòng kiểm tra console để biết thêm chi tiết</small>
                    `,
                    confirmButtonText: 'Đóng',
                    width: 600
                });
                
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    });
    </script>
@endpush
@endsection