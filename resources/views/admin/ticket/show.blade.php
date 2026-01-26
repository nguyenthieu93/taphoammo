@extends('admin.layout')
@section('title', 'Ticket #'.$ticket->id)
@section('body')
<div class="container-xl mt-3">
    <div class="page-header d-print-none">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Quản lý khiếu nại</div>
                <h2 class="page-title">Ticket #{{ $ticket->id }}</h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M9 11l-4 4l4 4m-4 -4h11a4 4 0 0 0 0 -8h-1" />
                        </svg>
                        Quay lại danh sách
                    </a>
                    
                    @if($ticket->status === 'cancel')
                        <form action="{{ route('admin.tickets.reopen', $ticket) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M5 13l4 0"/>
                                    <path d="M19 13l-4 0"/>
                                    <path d="M14 16l-4 0"/>
                                    <path d="M10 16l0 3"/>
                                    <path d="M14 16l0 3"/>
                                    <path d="M12 5m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>
                                    <path d="M10 7l-1 5h6l-1 -5"/>
                                </svg>
                                Mở lại ticket
                            </button>
                        </form>
                    @else
                        <form id="close-ticket-form" action="{{ route('admin.tickets.close', $ticket) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="button" class="btn btn-danger close-ticket-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                    <path d="M9 9l6 6"/>
                                    <path d="M15 9l-6 6"/>
                                </svg>
                                Đóng ticket
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 12l5 5l10 -10"/>
            </svg>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mt-3">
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

    <div class="row row-cards mt-3">
        <!-- Cột trái - Thông tin ticket -->
        <div class="col-lg-8">
            <!-- Thông tin ticket -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M15 5l0 2"/>
                            <path d="M15 11l0 2"/>
                            <path d="M15 17l0 2"/>
                            <path d="M5 5h14a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-3a2 2 0 0 0 0 -4v-3a2 2 0 0 1 2 -2"/>
                        </svg>
                        Chi tiết khiếu nại
                    </h3>
                    <div class="card-actions">
                        @if($ticket->status == 'pending')
                            <span class="badge bg-warning">{{ $ticket->status_name }}</span>
                        @elseif($ticket->status == 'completed')
                            <span class="badge bg-success">{{ $ticket->status_name }}</span>
                        @elseif($ticket->status == 'cancel')
                            <span class="badge bg-secondary">{{ $ticket->status_name }}</span>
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
                        <div class="mb-0">
                            <strong>Đơn hàng liên quan:</strong>
                            <a href="{{ route('admin.orders.show', $ticket->order_id) }}" class="ms-2">
                                #{{ $ticket->order_id }} - {{ $ticket->order->product_name }}
                            </a>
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
                                                <span class="badge bg-red ms-1">Bạn</span>
                                            @elseif($reply['user_type'] == 'seller')
                                                <span class="badge bg-green ms-1">Seller</span>
                                            @else
                                                <span class="badge bg-blue ms-1">Khách hàng</span>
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
                            <p class="empty-subtitle text-muted">Hãy là người đầu tiên phản hồi ticket này</p>
                        </div>
                    @endif

                    <hr>

                    <!-- Form trả lời -->
                    @if($ticket->status != 'cancel')
                        <form action="{{ route('admin.tickets.reply', $ticket) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Gửi phản hồi với vai trò Admin:</label>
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

                                @if($ticket->escalated)
                                    <button type="button" class="btn btn-success resolve-escalation-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M5 12l5 5l10 -10"/>
                                        </svg>
                                        Đánh dấu đã giải quyết
                                    </button>
                                @endif
                            </div>
                        </form>
                    @else
                        <div class="alert alert-warning mb-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 9v4"/>
                                <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/>
                                <path d="M12 16h.01"/>
                            </svg>
                            Ticket đã đóng. Mở lại ticket để tiếp tục trao đổi.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Cột phải - Thông tin bổ sung -->
        <div class="col-lg-4">
            <!-- Thông tin khách hàng -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Thông tin khách hàng</h3>
                </div>
                <div class="card-body">
                    @if($ticket->user)
                        <div class="d-flex align-items-center mb-3">
                            <span class="avatar avatar-sm me-3" style="background-image: url({{ $ticket->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($ticket->user->name) }})"></span>
                            <div>
                                <div class="fw-bold">{{ $ticket->user->name }}</div>
                                <div class="text-muted small">{{ $ticket->user->email }}</div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-6">
                                <div class="text-muted small">Tổng đơn hàng</div>
                                <div class="fw-bold">{{ $ticket->user->orders->count() }}</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted small">Khách từ</div>
                                <div class="fw-bold">{{ $ticket->user->created_at->format('d/m/Y') }}</div>
                            </div>
                        </div>
                    @else
                        <p class="text-muted">Không có thông tin user</p>
                    @endif
                </div>
            </div>

            <!-- Thông tin escalation -->
            @if($ticket->escalated)
                <div class="card mb-3 border-danger">
                    <div class="card-header bg-danger-lt">
                        <h3 class="card-title text-danger">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 9v4"/>
                                <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/>
                                <path d="M12 16h.01"/>
                            </svg>
                            Yêu cầu hỗ trợ
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <span class="text-muted">Người yêu cầu:</span>
                            <strong>{{ $ticket->escalatedBy->name ?? 'N/A' }}</strong>
                        </div>
                        <div class="mb-3">
                            <span class="text-muted">Thời gian:</span>
                            <strong>{{ $ticket->escalated_at ? $ticket->escalated_at->format('d/m/Y H:i') : 'N/A' }}</strong>
                        </div>
                        <form action="{{ route('admin.tickets.resolve-escalation', $ticket) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M5 12l5 5l10 -10"/>
                                </svg>
                                Đánh dấu đã xử lý
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Thay đổi trạng thái nhanh -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Quản lý trạng thái</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.tickets.update-status', $ticket) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Trạng thái hiện tại</label>
                            <select name="status" class="form-select">
                                @foreach(\App\Models\Ticket::getStatuses() as $key => $status)
                                    <option value="{{ $key }}" {{ $ticket->status == $key ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 12l5 5l10 -10"/>
                            </svg>
                            Cập nhật trạng thái
                        </button>
                    </form>
                </div>
            </div>

            <!-- Hướng dẫn Admin -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Hướng dẫn xử lý</h3>
                </div>
                <div class="card-body">
                    <ol class="list ps-3 mb-0">
                        <li class="mb-2">Đọc kỹ toàn bộ cuộc trao đổi</li>
                        <li class="mb-2">Kiểm tra thông tin đơn hàng và khách hàng</li>
                        <li class="mb-2">Đưa ra giải pháp công bằng cho cả hai bên</li>
                        <li class="mb-2">Nếu có yêu cầu hỗ trợ, ưu tiên xử lý</li>
                        <li class="mb-0">Cập nhật trạng thái sau khi giải quyết</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Auto scroll to bottom of replies
document.addEventListener('DOMContentLoaded', function() {
    const repliesContainer = document.querySelector('.replies-container');
    if (repliesContainer) {
        repliesContainer.scrollTop = repliesContainer.scrollHeight;
    }
});

// Close ticket
$(document).ready(function() {
    $('.close-ticket-btn').on('click', function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: 'Đóng ticket này?',
            text: 'Ticket sẽ được đánh dấu là đã đóng',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d63939',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Xác nhận đóng',
            cancelButtonText: 'Hủy',
        }).then((result) => {
            if (result.isConfirmed) {
                $('#close-ticket-form').submit();
            }
        });
    });

    // Resolve escalation
    $('.resolve-escalation-btn').on('click', function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: 'Đánh dấu đã giải quyết?',
            text: 'Yêu cầu hỗ trợ sẽ được gỡ bỏ',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2fb344',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Xác nhận',
            cancelButtonText: 'Hủy',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.tickets.resolve-escalation", $ticket) }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Thành công!',
                            text: 'Đã đánh dấu đã giải quyết',
                            confirmButtonColor: '#2fb344'
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Lỗi!',
                            text: xhr.responseJSON?.message || 'Có lỗi xảy ra',
                            confirmButtonColor: '#d63939'
                        });
                    }
                });
            }
        });
    });
});
</script>
@endpush
@endsection