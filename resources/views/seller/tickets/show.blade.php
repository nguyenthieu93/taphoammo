@extends('seller.layout')
@section('title', 'Ticket #'.$ticket->id)
@section('body')
@php
    $createdAt = $ticket->created_at;
    $deadline = $createdAt->copy()->addHours(24);
    $now = now();
    $hoursLeft = $now->diffInHours($deadline, false);
    $minutesLeft = $now->diffInMinutes($deadline, false) % 60;
    
    // Xác định mức độ cấp bách
    $isUrgent = $hoursLeft < 6;
    $isCritical = $hoursLeft < 2;
@endphp
<div class="container-xl mt-3">
    <div class="page-header d-print-none">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    Ticket #{{ $ticket->id }}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                @if($ticket->status !== 'cancel')
                    <form id="cancel-ticket-{{ $ticket->id }}" action="{{ route('user.ticket.cancel', $ticket) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-danger cancel-ticket" data-ticket-id="{{ $ticket->id }}">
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
            
                @if($ticket->escalated)
                    <span class="badge bg-danger fs-5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 9v4"/>
                            <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/>
                            <path d="M12 16h.01"/>
                        </svg>
                        Đang chờ Admin
                    </span>
                @endif
            </div>
        </div>
    </div>
    {{-- Include flash messages --}}
    @include('shared.flash-message')
    @if($ticket->status === 'pending' && $ticket->order)
        <div class="alert {{ $isCritical ? 'alert-danger' : ($isUrgent ? 'alert-warning' : 'alert-info') }} alert-dismissible fade show mt-3">
            <div class="d-flex align-items-start">
                <div class="flex-fill">
                    <h4 class="alert-title mb-2">
                        @if($isCritical)
                            ⚠️ Khẩn cấp: Thời hạn xử lý sắp hết!
                        @elseif($isUrgent)
                            ⏰ Lưu ý: Còn ít thời gian xử lý
                        @else
                            📢 Thông báo thời hạn xử lý
                        @endif
                    </h4>
                    <p class="mb-2">
                        <strong>Thời gian còn lại: 
                            @if($hoursLeft > 0)
                                <span class="countdown-display text-{{ $isCritical ? 'danger' : ($isUrgent ? 'warning' : 'primary') }}">
                                    {{ $hoursLeft }} giờ {{ $minutesLeft }} phút
                                </span>
                            @elseif($minutesLeft > 0)
                                <span class="countdown-display text-danger">{{ $minutesLeft }} phút</span>
                            @else
                                <span class="text-danger">Đã hết hạn</span>
                            @endif
                        </strong>
                    </p>
                    <p class="mb-0">
                        Nếu bạn không thao tác <strong>"Chấp nhận khiếu nại"</strong> hoặc <strong>"Yêu cầu Admin hỗ trợ"</strong> trong 24h kể từ khi khiếu nại được tạo 
                        <small class="text-muted">({{ $createdAt->format('d/m/Y H:i') }})</small>, 
                        hệ thống sẽ <strong class="text-danger">tự động hoàn tiền</strong> cho người mua.
                    </p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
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
                                Đang chờ Admin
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
                            <a href="{{ route('user.seller.order.show', $ticket->order_id) }}" class="ms-2">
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
                            <div class="mb-3 d-flex {{ $reply['user_type'] == 'seller' ? 'justify-content-end' : 'justify-content-start' }}">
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
                                            <span class="badge bg-green ms-1">Shop của bạn</span>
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
                            <p class="empty-subtitle text-muted">Hãy trả lời khiếu nại của khách hàng</p>
                        </div>
                    @endif

                    <hr>

                    <!-- Form trả lời -->
                    @if($ticket->status != 'cancel')
                        <form action="{{ route('user.seller.tickets.reply', $ticket) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Gửi phản hồi:</label>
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

                                <div class="d-flex gap-2">
                                @if($ticket->order && $ticket->status === 'pending')
                                    <!-- ✅ NÚT CHẤP NHẬN KHIẾU NẠI -->
                                    <button type="button" class="btn btn-success btn-accept-complaint" data-ticket-id="{{ $ticket->id }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M5 12l5 5l10 -10"/>
                                        </svg>
                                        Chấp nhận khiếu nại
                                    </button>
                                @endif

                                @if(!$ticket->escalated)
                                    <button type="button" class="btn btn-outline-danger btn-escalate" data-ticket-id="{{ $ticket->id }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M12 9v4"/>
                                            <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/>
                                            <path d="M12 16h.01"/>
                                        </svg>
                                        Yêu cầu Admin hỗ trợ
                                    </button>
                                @endif
                                </div>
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
                            Ticket đã đóng, không thể trả lời thêm.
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
                    <div class="d-flex align-items-center mb-3">
                        <span class="avatar avatar-sm me-3" style="background-image: url({{ $ticket->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($ticket->user->name) }})"></span>
                        <div>
                            <div class="fw-bold">{{ $ticket->user->name }}</div>
                            {{-- <div class="text-muted small">{{ $ticket->user->email }}</div> --}}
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
                </div>
            </div>

            <!-- Hướng dẫn -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Hướng dẫn xử lý</h3>
                </div>
                <div class="card-body">
                    <ol class="list ps-3 mb-0">
                        <li class="mb-2">Đọc kỹ nội dung khiếu nại của khách hàng.</li>
                        <li class="mb-2">Kiểm tra thông tin đơn hàng liên quan.</li>
                        <li class="mb-2">Trả lời lịch sự, chuyên nghiệp.</li>
                        <li class="mb-2">Đưa ra phương án giải quyết phù hợp.</li>
                        <li class="mb-2">Nếu khiếu nại hợp lý, hãy bấm Chấp nhận khiếu nại.</li>
                        <li class="mb-2">Nếu không giải quyết được, yêu cầu Admin hỗ trợ.</li>
                        <li class="mb-0">Người tạo ticket mới có quyền đóng ticket.</li>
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

