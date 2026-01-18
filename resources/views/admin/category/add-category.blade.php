@extends('admin.layout')
@section('title', 'Thêm danh mục')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    Quản lý danh mục
                </div>
                <h2 class="page-title">
                    Thêm danh mục mới
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('admin.category.index') }}" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-left">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M5 12l14 0"/>
                            <path d="M5 12l6 6"/>
                            <path d="M5 12l6 -6"/>
                        </svg>
                        Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                {{-- Flash Messages --}}
                @include('shared.flash-message')

                <form action="{{ route('admin.category.store-category') }}" method="POST" autocomplete="off">
                    @csrf

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Thông tin danh mục</h3>
                        </div>
                        <div class="card-body">
                            
                            {{-- Tên danh mục --}}
                            <div class="mb-3">
                                <label class="form-label required">Tên danh mục</label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       name="name" 
                                       id="name"
                                       value="{{ old('name') }}"
                                       placeholder="VD: Tài khoản TikTok"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-hint">Tên hiển thị của danh mục</small>
                            </div>

                            {{-- Alias --}}
                            <div class="mb-3">
                                <label class="form-label required">Alias (URL thân thiện)</label>
                                <input type="text" 
                                       class="form-control @error('alias') is-invalid @enderror" 
                                       name="alias" 
                                       id="alias"
                                       value="{{ old('alias') }}"
                                       placeholder="VD: account-tiktok"
                                       required>
                                @error('alias')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-hint">
                                    Chỉ sử dụng chữ thường, số và dấu gạch ngang. 
                                    <a href="#" id="generateAlias" class="link-primary">Tự động tạo từ tên</a>
                                </small>
                            </div>

                            {{-- Loại danh mục --}}
                            <div class="mb-3">
                                <label class="form-label required">Loại danh mục</label>
                                <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="">-- Chọn loại danh mục --</option>
                                    @foreach($type_category as $key => $value)
                                        <option value="{{ $key }}" {{ old('type') == $key ? 'selected' : '' }}>
                                            {{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-hint">Chọn nhóm danh mục phù hợp</small>
                            </div>

                        </div>
                        <div class="card-footer text-end">
                            <div class="d-flex">
                                <a href="{{ route('admin.category.index') }}" class="btn btn-link">Hủy</a>
                                <button type="submit" class="btn btn-primary ms-auto">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-check">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l5 5l10 -10"/>
                                    </svg>
                                    Thêm danh mục
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto generate alias from name
    const nameInput = document.getElementById('name');
    const aliasInput = document.getElementById('alias');
    const generateAliasBtn = document.getElementById('generateAlias');

    // Function to convert to slug
    function stringToSlug(str) {
        // Chuyển thành chữ thường
        str = str.toLowerCase();

        // Xóa dấu tiếng Việt
        str = str.replace(/á|à|ả|ạ|ã|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ/gi, 'a');
        str = str.replace(/é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ/gi, 'e');
        str = str.replace(/i|í|ì|ỉ|ĩ|ị/gi, 'i');
        str = str.replace(/ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ/gi, 'o');
        str = str.replace(/ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự/gi, 'u');
        str = str.replace(/ý|ỳ|ỷ|ỹ|ỵ/gi, 'y');
        str = str.replace(/đ/gi, 'd');

        // Xóa ký tự đặc biệt
        str = str.replace(/[^a-z0-9\s-]/g, '');

        // Xóa khoảng trắng thừa
        str = str.replace(/\s+/g, '-');

        // Xóa dấu gạch ngang thừa
        str = str.replace(/-+/g, '-');
        str = str.replace(/^-+/, '');
        str = str.replace(/-+$/, '');

        return str;
    }

    // Auto generate on button click
    generateAliasBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (nameInput.value) {
            aliasInput.value = stringToSlug(nameInput.value);
        }
    });

    // Auto generate when typing name (if alias is empty)
    nameInput.addEventListener('input', function() {
        if (!aliasInput.value || aliasInput.value === stringToSlug(this.dataset.oldValue || '')) {
            aliasInput.value = stringToSlug(this.value);
        }
        this.dataset.oldValue = this.value;
    });
});
</script>
@endsection