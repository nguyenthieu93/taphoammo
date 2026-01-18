@extends('user.layout')

@section('title', $shop->name)

@section('body')
<div class="container py-4">

    {{-- ========================================
         PHẦN 1: HEADER SHOP
    ======================================== --}}
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                
                {{-- Logo --}}
                <div class="col-auto">
                    <span class="avatar avatar-xl rounded" 
                          style="background-image: url({{ asset('storage/' . $shop->logo) }})">
                    </span>
                </div>
                
                {{-- Thông tin shop --}}
                <div class="col">
                    <h2 class="mb-2">{{ $shop->name }}</h2>
                    
                    {{-- Stats --}}
                    <div class="row g-2 mb-3">
                        <div class="col-auto">
                            <span class="badge bg-blue-lt">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M3 21l18 0"/>
                                    <path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/>
                                    <path d="M5 21l0 -10.15"/>
                                    <path d="M19 21l0 -10.15"/>
                                    <path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/>
                                </svg>
                                {{ $shop->products->count() }} sản phẩm
                            </span>
                        </div>
                        <div class="col-auto">
                            <span class="badge bg-green-lt">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M7 9m0 2a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2z"/>
                                    <path d="M14 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>
                                    <path d="M17 9v-2a2 2 0 0 0 -2 -2h-10a2 2 0 0 0 -2 2v6a2 2 0 0 0 2 2h2"/>
                                </svg>
                                {{ number_format($shop->products->sum('sold')) }} đã bán
                            </span>
                        </div>
                        <div class="col-auto">
                            <span class="badge bg-yellow-lt">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm icon-filled" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 17.27l6.18 3.73l-1.64 -7.03l5.46 -4.73l-7.19 -.61l-2.81 -6.63l-2.81 6.63l-7.19 .61l5.46 4.73l-1.64 7.03z"></path>
                                </svg>
                                {{ number_format($shop->rating_avg ?? 0, 1) }} ({{ number_format($shop->rating_count ?? 0) }} đánh giá)
                            </span>
                        </div>
                    </div>
                    
                    {{-- Description --}}
                    @if($shop->description)
                    <p class="text-muted mb-0">{{ $shop->description }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ========================================
         PHẦN 2: RATING DETAIL
    ======================================== --}}
    @if($shop->rating_count > 0)
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Đánh giá của khách hàng</h3>
        </div>
        <div class="card-body">
            <div class="row">
                
                {{-- Overall Rating --}}
                <div class="col-md-4 text-center border-end">
                    <div class="display-3 text-warning mb-2">
                        {{ number_format($shop->rating_avg, 1) }}
                    </div>
                    <div class="stars mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon {{ $i <= round($shop->rating_avg) ? 'text-warning icon-filled' : 'text-muted' }}" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 17.27l6.18 3.73l-1.64 -7.03l5.46 -4.73l-7.19 -.61l-2.81 -6.63l-2.81 6.63l-7.19 .61l5.46 4.73l-1.64 7.03z"></path>
                            </svg>
                        @endfor
                    </div>
                    <div class="text-muted">{{ number_format($shop->rating_count) }} đánh giá</div>
                </div>
                
                {{-- Rating Breakdown --}}
                <div class="col-md-8">
                    @php
                        $breakdown = $shop->ratingBreakdown();
                        $percentage = $shop->ratingPercentage();
                    @endphp
                    
                    @foreach([5, 4, 3, 2, 1] as $star)
                    <div class="row align-items-center mb-2">
                        <div class="col-auto" style="width: 80px;">
                            <span class="text-nowrap">
                                {{ $star }} 
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-warning icon-filled" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 17.27l6.18 3.73l-1.64 -7.03l5.46 -4.73l-7.19 -.61l-2.81 -6.63l-2.81 6.63l-7.19 .61l5.46 4.73l-1.64 7.03z"></path>
                                </svg>
                            </span>
                        </div>
                        <div class="col">
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-warning" 
                                     style="width: {{ $percentage[$star] }}%">
                                </div>
                            </div>
                        </div>
                        <div class="col-auto" style="width: 100px;">
                            <span class="text-muted">
                                {{ $breakdown[$star] }} ({{ number_format($percentage[$star], 1) }}%)
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ========================================
         PHẦN 3: FILTER & SORT
    ======================================== --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('user.detail-shop', $shop->slug) }}" class="row g-2">
                
                {{-- Search --}}
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Tìm sản phẩm trong shop..." 
                               value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/>
                                <path d="M21 21l-6 -6"/>
                            </svg>
                            Tìm
                        </button>
                    </div>
                </div>
                
                {{-- Sort --}}
                <div class="col-md-6">
                    <select name="sort" class="form-select" onchange="this.form.submit()">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="best_selling" {{ request('sort') == 'best_selling' ? 'selected' : '' }}>Bán chạy</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá thấp → cao</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá cao → thấp</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    {{-- ========================================
         PHẦN 4: DANH SÁCH SẢN PHẨM
    ======================================== --}}
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Sản phẩm của shop ({{ $products->total() }})</h3>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @forelse($products as $product)
                <div class="col-6 col-md-3">
                    <div class="card card-link h-100">
                        <a href="{{ route('user.product', $product->id) }}">
                            <div class="card-img-top" 
                                 style="background-image: url({{ asset('storage/' . $product->image) }}); 
                                        height: 200px; 
                                        background-size: cover; 
                                        background-position: center;">
                            </div>
                        </a>
                        <div class="card-body d-flex flex-column">
                            <h4 class="card-title mb-2">
                                <a href="{{ route('user.product', $product->id) }}" class="text-reset">
                                    {{ $product->name }}
                                </a>
                            </h4>
                            <div class="text-danger fw-bold fs-4 mb-2">
                                {{ number_format($product->price) }}đ
                            </div>
                            <div class="mt-auto">
                                <small class="text-muted d-block">Đã bán: {{ number_format($product->sold ?? 0) }}</small>
                                @if($product->stock > 0)
                                <small class="text-success">Còn hàng</small>
                                @else
                                <small class="text-danger">Hết hàng</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="empty">
                        <div class="empty-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 21l18 0"/>
                                <path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"/>
                                <path d="M5 21l0 -10.15"/>
                                <path d="M19 21l0 -10.15"/>
                                <path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"/>
                            </svg>
                        </div>
                        <p class="empty-title">Không tìm thấy sản phẩm nào</p>
                        <p class="empty-subtitle text-muted">
                            Shop này chưa có sản phẩm hoặc không có sản phẩm phù hợp với tìm kiếm của bạn.
                        </p>
                    </div>
                </div>
                @endforelse
            </div>
            
            {{-- Pagination --}}
            @if($products->hasPages())
            <div class="mt-4">
                {{ $products->links() }}
            </div>
            @endif
        </div>
    </div>

    {{-- ========================================
         PHẦN 5: REVIEWS MỚI NHẤT
    ======================================== --}}
    @if($latestReviews->count() > 0)
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Đánh giá mới nhất</h3>
        </div>
        <div class="card-body">
            @foreach($latestReviews as $review)
            <div class="d-flex gap-3 border-bottom pb-3 mb-3">
                
                {{-- Avatar --}}
                <img src="{{ $review->reviewer->avatar ?? asset('default-avatar.png') }}" 
                     class="avatar rounded-circle"
                     alt="{{ $review->reviewer->name }}">
                
                <div class="flex-fill">
                    {{-- Name & Rating --}}
                    <div class="d-flex justify-content-between mb-2">
                        <div>
                            <strong>{{ $review->reviewer->name }}</strong>
                            <div class="stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm {{ $i <= $review->rating ? 'text-warning icon-filled' : 'text-muted' }}" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 17.27l6.18 3.73l-1.64 -7.03l5.46 -4.73l-7.19 -.61l-2.81 -6.63l-2.81 6.63l-7.19 .61l5.46 4.73l-1.64 7.03z"></path>
                                    </svg>
                                @endfor
                            </div>
                        </div>
                        <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                    </div>
                    
                    {{-- Product --}}
                    @if($review->product)
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <img src="{{ asset('storage/' . $review->product->image) }}" 
                             class="avatar avatar-xs"
                             alt="{{ $review->product->name }}">
                        <small class="text-muted">{{ $review->product->name }}</small>
                    </div>
                    @endif
                    
                    {{-- Comment --}}
                    @if($review->comment)
                    <p class="mb-0">{{ $review->comment }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection