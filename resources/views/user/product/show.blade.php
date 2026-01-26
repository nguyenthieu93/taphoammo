@extends('user.layout')
@section('title', $product->name)

@section('body')
<div class="page-body">
    <div class="container-xl">
        <div class="row g-4">
            {{-- Bên trái: Chi tiết sản phẩm --}}
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             class="img-fluid rounded mb-3" 
                             alt="{{ $product->name }}">
                        
                        <h2 class="card-title mb-3">{{ $product->name }}</h2>
                        
                        <div class="mb-3">
                            <span class="badge bg-azure me-2">{{ $product->category_name }}</span>
                            <span class="badge bg-success">Còn {{ $product->stock }} sản phẩm</span>
                        </div>
                        
                        <div class="h1 text-primary mb-3">
                            Giá: {{ number_format($product->price, 0, ',', '.') }}đ
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-6">
                                <div class="text-muted">Đã bán</div>
                                <div class="h3">{{ $product->sold ?? 0 }}</div>
                            </div>
                            <div class="col-6">
                                {{-- <div class="text-muted">Bảo hành</div> --}}
                                {{-- <div class="h3">{{ $product->warranty ?? 0 }} ngày</div> --}}
                            </div>
                        </div>
                        
                        <div class="card bg-light mb-3">
                            <div class="card-body">
                                <h4>Thông tin sản phẩm</h4>
                                <div class="markdown">
                                    {!! nl2br(e($product->content)) !!}
                                </div>
                            </div>
                        </div>
                        
                        <div class="card bg-light">
                            <div class="card-body">
                                <h4>Hình thức giao hàng</h4>
                                <div class="text-muted">{{ $product->delivery_type ?? 'Giao hàng tự động' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Bên phải: Form mua hàng --}}
            <div class="col-lg-6">
                <div class="card sticky-top" style="top: 1rem;">
                    <div class="card-header">
                        <h3 class="card-title">Đặt hàng ngay</h3>
                    </div>
                    <form action="{{ route('user.orders.create') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="user_id" value="{{ auth()->check() ? auth()->id() : null }}">
                        <input type="hidden" name="seller_id" value="{{ $product->user_id }}">
                        <input type="hidden" name="shop_id" value="{{ $product->shop_id }}">
                        <input type="hidden" name="category_id" value="{{ $product->category_id }}">
                        <input type="hidden" name="category_name" value="{{ $product->category_name }}">
                        <input type="hidden" name="product_name" value="{{ $product->name }}">
                        <input type="hidden" name="price" value="{{ $product->price }}">
                        
                        <div class="card-body">
                            @include('shared.flash-message')
                            
                            <div class="mb-3">
                                <label class="form-label required">Số lượng</label>
                                <div class="input-group">
                                    <button class="btn btn-outline-secondary" type="button" onclick="decreaseQuantity({{ $product->id }})">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M5 12l14 0" />
                                        </svg>
                                    </button>
                                    <input type="number" 
                                        class="form-control text-center" 
                                        name="quantity" 
                                        id="quantity{{ $product->id }}"
                                        value="1" 
                                        min="1" 
                                        max="{{ $product->stock }}"
                                        onchange="updateTotal({{ $product->id }}, {{ $product->price }})"
                                        required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="increaseQuantity({{ $product->id }}, {{ $product->stock }})">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M12 5l0 14" />
                                            <path d="M5 12l14 0" />
                                        </svg>
                                    </button>
                                </div>
                                <small class="form-hint">Tối đa: {{ $product->stock }}</small>
                            </div>

                            {{-- <div class="mb-3"> --}}
                                {{-- <label class="form-label">Email nhận thông báo</label> --}}
                                {{-- <input type="email"  --}}
                                    {{-- class="form-control"  --}}
                                    {{-- name="email"  --}}
                                    {{-- placeholder="email@example.com" --}}
                                    {{-- value="{{ auth()->check() ? auth()->user()->email : '' }}"> --}}
                                {{-- <small class="form-hint">Để nhận thông tin đơn hàng và tài khoản</small> --}}
                            {{-- </div> --}}

                            <div class="mb-3">
                                <label class="form-label">Ghi chú</label>
                                <textarea class="form-control" 
                                        name="note" 
                                        rows="3" 
                                        placeholder="Ghi chú cho người bán..."></textarea>
                            </div>

                            <div class="card bg-light mb-3">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="text-muted">Tạm tính</div>
                                            <div class="h3 mb-0" id="subtotal{{ $product->id }}">
                                                {{ number_format($product->price, 0, ',', '.') }}đ
                                            </div>
                                        </div>
                                        <div class="col-6 text-end">
                                            <div class="text-muted">Tổng cộng</div>
                                            <div class="h2 mb-0 text-primary" id="total{{ $product->id }}">
                                                {{ number_format($product->price, 0, ',', '.') }}đ
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-footer">
                            <div class="d-flex gap-2">
                                <a href="" class="btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l14 0" />
                                        <path d="M5 12l6 6" />
                                        <path d="M5 12l6 -6" />
                                    </svg>
                                    Quay lại
                                </a>
                                <button type="submit" class="btn btn-primary flex-fill {{ \App\Helpers\CommonHelper::getClassMustLogin() }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path d="M5 11a7 7 0 0 1 14 0v7a1.78 1.78 0 0 1 -3.1 1.4a1.65 1.65 0 0 0 -2.6 0a1.65 1.65 0 0 1 -2.6 0a1.65 1.65 0 0 0 -2.6 0a1.78 1.78 0 0 1 -3.1 -1.4v-7"></path>
                                        <path d="M10 10l.01 0"></path>
                                        <path d="M14 10l.01 0"></path>
                                        <path d="M10 14a3.5 3.5 0 0 0 4 0"></path>
                                    </svg>
                                    Xác nhận mua ngay
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                
            </div>
        </div>
    </div>
    
    <div class="container-xl mt-4">
        <div class="row g-4">
            {{-- Sản phẩm liên quan --}}
            @if($relatedProducts->count() > 0)
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5"/>
                                <path d="M12 12l8 -4.5"/>
                                <path d="M12 12l0 9"/>
                                <path d="M12 12l-8 -4.5"/>
                            </svg>
                            Sản phẩm liên quan
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach($relatedProducts as $related)
                            <div class="col-md-6 col-lg-3">
                                <a href="{{ route('user.product', $related->id) }}" class="text-decoration-none">
                                    <div class="card card-sm card-link card-link-pop h-100">
                                        <div class="ratio ratio-4x3">
                                            <img src="{{ asset('storage/' . $product->image) }}" 
                                                 class="card-img-top object-cover" 
                                                 alt="{{ $related->name }}"
                                                 loading="lazy">
                                        </div>
                                        <div class="card-body">
                                            <div class="text-truncate mb-2" title="{{ $related->name }}">
                                                {{ $related->name }}
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="text-primary fw-bold">
                                                    {{ number_format($related->price, 0, ',', '.') }}đ
                                                </div>
                                                @if($related->stock > 0)
                                                    <span class="badge bg-success-lt">Còn hàng</span>
                                                @else
                                                    <span class="badge bg-danger-lt">Hết hàng</span>
                                                @endif
                                            </div>
                                            @if($related->sold > 0)
                                            <div class="text-muted small mt-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M3 21l18 0"/>
                                                    <path d="M3 10l18 0"/>
                                                    <path d="M5 6l7 -3l7 3"/>
                                                    <path d="M4 10l0 11"/>
                                                    <path d="M20 10l0 11"/>
                                                    <path d="M8 14l0 3"/>
                                                    <path d="M12 14l0 3"/>
                                                    <path d="M16 14l0 3"/>
                                                </svg>
                                                Đã bán {{ $related->sold }}
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
    
    <style>
    .object-cover {
        object-fit: cover;
        width: 100%;
        height: 100%;
    }
    </style>

@push('scripts')
<script>
function decreaseQuantity(productId) {
    let input = document.getElementById('quantity' + productId);
    if (input.value > 1) {
        input.value = parseInt(input.value) - 1;
        updateTotal(productId, {{ $product->price }});
    }
}

function increaseQuantity(productId, max) {
    let input = document.getElementById('quantity' + productId);
    if (parseInt(input.value) < max) {
        input.value = parseInt(input.value) + 1;
        updateTotal(productId, {{ $product->price }});
    }
}

function updateTotal(productId, price) {
    let quantity = document.getElementById('quantity' + productId).value;
    let total = quantity * price;
    
    document.getElementById('subtotal' + productId).textContent = total.toLocaleString('vi-VN') + 'đ';
    document.getElementById('total' + productId).textContent = total.toLocaleString('vi-VN') + 'đ';
}
</script>
@endpush
@endsection