@extends('seller.layout')

@section('title', 'Quản lý sản phẩm')

@section('body')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Danh sách sản phẩm</h5>
                    <a href="{{ route('user.seller.add-product') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Thêm sản phẩm
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Ảnh</th>
                                    <th>Tên sản phẩm</th>
                                    <th>Danh mục</th>
                                    <th>Giá bán</th>
                                    <th>Tồn kho</th>
                                    <th>Đã bán</th>
                                    <th>Đánh giá</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" 
                                                 alt="{{ $product->name }}" 
                                                 class="img-thumbnail" 
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                                                 style="width: 60px; height: 60px;">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $product->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $product->delivery_type }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            {{ $product->category->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="editable-field" data-product-id="{{ $product->id }}" data-field="price">
                                            <span class="display-value text-primary fw-bold" style="cursor: pointer;" title="Click để sửa">
                                                {{ number_format($product->price, 0, ',', '.') }}đ
                                                <i class="fas fa-edit text-muted ms-1" style="font-size: 0.8em;"></i>
                                            </span>
                                            <div class="edit-value" style="display: none;">
                                                <input type="number" 
                                                       class="form-control form-control-sm" 
                                                       value="{{ $product->price }}"
                                                       step="1000"
                                                       min="0"
                                                       style="width: 120px;">
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="editable-field" data-product-id="{{ $product->id }}" data-field="stock">
                                            <span class="display-value" style="cursor: pointer;" title="Click để sửa">
                                                <span class="badge {{ $product->stock > 10 ? 'bg-success' : ($product->stock > 0 ? 'bg-warning' : 'bg-danger') }}">
                                                    {{ $product->stock }}
                                                </span>
                                                <i class="fas fa-edit text-muted ms-1" style="font-size: 0.8em;"></i>
                                            </span>
                                            <div class="edit-value" style="display: none;">
                                                <input type="number" 
                                                       class="form-control form-control-sm" 
                                                       value="{{ $product->stock }}"
                                                       min="0"
                                                       style="width: 80px;">
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $product->sold ?? 0 }}</td>
                                    <td>
                                        @if($product->reviews_count > 0)
                                            <i class="fas fa-star text-warning"></i>
                                            {{ number_format($product->reviews_avg_rating, 1) }}
                                            <small class="text-muted">({{ $product->reviews_count }})</small>
                                        @else
                                            <small class="text-muted">Chưa có đánh giá</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" 
                                                    class="btn btn-sm btn-success me-2 add-item-btn" 
                                                    data-product-id="{{ $product->id }}"
                                                    data-product-name="{{ $product->name }}"
                                                    title="Thêm item">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-plus me-2">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M12 5l0 14" />
                                                    <path d="M5 12l14 0" />
                                                </svg>
                                                Add
                                            </button>
                                            
                                            <a href="{{ route('user.seller.edit-product', $product->id) }}" 
                                               class="btn btn-sm btn-warning me-2" 
                                               title="Sửa">
                                               <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-edit me-2">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415" />
                                                <path d="M16 5l3 3" />
                                                </svg>
                                                Sửa
                                            </a>
                                            
                                            <button type="button" 
                                                    class="btn btn-sm btn-danger delete-product" 
                                                    data-product-id="{{ $product->id }}"
                                                    data-url="{{ route('user.seller.destroy-product', $product->id) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-tras me-2">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" />
                                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                </svg>
                                                Xóa
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Chưa có sản phẩm nào. Hãy thêm sản phẩm đầu tiên!</p>
                                        <a href="{{ route('user.seller.add-product') }}" class="btn btn-primary">
                                            <i class="fas fa-plus"></i> Thêm sản phẩm
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Phân trang -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Product Items -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addItemModalLabel">Thêm Items cho sản phẩm: <span id="productName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addItemForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="product_id" name="product_id">
                    <input type="hidden" name="shop_id" value="{{ $shop->id }}">
                    
                    <!-- Tab Navigation -->
                    <ul class="nav nav-tabs mb-3" id="itemInputTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="manual-tab" data-bs-toggle="tab" data-bs-target="#manual" type="button" role="tab">
                                <i class="fas fa-keyboard"></i> Nhập thủ công
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="upload-tab" data-bs-toggle="tab" data-bs-target="#upload" type="button" role="tab">
                                <i class="fas fa-upload"></i> Upload file
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="itemInputTabsContent">
                        <!-- Manual Input Tab -->
                        <div class="tab-pane fade show active" id="manual" role="tabpanel">
                            <div class="mb-3">
                                <label for="items" class="form-label required">
                                    Danh sách Items 
                                    <small class="text-muted">(Mỗi dòng là 1 item)</small>
                                </label>
                                <textarea class="form-control" 
                                          id="items" 
                                          name="items" 
                                          rows="10" 
                                          placeholder="Nhập mỗi item trên một dòng, ví dụ:&#10;Item 1&#10;Item 2&#10;Item 3"></textarea>
                                <div class="form-text">
                                    Ví dụ: Nếu sản phẩm là tài khoản game, mỗi dòng là 1 tài khoản với định dạng: username|password
                                </div>
                            </div>
                        </div>

                        <!-- Upload File Tab -->
                        <div class="tab-pane fade" id="upload" role="tabpanel">
                            <div class="mb-3">
                                <label for="itemFile" class="form-label">
                                    <i class="fas fa-file-upload"></i> Chọn file
                                    <small class="text-muted">(Hỗ trợ: .txt, .csv)</small>
                                </label>
                                <input type="file" 
                                       class="form-control" 
                                       id="itemFile" 
                                       name="item_file"
                                       accept=".txt,.csv">
                                <div class="form-text">
                                    <strong>Định dạng file:</strong>
                                    <ul class="mb-0 mt-2">
                                        <li><strong>.txt/.csv:</strong> Mỗi dòng là 1 item</li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Preview area -->
                            <div id="filePreview" style="display: none;">
                                <div class="alert alert-info">
                                    <strong>Xem trước:</strong>
                                    <div id="previewContent" class="mt-2" style="max-height: 200px; overflow-y: auto; background: #f8f9fa; padding: 10px; border-radius: 4px;">
                                    </div>
                                    <small class="text-muted d-block mt-2">
                                        Tổng: <strong id="itemCount">0</strong> items
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Lưu Items
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- CSS cho inline editing -->
<style>
.editable-field {
    min-width: 100px;
}

