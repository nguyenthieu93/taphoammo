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
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-5">
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                class="img-fluid rounded mb-3" 
                                alt="{{ $product->name }}">
                            
                            <div class="card">
                                <div class="card-body">
                                    <div class="mb-2">
                                        <strong>Giá:</strong> 
                                        <span class="text-primary fs-3">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Còn lại:</strong> 
                                        <span class="badge bg-success">{{ $product->stock }}</span>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Bảo hành:</strong> {{ $product->warranty ?? 7 }} ngày
                                    </div>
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

                            <div class="mb-3">
                                <label class="form-label">Email nhận thông báo</label>
                                <input type="email" 
                                    class="form-control" 
                                    name="email" 
                                    placeholder="email@example.com"
                                    value="{{ auth()->check() ? auth()->user()->email : '' }}">
                                <small class="form-hint">Để nhận thông tin đơn hàng và tài khoản</small>
                            </div>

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