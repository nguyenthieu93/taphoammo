@extends('admin.layout')
@section('title', 'Danh sách Shop')

@section('body')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">Danh sách Shop</h2>
            </div>
        </div>
    </div>
</div>

<div class="container-xl mt-4">
    <div class="row">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.shop.index') }}" method="get">
                    <div class="row g-2 align-items-end">
                        <div class="col-sm-6 col-md-3">
                            @include('admin.partials.input-search-user')
                        </div>
                        <div class="col-sm-6 col-md-2">
                            <input name="filter[id]" type="text" class="form-control"
                                   placeholder="ID Shop" value="{{ request()->input('filter.id') }}">
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <input name="filter[name]" type="text" class="form-control"
                                   placeholder="Tên shop" value="{{ request()->input('filter.name') }}">
                        </div>
                        <div class="col-sm-6 col-md-2">
                            <select name="filter[status][]" class="form-select" id="select-status" multiple>
                                <option value="{{ \App\Models\Shop::STATUS_ACTIVE }}" 
                                    @selected(in_array(\App\Models\Shop::STATUS_ACTIVE, request()->input('filter.status', [])))>
                                    Hoạt động
                                </option>
                                <option value="{{ \App\Models\Shop::STATUS_INACTIVE }}" 
                                    @selected(in_array(\App\Models\Shop::STATUS_INACTIVE, request()->input('filter.status', [])))>
                                    Chưa kích hoạt
                                </option>
                                <option value="{{ \App\Models\Shop::STATUS_BANNED }}" 
                                    @selected(in_array(\App\Models\Shop::STATUS_BANNED, request()->input('filter.status', [])))>
                                    Bị khóa
                                </option>
                            </select>
                        </div>
                        <div class="col-auto ms-auto">
                            <a href="{{ route('admin.shop.index') }}" class="btn btn-secondary" style="width: 84px">
                                Làm lại
                            </a>
                            <button class="btn btn-info" type="submit" style="width: 84px">Lọc</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead>
                            <tr>
                                <th style="width: 80px;">ID</th>
                                <th style="width: 250px;">Shop</th>
                                <th style="width: 150px;">Chủ shop</th>
                                <th style="width: 120px;">Thống kê</th>
                                <th style="width: 120px;">Đánh giá</th>
                                <th style="width: 120px;">Trạng thái</th>
                                <th style="width: 140px;">Thời gian</th>
                                <th style="width: 100px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($shops as $shop)
                                <tr>
                                    <!-- ID -->
                                    <td class="text-muted">#{{ $shop->id }}</td>
                                    
                                    <!-- Shop Info -->
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($shop->logo)
                                                <span class="avatar avatar-sm me-2" 
                                                      style="background-image: url({{ asset('storage/' . $shop->logo) }})">
                                                </span>
                                            @else
                                                <span class="avatar avatar-sm me-2">
                                                    {{ strtoupper(substr($shop->name, 0, 2)) }}
                                                </span>
                                            @endif
                                            <div>
                                                <div class="fw-bold">{!! $shop->href !!}</div>
                                                <div class="text-muted small">{{ Str::limit($shop->description, 40) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Chủ shop -->
                                    <td class="text-nowrap">
                                        {!! $shop->user->href !!}
                                    </td>
                                    
                                    <!-- Thống kê -->
                                    <td>
                                        <div class="small">
                                            <div class="text-muted">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M6 5h12l3 5l-8.5 9.5a.7 .7 0 0 1 -1 0l-8.5 -9.5l3 -5"/>
                                                </svg>
                                                {{ $shop->products->count() }} SP
                                            </div>
                                            <div class="text-muted">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2"/>
                                                    <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z"/>
                                                </svg>
                                                {{ $shop->orders->count() }} ĐH
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Đánh giá -->
                                    <td>
                                        @if($shop->rating_count > 0)
                                            <div class="d-flex align-items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-filled text-yellow" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M8.243 7.34l-6.38 .925l-.113 .023a1 1 0 0 0 -.44 1.684l4.622 4.499l-1.09 6.355l-.013 .11a1 1 0 0 0 1.464 .944l5.706 -3l5.693 3l.1 .046a1 1 0 0 0 1.352 -1.1l-1.091 -6.355l4.624 -4.5l.078 -.085a1 1 0 0 0 -.633 -1.62l-6.38 -.926l-2.852 -5.78a1 1 0 0 0 -1.794 0l-2.853 5.78z"/>
                                                </svg>
                                                <span class="ms-1 fw-bold">{{ number_format($shop->rating_avg, 1) }}</span>
                                            </div>
                                            <div class="text-muted small">({{ $shop->rating_count }} đánh giá)</div>
                                        @else
                                            <span class="text-muted small">Chưa có đánh giá</span>
                                        @endif
                                    </td>
                                    
                                    <!-- Trạng thái -->
                                    <td>
                                        {!! $shop->status_html !!}
                                    </td>
                                    
                                    <!-- Thời gian -->
                                    <td class="text-nowrap text-muted small">
                                        <div class="mb-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z"/>
                                                <path d="M16 3v4"/><path d="M8 3v4"/><path d="M4 11h16"/>
                                            </svg>
                                            {{ $shop->created_at->format('d/m/Y') }}
                                        </div>
                                        <div class="text-muted">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                                <path d="M12 7l0 5l3 3"/>
                                            </svg>
                                            {{ $shop->updated_at->format('d/m/Y') }}
                                        </div>
                                    </td>
                                    
                                    <!-- Action -->
                                    <td class="text-center">
                                        <a href="{{ route('admin.shop.detail', $shop->id) }}" 
                                           class="btn btn-sm btn-indigo"
                                           title="Xem chi tiết">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                                            </svg>
                                            Chi tiết
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        Không có shop nào
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer d-flex align-items-center">
                    {!! $shops->appends(request()->input())->links() !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#select-status').select2({
        placeholder: 'Chọn trạng thái'
    });
});
</script>
@endpush