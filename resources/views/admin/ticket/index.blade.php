@extends('admin.layout')
@section('title', 'Quản lý khiếu nại')
@section('body')
<div class="container-xl mt-3">
    <div class="page-header d-print-none">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Hệ thống</div>
                <h2 class="page-title">Quản lý khiếu nại</h2>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Danh sách khiếu nại</h3>
                    <div class="card-actions">
                        <span class="badge bg-blue">{{ $tickets->total() }} tickets</span>
                    </div>
                </div>
                
                <!-- Bộ lọc -->
                <div class="card-body border-bottom">
                    <form method="GET" action="{{ route('admin.tickets.index') }}" class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label">Trạng thái</label>
                            <select name="status" class="form-select">
                                <option value="">Tất cả</option>
                                @foreach($statuses as $key => $status)
                                    <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label class="form-label">Danh mục</label>
                            <select name="category" class="form-select">
                                <option value="">Tất cả</option>
                                @foreach($categories as $key => $category)
                                    <option value="{{ $key }}" {{ request('category') == $key ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Yêu cầu hỗ trợ</label>
                            <select name="escalated" class="form-select">
                                <option value="">Tất cả</option>
                                <option value="yes" {{ request('escalated') == 'yes' ? 'selected' : '' }}>Có</option>
                                <option value="no" {{ request('escalated') == 'no' ? 'selected' : '' }}>Không</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label class="form-label">Mã đơn hàng</label>
                            <input type="text" name="order_id" class="form-control" 
                                   placeholder="Nhập mã đơn" 
                                   value="{{ request('order_id') }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Tìm kiếm</label>
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Tiêu đề, nội dung, tên user..." 
                                   value="{{ request('search') }}">
                        </div>
                        
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M4 4h16v2.172a2 2 0 0 1 -.586 1.414l-4.414 4.414v7l-6 2v-8.5l-4.48 -4.928a2 2 0 0 1 -.52 -1.345v-2.227z" />
                                </svg>
                                Lọc
                            </button>
                        </div>

                        @if(request()->hasAny(['status', 'category', 'escalated', 'order_id', 'search']))
                            <div class="col-12">
                                <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary btn-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M19.95 11a8 8 0 1 0 -.5 4m.5 5v-5h-5" />
                                    </svg>
                                    Xóa bộ lọc
                                </a>
                            </div>
                        @endif
                    </form>
                </div>

                <!-- Bảng danh sách tickets -->
                @if($tickets->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-vcenter table-mobile-md card-table">
                            <thead>
                                <tr>
                                    <th>Ticket</th>
                                    <th>Người dùng</th>
                                    <th>Đơn hàng</th>
                                    <th>Tiêu đề</th>
                                    <th>Danh mục</th>
                                    <th>Trạng thái</th>
                                    <th class="w-1"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tickets as $ticket)
                                    <tr>
                                        <td data-label="Ticket">
                                            <div class="font-weight-medium">#{{ $ticket->id }}</div>
                                            <div class="text-secondary small">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                                    <path d="M12 7v5l3 3"/>
                                                </svg>
                                                {{ $ticket->created_at->format('d/m/Y H:i') }}
                                            </div>
                                        </td>
                                        <td data-label="Người dùng">
                                            <div class="d-flex py-1 align-items-center">
                                                @if($ticket->user)
                                                    <span class="avatar me-2">
                                                        {{ strtoupper(substr($ticket->user->name, 0, 2)) }}
                                                    </span>
                                                    <div class="flex-fill">
                                                        <div class="font-weight-medium">{{ $ticket->user->name }}</div>
                                                        <div class="text-secondary">
                                                            <a href="#" class="text-reset">{{ $ticket->user->email }}</a>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td data-label="Đơn hàng">
                                            @if($ticket->order)
                                                <div>
                                                    <a href="{{ route('admin.orders.show', $ticket->order_id) }}" class="text-reset">
                                                        #{{ $ticket->order_id }}
                                                    </a>
                                                </div>
                                                @if($ticket->order->product)
                                                    <div class="text-secondary small">
                                                        {{ Str::limit($ticket->order->product->name, 30) }}
                                                    </div>
                                                @endif
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td data-label="Tiêu đề">
                                            <div class="font-weight-medium">{{ Str::limit($ticket->title, 40) }}</div>
                                            <div class="text-secondary small">
                                                {{ Str::limit($ticket->content, 50) }}
                                            </div>
                                        </td>
                                        <td data-label="Danh mục">
                                            <span class="badge bg-azure-lt">
                                                {{ $ticket->category_name }}
                                            </span>
                                        </td>
                                        <td class="text-secondary" data-label="Trạng thái">
                                            @php
                                                $statusColors = [
                                                    'open' => 'yellow',
                                                    'in_progress' => 'blue',
                                                    'pending' => 'orange',
                                                    'completed' => 'green',
                                                    'cancel' => 'secondary',
                                                ];
                                                $color = $statusColors[$ticket->status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $color }}">
                                                {{ $ticket->status_name }}
                                            </span>
                                            @if($ticket->escalated)
                                                <span class="badge bg-red ms-1" title="Yêu cầu Admin hỗ trợ">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M12 9v4"/>
                                                        <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/>
                                                        <path d="M12 16h.01"/>
                                                    </svg>
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-list flex-nowrap">
                                                <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="btn btn-sm">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                        <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                                    </svg>
                                                    Chi tiết
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Phân trang -->
                    <div class="card-footer d-flex align-items-center">
                        <p class="m-0 text-secondary">
                            Hiển thị <span>{{ $tickets->firstItem() ?? 0 }}</span> đến <span>{{ $tickets->lastItem() ?? 0 }}</span> 
                            của <span>{{ $tickets->total() }}</span> tickets
                        </p>
                        <ul class="pagination m-0 ms-auto">
                            {{ $tickets->appends(request()->query())->links() }}
                        </ul>
                    </div>
                @else
                    <div class="card-body">
                        <div class="text-center py-5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon text-muted mb-3">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M4 4m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                <path d="M4 13h3l3 3h4l3 -3h3" />
                            </svg>
                            <h3 class="text-muted">Không có khiếu nại nào</h3>
                            <p class="text-secondary">
                                @if(request()->hasAny(['status', 'category', 'escalated', 'order_id', 'search']))
                                    Không tìm thấy khiếu nại phù hợp với bộ lọc.
                                @else
                                    Chưa có khiếu nại nào trong hệ thống.
                                @endif
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection