@extends('user.layout')
@section('title', 'Hệ Thống Mua Bán Tài Khoản - Giao Dịch Tự Động 24/7')
@section('body')

{{-- 1. Main Banner Slider --}}
<section class="hero-section mb-4 mt-3">
    <div class="container-xl">
        <div class="row g-3">
            {{-- Main Slider --}}
            <div class="col-md-8">
                <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        @foreach($banners as $index => $banner)
                        <button type="button" 
                                data-bs-target="#mainCarousel" 
                                data-bs-slide-to="{{ $index }}" 
                                class="{{ $index === 0 ? 'active' : '' }}" 
                                aria-current="{{ $index === 0 ? 'true' : 'false' }}"></button>
                        @endforeach
                    </div>
                    <div class="carousel-inner rounded">
                        @forelse($banners as $index => $banner)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <a href="{{ $banner->link ?? '#' }}">
                                <img src="{{ asset('storage/' . $banner->image) }}" 
                                     class="d-block w-100" 
                                     alt="{{ $banner->title }}"
                                     style="height: 400px; object-fit: cover;">
                            </a>
                        </div>
                        @empty
                        <div class="carousel-item active">
                            <img src="https://via.placeholder.com/800x400/667eea/ffffff?text=Welcome+to+Our+Store" 
                                 class="d-block w-100" 
                                 alt="Welcome"
                                 style="height: 400px; object-fit: cover;">
                        </div>
                        @endforelse
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>

            {{-- 2. Thumb Banners --}}
            <div class="col-md-4">
                <div class="row g-3">
                    @forelse($thumbBanners as $thumb)
                    <div class="col-12">
                        <a href="{{ $thumb->link ?? '#' }}" class="d-block">
                            <img src="{{ asset('storage/' . $thumb->image) }}" 
                                 class="img-fluid rounded" 
                                 alt="{{ $thumb->title }}"
                                 style="height: 190px; width: 100%; object-fit: cover;">
                        </a>
                    </div>
                    @empty
                    <div class="col-12">
                        <img src="https://via.placeholder.com/400x190/764ba2/ffffff?text=Promo+1" 
                             class="img-fluid rounded" 
                             style="height: 190px; width: 100%; object-fit: cover;">
                    </div>
                    <div class="col-12">
                        <img src="https://via.placeholder.com/400x190/f093fb/ffffff?text=Promo+2" 
                             class="img-fluid rounded" 
                             style="height: 190px; width: 100%; object-fit: cover;">
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. Sản phẩm mới nhất --}}
<section class="new-products-section mb-4">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"></path>
                    </svg>
                    Sản phẩm mới nhất
                </h3>
                <div class="card-actions">
                    <a href="" class="btn btn-primary btn-sm">
                        Xem tất cả
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M9 6l6 6l-6 6"></path>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row row-cards">
                    @forelse($newProducts as $product)
                    <div class="col-sm-6 col-lg-3">
                        @include('user.partials.product-card', ['product' => $product])
                    </div>
                    @empty
                    <div class="col-12">
                        @include('user.common.empty', [
                            'title' => 'Chưa có sản phẩm mới',
                            'description' => 'Hiện tại chưa có sản phẩm nào được thêm vào.'
                        ])
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 4. Top Sellers --}}
<section class="top-sellers-section mb-4">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-award me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <circle cx="12" cy="9" r="6"></circle>
                        <path d="M12 15l3.4 5.89l1.598 -3.233l3.598 .232l-3.4 -5.889"></path>
                        <path d="M6.802 12l-3.4 5.89l3.598 -.233l1.598 3.232l3.4 -5.889"></path>
                    </svg>
                    Top shop bán nhiều
                </h3>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @forelse($topSellers as $shop)
                    <div class="col-6 col-md-2">
                        <a href="{{ route('user.detail-shop', $shop->slug) }}" class="card card-link card-link-pop text-center">
                            <div class="card-body">
                                <span class="avatar avatar-xl rounded-circle mb-3" 
                                      style="background-image: url({{ asset('storage/' . $shop->logo) }})"></span>
                                <h4 class="card-title mb-1">{{ $shop->shop_name ?? $shop->name }}</h4>
                                <div class="text-warning mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-filled" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 17.27l6.18 3.73l-1.64 -7.03l5.46 -4.73l-7.19 -.61l-2.81 -6.63l-2.81 6.63l-7.19 .61l5.46 4.73l-1.64 7.03z"></path>
                                    </svg>
                                    {{ number_format($shop->reviews_avg_rating, 1) }}
                                </div>
                                <small class="text-muted d-block">Đã bán: {{ number_format($shop->total_sold ?? 0) }}</small>
                            </div>
                        </a>
                    </div>
                    @empty
                    <div class="col-12">
                        @include('user.common.empty', [
                            'title' => 'Chưa có người bán',
                            'description' => 'Hiện tại chưa có người bán nào.'
                        ])
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 5. Sản phẩm theo Category --}}
@foreach($featuredCategories as $category)
<section class="category-products-section mb-4">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-category me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M4 4h6v6h-6z"></path>
                        <path d="M14 4h6v6h-6z"></path>
                        <path d="M4 14h6v6h-6z"></path>
                        <circle cx="17" cy="17" r="3"></circle>
                    </svg>
                    {{ $category->name }}
                </h3>
                <div class="card-actions">
                    <a href="{{ route('user.category', $category->alias) }}" class="btn btn-primary btn-sm">
                        Xem tất cả
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M9 6l6 6l-6 6"></path>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row row-cards">
                    @forelse($category->products as $product)
                    <div class="col-sm-6 col-lg-3">
                        @include('user.partials.product-card', ['product' => $product])
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="empty">
                            <p class="empty-title">Chưa có sản phẩm</p>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endforeach

{{-- 6. Tại sao chọn chúng tôi --}}
<section class="features-section mb-4">
    <div class="container-xl">
        <div class="card bg-blue-lt">
            <div class="card-body py-5">
                <h2 class="text-center mb-4">Tại sao chọn chúng tôi?</h2>
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <div class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-blue" width="48" height="48" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3"></path>
                                <path d="M9 12l2 2l4 -4"></path>
                            </svg>
                        </div>
                        <h3 class="h4">An toàn 100%</h3>
                        <p class="text-muted">Bảo mật thông tin tuyệt đối, giao dịch an toàn</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-blue" width="48" height="48" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2"></path>
                                <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z"></path>
                                <path d="M9 12l2 2l4 -4"></path>
                            </svg>
                        </div>
                        <h3 class="h4">Bảo hành đổi trả</h3>
                        <p class="text-muted">Hỗ trợ đổi trả nếu có lỗi từ người bán</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-blue" width="48" height="48" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"></path>
                                <path d="M12 7v5l3 3"></path>
                            </svg>
                        </div>
                        <h3 class="h4">Hỗ trợ 24/7</h3>
                        <p class="text-muted">Luôn sẵn sàng hỗ trợ bạn mọi lúc mọi nơi</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-blue" width="48" height="48" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12"></path>
                                <path d="M20 12v4h-4a2 2 0 0 1 0 -4h4"></path>
                            </svg>
                        </div>
                        <h3 class="h4">Giá cạnh tranh</h3>
                        <p class="text-muted">Giá tốt nhất thị trường, nhiều ưu đãi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 7. CTA Seller --}}
<section class="cta-seller-section mb-4">
    <div class="container-xl">
        <div class="card card-md bg-primary text-white">
            <div class="card-body text-center py-5">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg mb-3" width="48" height="48" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M3 21l18 0"></path>
                    <path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4"></path>
                    <path d="M5 21l0 -10.5"></path>
                    <path d="M19 21l0 -10.5"></path>
                    <path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4"></path>
                </svg>
                <h2 class="text-white mb-3">Bạn muốn bán tài khoản?</h2>
                <p class="text-white-75 mb-4">
                    Tham gia cùng hàng nghìn người bán thành công trên nền tảng của chúng tôi.<br>
                    Dễ dàng đăng ký, quản lý sản phẩm và nhận thanh toán nhanh chóng!
                </p>
                @guest
                <a href="{{ route('user.register') }}" class="btn btn-white btn-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"></path>
                        <path d="M6 21v-2a4 4 0 0 1 4 -4h3.5"></path>
                        <path d="M19 22v-6"></path>
                        <path d="M22 19l-3 -3l-3 3"></path>
                    </svg>
                    <span class="text-primary">Đăng ký ngay</span>
                </a>
                @else
                <a href="{{ route('user.create-shop.index') }}" class="btn btn-white btn-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M9 6l6 6l-6 6"></path>
                    </svg>
                    <span class="text-primary">Trở thành người bán</span>
                </a>
                @endguest
            </div>
        </div>
    </div>
</section>
@endsection
@push('styles')
<style>
/* Chỉ áp dụng cho product card */
.product-item {
    position: relative;
    overflow: hidden;
}

/* Button ẩn mặc định */
.product-item .product-buy-btn {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 15px;
    background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
    transform: translateY(100%);
    transition: transform 0.3s ease;
    z-index: 10;
}

/* Chỉ hiện button khi hover vào ĐÚNG card đó */
.product-item:hover .product-buy-btn {
    transform: translateY(0);
}
</style>
@endpush