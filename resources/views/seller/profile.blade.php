@extends('seller.layout')
@section('title', __('Thông tin nhà bán hàng'))

@section('body')
<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Chỉnh sửa thông tin shop</h3>
                    </div>
                    <div class="card-body">
                        @include('shared.flash-message')
                        
                        <form action="{{ route('user.seller.updateProfile') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Tên shop -->
                            <div class="mb-3">
                                <label class="form-label required">Tên shop</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       name="name" value="{{ old('name', $shop->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Slug -->
                            <div class="mb-3">
                                <label class="form-label required">Slug</label>
                                <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                       name="slug" value="{{ old('slug', $shop->slug) }}" required>
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Mô tả -->
                            <div class="mb-3">
                                <label class="form-label">Mô tả</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          name="description" rows="4">{{ old('description', $shop->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Logo hiện tại -->
                            @if($shop->logo)
                            <div class="mb-3">
                                <label class="form-label">Logo hiện tại</label>
                                <div class="d-flex align-items-center">
                                    <img src="{{ Storage::url($shop->logo) }}" alt="Logo" class="avatar avatar-lg me-3">
                                </div>
                            </div>
                            @endif

                            <!-- Upload logo mới -->
                            <div class="mb-3">
                                <label class="form-label">{{ $shop->logo ? 'Thay đổi logo' : 'Upload logo' }}</label>
                                <input type="file" 
                                       class="form-control @error('logo') is-invalid @enderror" 
                                       name="logo" 
                                       accept="image/*"
                                       id="logoInput">
                                <small class="form-hint">Định dạng: jpeg, png, jpg, gif. Tối đa 2MB</small>
                                @error('logo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                
                                {{-- Logo Preview --}}
                                <div class="mt-3" id="logoPreview" style="display: none;">
                                    <img src="" alt="Logo Preview" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                                </div>
                            </div>

                            <!-- Contact Information -->
                            <div class="mb-3">
                                <label class="form-label">Thông tin liên hệ</label>
                                
                                <div id="contactContainer">
                                    @php
                                        if (old('contact')) {
                                            $existingContacts = old('contact');
                                        } else {
                                            $existingContacts = is_array($shop->contact) ? $shop->contact : [];
                                        }
                                        
                                        if (empty($existingContacts)) {
                                            $existingContacts = [['type' => '', 'value' => '']];
                                        }
                                    @endphp
                                    
                                    @foreach($existingContacts as $index => $contact)
                                    <div class="contact-item mb-3 pb-3 border-bottom" data-index="{{ $index }}">
                                        <div class="row align-items-end">
                                            <div class="col-md-4">
                                                <label class="form-label">Loại liên hệ</label>
                                                <select class="form-select" name="contact[{{ $index }}][type]">
                                                    <option value="">Chọn loại</option>
                                                    <option value="facebook" {{ ($contact['type'] ?? '') == 'facebook' ? 'selected' : '' }}>Facebook</option>
                                                    <option value="telegram" {{ ($contact['type'] ?? '') == 'telegram' ? 'selected' : '' }}>Telegram</option>
                                                    <option value="zalo" {{ ($contact['type'] ?? '') == 'zalo' ? 'selected' : '' }}>Zalo</option>
                                                    <option value="phone" {{ ($contact['type'] ?? '') == 'phone' ? 'selected' : '' }}>Điện thoại</option>
                                                    <option value="email" {{ ($contact['type'] ?? '') == 'email' ? 'selected' : '' }}>Email</option>
                                                    <option value="website" {{ ($contact['type'] ?? '') == 'website' ? 'selected' : '' }}>Website</option>
                                                </select>
                                            </div>
                                            <div class="col-md-7">
                                                <label class="form-label">Thông tin liên hệ</label>
                                                <input type="text" 
                                                       class="form-control" 
                                                       name="contact[{{ $index }}][value]"
                                                       value="{{ $contact['value'] ?? '' }}"
                                                       placeholder="Nhập thông tin liên hệ">
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" 
                                                        class="btn btn-icon btn-danger remove-contact" 
                                                        style="{{ count($existingContacts) <= 1 ? 'display: none;' : '' }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M18 6l-12 12"/>
                                                        <path d="M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>

                                <button type="button" class="btn btn-outline-primary" id="addContactBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 5l0 14"/>
                                        <path d="M5 12l14 0"/>
                                    </svg>
                                    Thêm liên hệ
                                </button>
                            </div>

                            <!-- Trạng thái shop -->
                            <div class="mb-3">
                                <label class="form-label">Trạng thái hoạt động</label>
                                <label class="form-check form-switch">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="shop-status-toggle"
                                           {{ $shop->status == 1 ? 'checked' : '' }}
                                           data-url="{{ route('user.seller.change-status') }}">
                                    <span class="form-check-label" id="status-label">
                                        {{ $shop->status == 1 ? 'Đang hoạt động' : 'Tạm ngưng' }}
                                    </span>
                                </label>
                                <small class="form-hint">Bật/tắt để thay đổi trạng thái shop</small>
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('user.seller.dashboard') }}" class="btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l14 0"/>
                                        <path d="M5 12l6 6"/>
                                        <path d="M5 12l6 -6"/>
                                    </svg>
                                    Hủy
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l5 5l10 -10"/>
                                    </svg>
                                    Cập nhật
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let contactIndex = {{ count($existingContacts) }};

    const logoInput = document.getElementById('logoInput');
    const logoPreview = document.getElementById('logoPreview');

    if (logoInput) {
        logoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    logoPreview.querySelector('img').src = e.target.result;
                    logoPreview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });
    }

    const addContactBtn = document.getElementById('addContactBtn');
    const contactContainer = document.getElementById('contactContainer');

    addContactBtn.addEventListener('click', function() {
        const firstContact = contactContainer.querySelector('.contact-item');
        const newContact = firstContact.cloneNode(true);
        
        newContact.setAttribute('data-index', contactIndex);
        
        newContact.querySelectorAll('select, input').forEach(field => {
            const name = field.getAttribute('name');
            if (name) {
                const newName = name.replace(/\[\d+\]/, `[${contactIndex}]`);
                field.setAttribute('name', newName);
                field.value = '';
            }
        });
        
        newContact.querySelector('.remove-contact').style.display = '';
        
        contactContainer.appendChild(newContact);
        contactIndex++;

        updateRemoveButtons();
    });

    contactContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-contact')) {
            e.target.closest('.contact-item').remove();
            updateRemoveButtons();
        }
    });

    function updateRemoveButtons() {
        const contacts = contactContainer.querySelectorAll('.contact-item');
        contacts.forEach((contact) => {
            const removeBtn = contact.querySelector('.remove-contact');
            removeBtn.style.display = contacts.length > 1 ? '' : 'none';
        });
    }

    // Toggle status
    const statusToggle = document.getElementById('shop-status-toggle');
    statusToggle.addEventListener('change', function(e) {
        e.preventDefault();
        const url = this.dataset.url;
        const label = document.getElementById('status-label');
        const toggle = this;
        const currentStatus = toggle.checked;
        
        Swal.fire({
            title: 'Xác nhận thay đổi',
            text: currentStatus ? 'Bạn muốn mở shop?' : 'Bạn muốn tạm ngưng shop?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Đồng ý',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(url, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        label.textContent = data.status == 1 ? 'Đang hoạt động' : 'Tạm ngưng';
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Thành công!',
                            text: data.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    toggle.checked = !toggle.checked;
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: 'Có lỗi xảy ra. Vui lòng thử lại!'
                    });
                });
            } else {
                toggle.checked = !toggle.checked;
            }
        });
    });
});
</script>
@endpush
@endsection