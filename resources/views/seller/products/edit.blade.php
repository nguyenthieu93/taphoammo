@extends('seller.layout')

@section('title', 'Sửa sản phẩm')

@section('body')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Sửa sản phẩm: {{ $product->name }}</h5>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('user.seller.update-product', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- Input hidden -->
                        <input type="hidden" name="category_name" id="category_name" value="{{ old('category_name', $product->category_name) }}">
                        
                        <div class="row">
                            <!-- Tên sản phẩm -->
                            <div class="col-md-12 mb-3">
                                <label for="name" class="form-label required">Tên sản phẩm</label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $product->name) }}"
                                       placeholder="Nhập tên sản phẩm"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Danh mục -->
                            <div class="col-md-6 mb-3">
                                <label for="category_id" class="form-label required">Danh mục</label>
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" 
                                        name="category_id" 
                                        required>
                                    <option value="">-- Chọn danh mục --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Loại giao hàng -->
                            <div class="col-md-6 mb-3">
                                <label for="delivery_type" class="form-label required">Hình thức giao hàng</label>
                                <select class="form-select @error('delivery_type') is-invalid @enderror" 
                                        id="delivery_type" 
                                        name="delivery_type" 
                                        required>
                                    <option value="auto" {{ old('delivery_type', $product->delivery_type) == 'auto' ? 'selected' : '' }}>Tự động</option>
                                    <option value="manual" {{ old('delivery_type', $product->delivery_type) == 'manual' ? 'selected' : '' }}>Thủ công</option>
                                </select>
                                @error('delivery_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Giá -->
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">Giá (VNĐ) <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control @error('price') is-invalid @enderror" 
                                       id="price" 
                                       name="price" 
                                       value="{{ old('price', $product->price) }}"
                                       placeholder="Nhập giá sản phẩm"
                                       step="0.01"
                                       min="0"
                                       required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tồn kho -->
                            <div class="col-md-6 mb-3">
                                <label for="stock" class="form-label">Số lượng tồn kho</label>
                                <input type="number" 
                                       class="form-control @error('stock') is-invalid @enderror" 
                                       id="stock" 
                                       name="stock" 
                                       value="{{ old('stock', $product->stock) }}"
                                       placeholder="Nhập số lượng"
                                       min="0">
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Bảo hành -->
                            <div class="col-md-12 mb-3">
                                <label for="warranty" class="form-label">Bảo hành</label>
                                <input type="text" 
                                       class="form-control @error('warranty') is-invalid @enderror" 
                                       id="warranty" 
                                       name="warranty" 
                                       value="{{ old('warranty', $product->warranty) }}"
                                       placeholder="VD: 12 tháng">
                                @error('warranty')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Ảnh sản phẩm -->
                            <div class="col-md-12 mb-3">
                                <label for="image" class="form-label">Ảnh sản phẩm</label>
                                
                                @if($product->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $product->image) }}" 
                                             class="img-thumbnail" 
                                             style="max-width: 200px; max-height: 200px;"
                                             id="currentImage">
                                        <p class="text-muted small mt-1">Ảnh hiện tại</p>
                                    </div>
                                @endif
                                
                                <input type="file" 
                                       class="form-control @error('image') is-invalid @enderror" 
                                       id="image" 
                                       name="image"
                                       accept="image/*"
                                       onchange="previewImage(event)">
                                <small class="text-muted">Chọn ảnh mới nếu muốn thay đổi</small>
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="mt-2" id="imagePreview"></div>
                            </div>

                            <!-- Mô tả -->
                            <div class="col-md-12 mb-3">
                                <label for="content" class="form-label">Mô tả sản phẩm</label>
                                <textarea class="form-control @error('content') is-invalid @enderror" 
                                          id="content" 
                                          name="content" 
                                          rows="5"
                                          placeholder="Mô tả hoặc hướng dẫn ngắn gọn">{{ old('content', $product->content) }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('user.seller.product') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Hủy
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Cập nhật sản phẩm
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#category_id').select2();
});

document.getElementById('category_id').onchange = function() {
    document.getElementById('category_name').value = this.options[this.selectedIndex].text;
};

function previewImage(event) {
    const preview = document.getElementById('imagePreview');
    const currentImage = document.getElementById('currentImage');
    const file = event.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // Ẩn ảnh cũ
            if (currentImage) {
                currentImage.style.display = 'none';
            }
            
            // Hiển thị ảnh mới
            preview.innerHTML = `
                <img src="${e.target.result}" 
                     class="img-thumbnail" 
                     style="max-width: 200px; max-height: 200px;">
                <p class="text-muted small mt-1">Ảnh mới</p>
            `;
        }
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = '';
        // Hiện lại ảnh cũ
        if (currentImage) {
            currentImage.style.display = 'block';
        }
    }
}
</script>
@endpush
@endsection