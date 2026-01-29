@extends('admin.layout')
@section('title', 'Chi tiết Ticket #' . $ticket->id)

@section('body')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M15 5l0 2"/>
                        <path d="M15 11l0 2"/>
                        <path d="M15 17l0 2"/>
                        <path d="M5 5h14a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-3a2 2 0 0 0 0 -4v-3a2 2 0 0 1 2 -2"/>
                    </svg>
                    Ticket #{{ $ticket->id }}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary">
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
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10"/>
                </svg>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                    <path d="M12 9v4"/>
                    <path d="M12 16v.01"/>
                </svg>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Cảnh báo escalated -->
        @if($ticket->escalated)
        <div class="alert alert-danger alert-important mb-3">
            <div class="d-flex">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 9v4"/>
                        <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/>
                        <path d="M12 16h.01"/>
                    </svg>
                </div>
                <div>
                    <h4 class="alert-title">Ticket yêu cầu hỗ trợ</h4>
                    <div class="text-muted">
                        Ticket này đã được yêu cầu Admin hỗ trợ
                        @if($ticket->escalatedBy)
                            bởi <strong>{!! $ticket->escalatedBy->href !!}</strong>
                        @endif
                        vào lúc {{ $ticket->escalated_at->format('d/m/Y H:i') }}
                    </div>
                </div>
            </div>
        </div>
        @endif

        <div class="row">
            <!-- Cột trái -->
            <div class="col-lg-8">
                <!-- Thông tin ticket -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Chi tiết khiếu nại</h3>
                        <div class="card-actions">
                            @if($ticket->status == 'pending')
                                <span class="badge bg-warning">{{ $ticket->status_name }}</span>
                            @elseif($ticket->status == 'completed')
                                <span class="badge bg-success">{{ $ticket->status_name }}</span>
                            @elseif($ticket->status == 'cancel')
                                <span class="badge bg-danger">{{ $ticket->status_name }}</span>
                            @else
                                <span class="badge bg-info">{{ $ticket->status_name }}</span>
                            @endif

                            @if($ticket->escalated)
                                <span class="badge bg-danger ms-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 9v4"/>
                                        <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/>
                                        <path d="M12 16h.01"/>
                                    </svg>
                                    Yêu cầu hỗ trợ
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-2">
                                    <span class="text-muted">Danh mục:</span>
                                    <span class="badge bg-azure-lt ms-2">{{ $ticket->category_name }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 text-end">
                                <small class="text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                        <path d="M12 7v5l3 3"/>
                                    </svg>
                                    {{ $ticket->created_at->format('d/m/Y H:i') }}
                                </small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <h3 class="mb-3">{{ $ticket->title }}</h3>
                            <div class="text-secondary" style="white-space: pre-wrap;">{{ $ticket->content }}</div>
                        </div>

                        @if($ticket->attachments_file && count($ticket->attachments_file) > 0)
                            <div class="mb-3">
                                <strong class="mb-2 d-block">Hình ảnh đính kèm:</strong>
                                <div class="row g-2">
                                    @foreach($ticket->attachments_file as $file)
                                        <div class="col-md-3 col-sm-4 col-6">
                                            <a href="{{ Storage::url($file) }}" data-fslightbox="gallery">
                                                <img src="{{ Storage::url($file) }}" class="img-fluid rounded border" alt="Attachment">
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($ticket->order)
                            <hr>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <strong>Đơn hàng liên quan:</strong>
                                    <a href="{{ route('admin.orders.show', $ticket->order_id) }}" class="ms-2">
                                        #{{ $ticket->order_id }}
                                    </a>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Sản phẩm:</strong>
                                    <span class="ms-2">{{ $ticket->order->product_name }}</span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Người mua:</strong>
                                    <span class="ms-2">{!! $ticket->order->buyer->href !!}</span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Người bán:</strong>
                                    <span class="ms-2">{!! $ticket->order->seller->href !!}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Lịch sử trao đổi -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M8 9h8"/>
                                <path d="M8 13h6"/>
                                <path d="M18 4a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-5l-5 3v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12z"/>
                            </svg>
                            Lịch sử trao đổi
                            @if($ticket->hasReplies())
                                <span class="badge bg-blue ms-2">{{ count($ticket->replies) }}</span>
                            @endif
                        </h3>
                    </div>
                    <div class="card-body">
                        @if($ticket->hasReplies())
                            <div class="replies-container" style="max-height: 500px; overflow-y: auto;">
                                @foreach($ticket->replies_with_user as $reply)
                                <div class="mb-3 d-flex {{ $reply['user_type'] == 'admin' ? 'justify-content-end' : 'justify-content-start' }}">
                                    <div class="p-3 rounded border {{ $reply['user_type'] == 'admin' ? 'bg-red-lt' : ($reply['user_type'] == 'seller' ? 'bg-green-lt' : 'bg-blue-lt') }}" 
                                         style="max-width: 75%;">
                                        <div class="mb-2">
                                            <strong>
                                                @if($reply['user_type'] == 'admin')
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-red" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3"/>
                                                        <path d="M9 12l2 2l4 -4"/>
                                                    </svg>
                                                @elseif($reply['user_type'] == 'seller')
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-green" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M3 21l18 0"/>
                                                        <path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/>
                                                        <path d="M5 21l0 -10.15"/>
                                                        <path d="M19 21l0 -10.15"/>
                                                        <path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/>
                                                    </svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-blue" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/>
                                                        <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                                                    </svg>
                                                @endif
                                                {{ $reply['user_name'] }}
                                            </strong>
                                            @if($reply['user_type'] == 'admin')
                                                <span class="badge bg-red ms-1">Admin</span>
                                            @elseif($reply['user_type'] == 'seller')
                                                <span class="badge bg-green ms-1">Seller</span>
                                            @else
                                                <span class="badge bg-blue ms-1">Buyer</span>
                                            @endif
                                        </div>
                                        <p class="mb-2" style="white-space: pre-wrap;">{{ $reply['content'] }}</p>
                                        <small class="text-muted" style="font-size: 0.75rem;">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                                <path d="M12 7v5l3 3"/>
                                            </svg>
                                            {{ $reply['created_at']->format('d/m/Y H:i') }}
                                        </small>
                                    </div>
                                </div>
                            @endforeach
                            </div>
                        @else
                            <div class="empty">
                                <div class="empty-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 9h8"/>
                                        <path d="M8 13h6"/>
                                        <path d="M18 4a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-5l-5 3v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12z"/>
                                    </svg>
                                </div>
                                <p class="empty-title">Chưa có phản hồi nào</p>
                            </div>
                        @endif

                        <hr>

                        <!-- Form trả lời -->
                        @if($ticket->status != 'cancel')
                            <form action="{{ route('admin.tickets.reply', $ticket) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Gửi phản hồi (Admin):</label>
                                    <textarea name="content" rows="4" class="form-control @error('content') is-invalid @enderror" 
                                              placeholder="Nhập nội dung phản hồi..." required>{{ old('content') }}</textarea>
                                    @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="d-flex justify-content-between">
                                    <button type="submit" class="btn btn-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M10 14l11 -11"/>
                                            <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5"/>
                                        </svg>
                                        Gửi phản hồi
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="alert alert-warning mb-0">
                                Ticket đã đóng, không thể trả lời thêm.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Cột phải -->
            <div class="col-lg-4">
                <!-- Thông tin người khiếu nại -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Người khiếu nại</h3>
                    </div>
                    <div class="card-body text-center">
                        <span class="avatar avatar-xl mb-3" style="background-image: url({{ $ticket->user->avatar }})"></span>
                        <h3 class="m-0 mb-1">{!! $ticket->user->href !!}</h3>
                        <div class="text-muted">{{ $ticket->user->email }}</div>
                        <div class="mt-3">
                            <div class="row">
                                <div class="col">
                                    <div class="text-muted small">Tổng đơn</div>
                                    <div class="h3">{{ $ticket->user->orders->count() }}</div>
                                </div>
                                <div class="col">
                                    <div class="text-muted small">Trạng thái</div>
                                    <div>{!! $ticket->user->status_html !!}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Phán quyết -->
                @if($ticket->status == 'pending')
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Phán quyết</h3>
                    </div>
                    <div class="card-body">
                        <form id="close-ticket-form" action="{{ route('admin.tickets.close', $ticket) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="button" class="btn btn-danger w-100 mb-2 btn-close-ticket">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M5 12l5 5l10 -10"/>
                                </svg>
                                Đóng ticket
                            </button>
                        </form>
                        @if($ticket->order)
                        <p class="text-muted small mb-3">Đơn hàng hoàn thành, tiền cộng cho người bán</p>
                        <form id="refund-ticket-form" action="" method="POST">
                            @csrf
                            <button type="button" class="btn btn-success w-100 mb-2 btn-refund-ticket">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M9 11l-4 4l4 4m-4 -4h11a4 4 0 0 0 0 -8h-1"/>
                                </svg>
                                Chấp nhận khiếu nại
                            </button>
                        </form>
                        <p class="text-muted small mb-0">Tiền sẽ được hoàn lại cho người mua</p>
                        @endif
                    </div>
                </div>
                @endif


            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Auto scroll to bottom
document.addEventListener('DOMContentLoaded', function() {
    const repliesContainer = document.querySelector('.replies-container');
    if (repliesContainer) {
        repliesContainer.scrollTop = repliesContainer.scrollHeight;
    }
});

$(document).ready(function() {
    // Đóng ticket (Seller thắng)
    $('.btn-close-ticket').click(function() {
        Swal.fire({
            title: 'Xác nhận đóng ticket',
            html: `
                <p>Bạn xác nhận đóng ticket này?</p>
                <div class="alert alert-info">
                    <strong>Kết quả:</strong>
                    <ul class="mb-0 text-start">
                        <li>Seller thắng khiếu nại</li>
                        <li>Đơn hàng sẽ được đánh dấu hoàn thành</li>
                        <li>Không hoàn tiền</li>
                    </ul>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2fb344',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Xác nhận',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#close-ticket-form').submit();
            }
        });
    });

    // Chấp nhận khiếu nại (Buyer thắng)
    $('.btn-refund-ticket').click(function() {
        Swal.fire({
            title: 'Xác nhận chấp nhận khiếu nại',
            html: `
                <p>Bạn xác nhận chấp nhận khiếu nại này?</p>
                <div class="alert alert-warning">
                    <strong>Kết quả:</strong>
                    <ul class="mb-0 text-start">
                        <li>Buyer thắng khiếu nại</li>
                        <li>Tiền sẽ được hoàn lại cho Buyer</li>
                        <li>Kho hàng và số lượt bán được cập nhật</li>
                        <li>Hành động không thể hoàn tác</li>
                    </ul>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d63939',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Xác nhận hoàn tiền',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#refund-ticket-form').submit();
            }
        });
    });
});
</script>
@endpush
@endsection