.editable-field .display-value:hover {
    background-color: #f8f9fa;
    padding: 4px 8px;
    border-radius: 4px;
    transition: all 0.2s;
}

.editable-field input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

.updating-field {
    opacity: 0.6;
    pointer-events: none;
}

.required::after {
    content: " *";
    color: red;
}
</style>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
// Xử lý mở modal Add Item
$('.add-item-btn').click(function() {
    const productId = $(this).data('product-id');
    const productName = $(this).data('product-name');
    
    $('#product_id').val(productId);
    $('#productName').text(productName);
    $('#items').val('');
    $('#itemFile').val('');
    $('#filePreview').hide();
    
    // Reset về tab đầu tiên
    $('#manual-tab').tab('show');
    
    $('#addItemModal').modal('show');
});

// Xử lý preview file khi upload
$('#itemFile').change(function() {
    const file = this.files[0];
    if (!file) {
        $('#filePreview').hide();
        return;
    }

    // Đọc file text/csv
    const reader = new FileReader();
    reader.onload = function(e) {
        const content = e.target.result;
        const lines = content.split('\n').filter(line => line.trim() !== '');
        
        $('#previewContent').html(lines.slice(0, 10).join('<br>') + (lines.length > 10 ? '<br>...' : ''));
        $('#itemCount').text(lines.length);
        $('#filePreview').show();
    };
    reader.readAsText(file);
});

// Xử lý submit form Add Items
$('#addItemForm').submit(function(e) {
    e.preventDefault();
    
    const productId = $('#product_id').val();
    const currentTab = $('.nav-link.active').attr('id');
    
    let formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('product_id', productId);
    formData.append('shop_id', '{{ auth()->user()->shop->id }}');
    
    if (currentTab === 'manual-tab') {
        // Nhập thủ công
        const items = $('#items').val();
        if (!items.trim()) {
            Swal.fire({
                icon: 'error',
                text: 'Vui lòng nhập ít nhất 1 item!',
                timer: 2000,
                showConfirmButton: false
            });
            return;
        }
        formData.append('items', items);
    } else {
        // Upload file
        const file = $('#itemFile')[0].files[0];
        if (!file) {
            Swal.fire({
                icon: 'error',
                text: 'Vui lòng chọn file!',
                timer: 2000,
                showConfirmButton: false
            });
            return;
        }
        formData.append('item_file', file);
    }

    // Hiển thị loading
    Swal.fire({
        title: 'Đang xử lý...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: `/seller/product/${productId}/add-items`,
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                $('#addItemModal').modal('hide');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
                
                // Reset form
                $('#items').val('');
                $('#itemFile').val('');
                $('#filePreview').hide();
            }
        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Lỗi!',
                text: xhr.responseJSON?.message || 'Có lỗi xảy ra khi thêm items!',
                showConfirmButton: true
            });
        }
    });
});

    // Xử lý xóa sản phẩm
    $('.delete-product').click(function (e) {
        e.preventDefault();
        
        let url = $(this).data('url');
        let productId = $(this).data('product-id');
        let row = $(this).closest('tr');
        
        Swal.fire({
            text: "Bạn muốn xóa sản phẩm này?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Xóa",
            cancelButtonText: "Hủy"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false,
                                position: 'top-end',
                                toast: true
                            });
                            
                            row.fadeOut(400, function() {
                                $(this).remove();
                                
                                if ($('tbody tr').length === 0) {
                                    location.reload();
                                }
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            text: xhr.responseJSON?.message || 'Có lỗi xảy ra khi xóa sản phẩm!',
                            showConfirmButton: true
                        });
                    }
                });
            }
        });
    });

    // Xử lý inline editing cho giá và tồn kho
    $('.editable-field').on('click', '.display-value', function() {
        const $field = $(this).closest('.editable-field');
        const $displayValue = $field.find('.display-value');
        const $editValue = $field.find('.edit-value');
        const $input = $editValue.find('input');

        $displayValue.hide();
        $editValue.show();
        $input.focus().select();
    });

    $('.editable-field input').on('blur keypress', function(e) {
        if (e.type === 'blur' || (e.type === 'keypress' && e.which === 13)) {
            e.preventDefault();
            
            const $input = $(this);
            const $field = $input.closest('.editable-field');
            const $displayValue = $field.find('.display-value');
            const $editValue = $field.find('.edit-value');
            
            const productId = $field.data('product-id');
            const field = $field.data('field');
            const newValue = $input.val();
            const originalValue = $input.data('original-value') || $input.val();

            if (parseFloat(newValue) === parseFloat(originalValue)) {
                $editValue.hide();
                $displayValue.show();
                return;
            }

            if (!newValue || parseFloat(newValue) < 0) {
                Swal.fire({
                    icon: 'error',
                    text: 'Giá trị không hợp lệ!',
                    timer: 2000,
                    showConfirmButton: false
                });
                $input.val(originalValue);
                $editValue.hide();
                $displayValue.show();
                return;
            }

            $field.addClass('updating-field');

            $.ajax({
                url: `/seller/product/${productId}/quick-update`,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    field: field,
                    value: newValue
                },
                success: function(response) {
                    if (response.success) {
                        if (field === 'price') {
                            $displayValue.html(`
                                ${response.data.formatted_price}đ
                                <i class="fas fa-edit text-muted ms-1" style="font-size: 0.8em;"></i>
                            `);
                        } else if (field === 'stock') {
                            let badgeClass = 'bg-danger';
                            if (response.data.stock > 10) badgeClass = 'bg-success';
                            else if (response.data.stock > 0) badgeClass = 'bg-warning';
                            
                            $displayValue.html(`
                                <span class="badge ${badgeClass}">${response.data.stock}</span>
                                <i class="fas fa-edit text-muted ms-1" style="font-size: 0.8em;"></i>
                            `);
                        }

                        $input.data('original-value', newValue);

                        Swal.fire({
                            icon: 'success',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false,
                            position: 'top-end',
                            toast: true
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        text: xhr.responseJSON?.message || 'Có lỗi xảy ra!',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    
                    $input.val(originalValue);
                },
                complete: function() {
                    $field.removeClass('updating-field');
                    $editValue.hide();
                    $displayValue.show();
                }
            });
        }
    });

    $('.editable-field input').on('keydown', function(e) {
        if (e.which === 27) {
            const $input = $(this);
            const $field = $input.closest('.editable-field');
            const originalValue = $input.data('original-value') || $input.val();
            
            $input.val(originalValue);
            $field.find('.edit-value').hide();
            $field.find('.display-value').show();
        }
    });

    $('.editable-field input').each(function() {
        $(this).data('original-value', $(this).val());
    });
});
</script>
@endpush