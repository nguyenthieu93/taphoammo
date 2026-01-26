<div class="card card-sm product-item">
    <a href="{{ route('user.product', $product->id) }}" class="d-block">
        <img src="{{ asset('storage/' . $product->image) }}" 
             class="card-img-top" 
             alt="{{ $product->name }}"
             style="height: 180px; object-fit: cover;"
             onerror="this.src='https://via.placeholder.com/300x200'">
    </a>
    <div class="card-body">
        <h3 class="card-title">
            <a href="{{ route('user.product', $product->id) }}" class="text-reset text-decoration-none">
                {{ Str::limit($product->name, 50) }}
            </a>
        </h3>
        
        {{-- ✅ Thêm phần đánh giá --}}
        <div class="mb-2">
            @if(isset($product->reviews_count) && $product->reviews_count > 0)
                <div class="d-flex align-items-center gap-1">
                    {{-- Sao vàng --}}
                    <div class="text-warning d-inline-flex" style="gap: 1px;">
                        @php
                            $rating = $product->reviews_avg_rating ?? 0;
                        @endphp
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= floor($rating))
                                {{-- Sao đầy --}}
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" class="icon">
                                    <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/>
                                </svg>
                            @elseif ($i - 0.5 <= $rating)
                                {{-- Sao nửa --}}
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" class="icon">
                                    <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253v12.844z"/>
                                </svg>
                            @else
                                {{-- Sao rỗng --}}
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" class="icon text-muted">
                                    <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/>
                                </svg>
                            @endif
                        @endfor
                    </div>
                    
                    {{-- Số sao và số lượng đánh giá --}}
                    <small class="text-muted">
                        {{ number_format($rating, 1) }} 
                        ({{ number_format($product->reviews_count) }})
                    </small>
                </div>
            @else
                <small class="text-muted">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" class="icon text-muted">
                        <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/>
                    </svg>
                    Chưa có đánh giá
                </small>
            @endif
        </div>
        
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                <span class="h3 mb-0 text-primary">{{ number_format($product->price, 0, ',', '.') }}đ</span>
            </div>
            <div>
                @if($product->stock > 0)
                    <span class="badge bg-success-lt">Còn {{ $product->stock }}</span>
                @else
                    <span class="badge bg-danger">Hết hàng</span>
                @endif
            </div>
        </div>
        
        <div class="mt-2 text-muted small">
            <span>Đã bán: {{ $product->sold }}</span>
        </div>
    </div>
    
    {{-- Button Mua Ngay --}}
    <div class="product-buy-btn">
        <button type="button" 
                class="btn btn-primary w-100 {{ \App\Helpers\CommonHelper::getClassMustLogin() }}"
                data-bs-toggle="modal" 
                data-bs-target="#buyModal{{ $product->id }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                <circle cx="6" cy="19" r="2"></circle>
                <circle cx="17" cy="19" r="2"></circle>
                <path d="M17 17h-11v-14h-2"></path>
                <path d="M6 5l14 1l-1 7h-13"></path>
            </svg>
            Mua Ngay
        </button>
    </div>
</div>

{{-- Modal --}}
<div class="modal modal-blur fade" id="buyModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Mua ngay - {{ $product->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-5">
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                class="img-fluid rounded mb-3" 
                                alt="{{ $product->name }}">
                            
                            <div class="card">
                                <div class="card-body">
                                    {{-- ✅ Thêm đánh giá vào modal --}}
                                    @if(isset($product->reviews_count) && $product->reviews_count > 0)
                                        <div class="mb-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="text-warning d-inline-flex" style="gap: 2px;">
                                                    @php $rating = $product->reviews_avg_rating ?? 0; @endphp
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        @if ($i <= floor($rating))
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                                                <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/>
                                                            </svg>
                                                        @elseif ($i - 0.5 <= $rating)
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                                                <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253v12.844z"/>
                                                            </svg>
                                                        @else
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                                <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/>
                                                            </svg>
                                                        @endif
                                                    @endfor
                                                </div>
                                                <span class="fw-bold">{{ number_format($rating, 1) }}</span>
                                                <small class="text-muted">({{ number_format($product->reviews_count) }} đánh giá)</small>
                                            </div>
                                        </div>
                                        <hr>
                                    @endif
                                    
                                    <div class="mb-2">
                                        <strong>Giá:</strong> 
                                        <span class="text-primary fs-3">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Còn lại:</strong> 
                                        <span class="badge bg-success">{{ $product->stock }}</span>
                                    </div>
                                    {{-- <div class="mb-2"> --}}
                                        {{-- <strong>Bảo hành:</strong> {{ $product->warranty ?? 7 }} ngày --}}
                                    {{-- </div> --}}
                                    <div>
                                        <strong>Đã bán:</strong> {{ $product->sold }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-7">
                            <div class="mb-3">
                                <label class="form-label required">Số lượng</label>
                                <div class="input-group">
                                    <button class="btn btn-outline-secondary" type="button" onclick="decreaseQuantity({{ $product->id }})">-</button>
                                    <input type="number" 
                                        class="form-control text-center" 
                                        name="quantity" 
                                        id="quantity{{ $product->id }}"
                                        value="1" 
                                        min="1" 
                                        max="{{ $product->stock }}"
                                        onchange="updateTotal({{ $product->id }}, {{ $product->price }})"
                                        required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="increaseQuantity({{ $product->id }}, {{ $product->stock }})">+</button>
                                </div>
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

                            <div class="card bg-light">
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
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <circle cx="6" cy="19" r="2"></circle>
                            <circle cx="17" cy="19" r="2"></circle>
                            <path d="M17 17h-11v-14h-2"></path>
                            <path d="M6 5l14 1l-1 7h-13"></path>
                        </svg>
                        Xác nhận mua
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
function decreaseQuantity(productId) {
    const input = document.getElementById('quantity' + productId);
    if (input.value > 1) {
        input.value = parseInt(input.value) - 1;
        input.dispatchEvent(new Event('change'));
    }
}

function increaseQuantity(productId, maxStock) {
    const input = document.getElementById('quantity' + productId);
    if (parseInt(input.value) < maxStock) {
        input.value = parseInt(input.value) + 1;
        input.dispatchEvent(new Event('change'));
    }
}

function updateTotal(productId, price) {
    const quantity = document.getElementById('quantity' + productId).value;
    const total = price * quantity;
    
    document.getElementById('subtotal' + productId).textContent = 
        new Intl.NumberFormat('vi-VN').format(total) + 'đ';
    document.getElementById('total' + productId).textContent = 
        new Intl.NumberFormat('vi-VN').format(total) + 'đ';
}
</script>
@endpush
@endonce