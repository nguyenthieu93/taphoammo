@extends('user.layout')
@section('title', 'Gửi phiếu hỗ trợ - khiếu nại')
@section('body')
<div class="container-xl mt-3">
    <h2 class="mb-4">Hỗ trợ khách hàng</h2>
    
    
    @include('shared.flash-message')

    <div class="row">
        <!-- Bên trái: Form tạo ticket -->
        <div class="col-md-8">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Gửi yêu cầu hỗ trợ</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.ticket.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Danh mục <span class="text-danger">*</span></label>
                            <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="">-- Chọn danh mục --</option>
                                @foreach($categories as $key => $value)
                                    <option value="{{ $key }}" {{ old('category') == $key ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                                   value="{{ old('title') }}" placeholder="Nhập tiêu đề ngắn gọn" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nội dung <span class="text-danger">*</span></label>
                            <textarea name="content" rows="6" class="form-control @error('content') is-invalid @enderror" 
                                      placeholder="Mô tả chi tiết vấn đề của bạn..." required>{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Đính kèm hình ảnh</label>
                            <input type="file" name="attachments_file[]" class="form-control @error('attachments_file.*') is-invalid @enderror" 
                                   multiple accept="image/*">
                            <small class="text-muted">Tối đa 5 ảnh, mỗi ảnh < 2MB</small>
                            @error('attachments_file.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-send"></i> Gửi yêu cầu
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Bên phải: Danh sách tickets -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Lịch sử yêu cầu hỗ trợ</h5>
                </div>
                <div class="card-body">
                    @if($tickets->count() > 0)
                        <div class="list-group">
                            @foreach($tickets as $ticket)
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <a href="{{ route('user.ticket.show', $ticket) }}" class="text-decoration-none">
                                                <h5 class="mb-1">
                                                    #{{ $ticket->id }} - {{ $ticket->title }}
                                                </h5>
                                            </a>
                                            <p class="mb-1 text-muted small">
                                                {{ Str::limit($ticket->content, 100) }}
                                            </p>
                                            <small class="text-muted">
                                                <i class="bi bi-tag"></i> {{ $ticket->category_name }}
                                                &nbsp;•&nbsp;
                                                <i class="bi bi-clock"></i> {{ $ticket->created_at->diffForHumans() }}
                                                @if($ticket->hasReplies())
                                                    &nbsp;•&nbsp;
                                                    <i class="bi bi-chat-dots"></i> {{ count($ticket->replies) }} phản hồi
                                                @endif
                                            </small>
                                        </div>
                                        <div class="ms-3 text-end">
                                            @if($ticket->status == 'pending')
                                                <span class="badge bg-warning text-dark d-block mb-2">{{ $ticket->status_name }}</span>
                                            @elseif($ticket->status == 'completed')
                                                <span class="badge bg-success d-block mb-2">{{ $ticket->status_name }}</span>
                                            @else
                                                <span class="badge bg-secondary d-block mb-2">{{ $ticket->status_name }}</span>
                                            @endif
                                            
                                            @if($ticket->status !== 'cancel')
                                                <form action="{{ route('user.ticket.cancel', $ticket) }}" method="POST" 
                                                      onsubmit="return confirm('Bạn có chắc muốn đóng ticket này?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-x-circle"></i> Đóng
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-3">
                            {{ $tickets->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">Bạn chưa có yêu cầu hỗ trợ nào.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection