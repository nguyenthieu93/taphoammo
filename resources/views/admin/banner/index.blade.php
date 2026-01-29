@extends('admin.layout')
@section('title', 'Quản lý Banner')

@push('styles')
<style>
.sortable-ghost {
    opacity: 0.4;
    background: #f1f5f9;
}

.sortable-drag {
    opacity: 1;
    cursor: move;
}

.drag-handle {
    cursor: move;
    color: #64748b;
    padding: 0 8px;
}

.drag-handle:hover {
    color: #1e293b;
}
</style>
@endpush

@section('body')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">Quản lý Banner</h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-create-banner">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 5l0 14"/>
                        <path d="M5 12l14 0"/>
                    </svg>
                    Thêm banner
                </button>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <!-- Banner Chính (Slider) -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M15 10l-4 4l6 6l4 -16l-18 7l4 2l2 6l3 -4"/>
                            </svg>
                            Banner Chính (Slider)
                        </h3>
                        <div class="card-actions">
                            <span class="badge bg-primary">{{ $bannersMain->count() }} banner</span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th style="width: 50px;"></th>
                                    <th style="width: 80px;">STT</th>
                                    <th style="width: 150px;">Ảnh</th>
                                    <th>Tiêu đề</th>
                                    <th style="width: 250px;">Link</th>
                                    <th style="width: 100px;">Trạng thái</th>
                                    <th style="width: 120px;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="sortable-main">
                                @forelse($bannersMain as $banner)
                                    <tr data-id="{{ $banner->id }}">
                                        <td class="drag-handle">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="9" cy="5" r="1"/><circle cx="9" cy="12" r="1"/><circle cx="9" cy="19" r="1"/>
                                                <circle cx="15" cy="5" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="15" cy="19" r="1"/>
                                            </svg>
                                        </td>
                                        <td class="text-muted">{{ $banner->sort_order }}</td>
                                        <td>
                                            <img src="{{ asset('storage/' . $banner->image) }}" 
                                                 alt="{{ $banner->title }}" 
                                                 class="rounded"
                                                 style="width: 120px; height: 60px; object-fit: cover;">
                                        </td>
                                        <td class="fw-bold">{{ $banner->title }}</td>
                                        <td>
                                            @if($banner->link)
                                                <a href="{{ $banner->link }}" target="_blank" class="text-truncate d-block" style="max-width: 250px;" title="{{ $banner->link }}">
                                                    {{ $banner->link }}
                                                </a>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            <label class="form-check form-switch">
                                                <input class="form-check-input toggle-status" 
                                                       type="checkbox" 
                                                       data-id="{{ $banner->id }}"
                                                       {{ $banner->is_active ? 'checked' : '' }}>
                                            </label>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" 
                                                        class="btn btn-sm btn-primary btn-edit" 
                                                        data-id="{{ $banner->id }}"
                                                        title="Sửa">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                                                        <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                                                        <path d="M16 5l3 3"/>
                                                    </svg>
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger btn-delete" 
                                                        data-id="{{ $banner->id }}"
                                                        data-title="{{ $banner->title }}"
                                                        title="Xóa">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M4 7l16 0"/>
                                                        <path d="M10 11l0 6"/>
                                                        <path d="M14 11l0 6"/>
                                                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            Chưa có banner chính nào
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Banner Phụ (Thumbnail) -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M15 8h.01"/>
                                <path d="M3 6a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v12a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3v-12z"/>
                                <path d="M3 16l5 -5c.928 -.893 2.072 -.893 3 0l5 5"/>
                                <path d="M14 14l1 -1c.928 -.893 2.072 -.893 3 0l3 3"/>
                            </svg>
                            Banner Phụ (Thumbnail)
                        </h3>
                        <div class="card-actions">
                            <span class="badge bg-info">{{ $bannersThumb->count() }} banner</span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th style="width: 50px;"></th>
                                    <th style="width: 80px;">STT</th>
                                    <th style="width: 150px;">Ảnh</th>
                                    <th>Tiêu đề</th>
                                    <th style="width: 250px;">Link</th>
                                    <th style="width: 100px;">Trạng thái</th>
                                    <th style="width: 120px;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="sortable-thumb">
                                @forelse($bannersThumb as $banner)
                                    <tr data-id="{{ $banner->id }}">
                                        <td class="drag-handle">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="9" cy="5" r="1"/><circle cx="9" cy="12" r="1"/><circle cx="9" cy="19" r="1"/>
                                                <circle cx="15" cy="5" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="15" cy="19" r="1"/>
                                            </svg>
                                        </td>
                                        <td class="text-muted">{{ $banner->sort_order }}</td>
                                        <td>
                                            <img src="{{ asset('storage/' . $banner->image) }}" 
                                                 alt="{{ $banner->title }}" 
                                                 class="rounded"
                                                 style="width: 120px; height: 60px; object-fit: cover;">
                                        </td>
                                        <td class="fw-bold">{{ $banner->title }}</td>
                                        <td>
                                            @if($banner->link)
                                                <a href="{{ $banner->link }}" target="_blank" class="text-truncate d-block" style="max-width: 250px;" title="{{ $banner->link }}">
                                                    {{ $banner->link }}
                                                </a>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            <label class="form-check form-switch">
                                                <input class="form-check-input toggle-status" 
                                                       type="checkbox" 
                                                       data-id="{{ $banner->id }}"
                                                       {{ $banner->is_active ? 'checked' : '' }}>
                                            </label>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" 
                                                        class="btn btn-sm btn-primary btn-edit" 
                                                        data-id="{{ $banner->id }}"
                                                        title="Sửa">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                                                        <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                                                        <path d="M16 5l3 3"/>
                                                    </svg>
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger btn-delete" 
                                                        data-id="{{ $banner->id }}"
                                                        data-title="{{ $banner->title }}"
                                                        title="Xóa">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M4 7l16 0"/>
                                                        <path d="M10 11l0 6"/>
                                                        <path d="M14 11l0 6"/>
                                                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            Chưa có banner phụ nào
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals giữ nguyên như cũ -->
<!-- Modal Create -->
<div class="modal modal-blur fade" id="modal-create-banner" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="form-create-banner" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Thêm Banner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Ảnh Banner</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                        <small class="form-hint">Định dạng: JPG, PNG, GIF, WEBP. Tối đa: 2MB</small>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label required">Tiêu đề</label>
                        <input type="text" name="title" class="form-control" placeholder="Nhập tiêu đề banner" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Link (URL)</label>
                        <input type="url" name="link" class="form-control" placeholder="https://example.com">
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label required">Loại Banner</label>
                        <select name="type" class="form-select" required>
                            <option value="">-- Chọn loại --</option>
                            @foreach($bannerTypes as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">
                        <span class="spinner-border spinner-border-sm me-2 d-none" role="status"></span>
                        Thêm Banner
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal modal-blur fade" id="modal-edit-banner" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="form-edit-banner">
                @csrf
                <input type="hidden" name="banner_id" id="edit-banner-id">
                <div class="modal-header">
                    <h5 class="modal-title">Sửa Banner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Tiêu đề</label>
                        <input type="text" name="title" id="edit-title" class="form-control" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Link (URL)</label>
                        <input type="url" name="link" id="edit-link" class="form-control" placeholder="https://example.com">
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label required">Loại Banner</label>
                        <select name="type" id="edit-type" class="form-select" required>
                            @foreach($bannerTypes as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">
                        <span class="spinner-border spinner-border-sm me-2 d-none" role="status"></span>
                        Cập nhật
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // Initialize Sortable for main banners
    const sortableMain = new Sortable(document.getElementById('sortable-main'), {
        animation: 150,
        handle: '.drag-handle',
        ghostClass: 'sortable-ghost',
        dragClass: 'sortable-drag',
        onEnd: function(evt) {
            updateBannerOrder('sortable-main');
        }
    });
    
    // Initialize Sortable for thumb banners
    const sortableThumb = new Sortable(document.getElementById('sortable-thumb'), {
        animation: 150,
        handle: '.drag-handle',
        ghostClass: 'sortable-ghost',
        dragClass: 'sortable-drag',
        onEnd: function(evt) {
            updateBannerOrder('sortable-thumb');
        }
    });
    
    // Update banner order after drag & drop
    function updateBannerOrder(tableId) {
        const rows = document.querySelectorAll(`#${tableId} tr[data-id]`);
        const updates = [];
        
        rows.forEach((row, index) => {
            const bannerId = row.getAttribute('data-id');
            const sortOrder = index + 1;
            
            // Update STT display
            row.querySelector('td:nth-child(2)').textContent = sortOrder;
            
            updates.push({
                id: bannerId,
                sort_order: sortOrder
            });
        });
        
        // Send AJAX request
        $.ajax({
            url: '{{ route("admin.banner.batch-update-sort") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                updates: updates
            },
            success: function(response) {
                if (response.success) {
                    // Show subtle success indicator
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true
                    });
                    
                    Toast.fire({
                        icon: 'success',
                        title: 'Đã cập nhật thứ tự'
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: 'Không thể cập nhật thứ tự',
                });
            }
        });
    }
    
    // Create Banner
    $('#form-create-banner').submit(function(e) {
        e.preventDefault();
        
        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');
        const spinner = submitBtn.find('.spinner-border');
        const formData = new FormData(this);
        
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');
        
        submitBtn.prop('disabled', true);
        spinner.removeClass('d-none');
        
        $.ajax({
            url: '{{ route("admin.banner.store") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        const input = form.find(`[name="${key}"]`);
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(value[0]);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: xhr.responseJSON?.message || 'Có lỗi xảy ra',
                    });
                }
            },
            complete: function() {
                submitBtn.prop('disabled', false);
                spinner.addClass('d-none');
            }
        });
    });
    
    // Edit Banner
    $('.btn-edit').click(function() {
        const bannerId = $(this).data('id');
        
        $.ajax({
            url: `/banner/${bannerId}/edit`,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    const banner = response.banner;
                    $('#edit-banner-id').val(banner.id);
                    $('#edit-title').val(banner.title);
                    $('#edit-link').val(banner.link);
                    $('#edit-type').val(banner.type);
                    
                    $('#modal-edit-banner').modal('show');
                }
            }
        });
    });
    
    $('#form-edit-banner').submit(function(e) {
        e.preventDefault();
        
        const form = $(this);
        const bannerId = $('#edit-banner-id').val();
        const submitBtn = form.find('button[type="submit"]');
        const spinner = submitBtn.find('.spinner-border');
        
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');
        
        submitBtn.prop('disabled', true);
        spinner.removeClass('d-none');
        
        $.ajax({
            url: `/banner/${bannerId}/update`,
            type: 'POST',
            data: form.serialize(),
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        const input = form.find(`[name="${key}"]`);
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(value[0]);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: xhr.responseJSON?.message || 'Có lỗi xảy ra',
                    });
                }
            },
            complete: function() {
                submitBtn.prop('disabled', false);
                spinner.addClass('d-none');
            }
        });
    });
    
    // Toggle status
    $('.toggle-status').change(function() {
        const bannerId = $(this).data('id');
        const isChecked = $(this).is(':checked');
        
        $.ajax({
            url: `/banner/${bannerId}/toggle-status`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    
                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: 'Có lỗi xảy ra',
                });
                $('.toggle-status[data-id="' + bannerId + '"]').prop('checked', !isChecked);
            }
        });
    });
    
    // Delete banner
    $('.btn-delete').click(function() {
        const bannerId = $(this).data('id');
        const bannerTitle = $(this).data('title');
        
        Swal.fire({
            title: 'Xác nhận xóa',
            html: `Bạn có chắc muốn xóa banner <strong>${bannerTitle}</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Xóa',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/banner/${bannerId}/delete`,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Thành công!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                $(`tr[data-id="${bannerId}"]`).fadeOut(300, function() {
                                    $(this).remove();
                                });
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Lỗi!',
                            text: 'Có lỗi xảy ra',
                        });
                    }
                });
            }
        });
    });
});
</script>
@endpush