// Cancel ticket
$(document).ready(function () {
    $(document).on('click', '.cancel-ticket', function (e) {
        e.preventDefault();
        e.stopPropagation();
        let ticketId = $(this).data('ticket-id');
        let formId = '#cancel-ticket-' + ticketId;

        Swal.fire({
            text: 'Bạn muốn đóng ticket này?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#2fb344',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Xác nhận',
            cancelButtonText: 'Hủy',
        }).then((result) => {
            if (result.isConfirmed) {
                if ($(formId).length) {
                    $(formId).submit();
                } else {
                    console.error("Không tìm thấy form: " + formId);
                }
            }
        });
    });
    
    // Escalate ticket
    $('.btn-escalate').on('click', function(e) {
        e.preventDefault();
        
        let ticketId = $(this).data('ticket-id');
        let button = $(this);
        
        Swal.fire({
            title: 'Yêu cầu Admin hỗ trợ?',
            text: 'Ticket sẽ được chuyển lên Admin để xử lý',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d63939',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Xác nhận',
            cancelButtonText: 'Hủy',
        }).then((result) => {
            if (result.isConfirmed) {
                button.prop('disabled', true);
                button.html('<span class="spinner-border spinner-border-sm me-1"></span>Đang gửi...');
                
                $.ajax({
                    url: '{{ route("user.ticket.escalate", $ticket) }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Thành công!',
                            text: 'Đã gửi yêu cầu hỗ trợ đến Admin',
                            confirmButtonColor: '#2fb344'
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        button.prop('disabled', false);
                        button.html('<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v4"/><path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/><path d="M12 16h.01"/></svg> Yêu cầu Admin hỗ trợ');
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Lỗi!',
                            text: xhr.responseJSON?.message || 'Có lỗi xảy ra, vui lòng thử lại',
                            confirmButtonColor: '#d63939'
                        });
                    }
                });
            }
        });
    });
});
// ✅ Chấp nhận khiếu nại
$(document).ready(function() {
    $('.btn-accept-complaint').on('click', function(e) {
        e.preventDefault();
        
        let ticketId = $(this).data('ticket-id');
        let button = $(this);
        
        Swal.fire({
            title: 'Chấp nhận khiếu nại?',
            html: `
                <p class="mb-2">Bạn xác nhận chấp nhận khiếu nại này?</p>
                <div class="alert alert-warning">
                    <strong>Lưu ý:</strong>
                    <ul class="mb-0 text-start">
                        <li>Tiền sẽ được hoàn lại cho khách hàng</li>
                        <li>Số lượt bán và kho hàng sẽ được cập nhật</li>
                        <li>Hành động này không thể hoàn tác</li>
                    </ul>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#2fb344',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Xác nhận chấp nhận',
            cancelButtonText: 'Hủy',
        }).then((result) => {
            if (result.isConfirmed) {
                button.prop('disabled', true);
                button.html('<span class="spinner-border spinner-border-sm me-1"></span>Đang xử lý...');
                
                // Tạo form và submit
                let form = $('<form>', {
                    'method': 'POST',
                    'action': '{{ route("user.seller.tickets.completed", ":id") }}'.replace(':id', ticketId)
                });
                
                form.append('{{ csrf_field() }}');
                form.appendTo('body').submit();
            }
        });
    });
});
</script>
@endpush
@endsection