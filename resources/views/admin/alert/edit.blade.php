@extends('admin.layout')
@section('title', 'Cập nhật thông báo')

@section('body')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        Cập nhật thông báo
                    </h2>
                </div>

            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">
            <div class="row">
                <div class="col-12">
                    @include('shared.flash-message')
                </div>
                <div class="col-12">
                    <form class="card" method="post" action="{{ route('admin.alerts.update', $alert->id) }}" id="frm">
                        {{ csrf_field() }}
                        <div class="card-header">
                            <h3 class="card-title">Cập nhật thông báo</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label required">Tiêu đề</label>
                                <input type="text" class="form-control" name="title" value="{{ old('title', $alert->title) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nội dung</label>
                                <textarea class="form-control" rows="10"
                                          placeholder="Gửi danh sách link, mỗi link một dòng "
                                          name="content" id="content">{!! old('content', $alert->content) !!}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kích hoạt</label>
                                <label class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" {{ $alert->is_active ? 'checked' : '' }} name="is_active">
                                    <span class="form-check-label">Hiển thị</span>
                                </label>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ghim trang chủ</label>
                                <label class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox"  {{ $alert->is_pin ? 'checked' : '' }} name="is_pin">
                                    <span class="form-check-label">Ghim</span>
                                </label>
                            </div>

                        </div>
                        <div class="card-footer text-end">
                            <button type="submit" class="btn btn-primary" id="btn-submit">
                                LƯU
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <style>  
        .CodeMirror {z-index: unset;}
        </style>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/simplemde/latest/simplemde.min.css">
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#summernote').summernote({
                height: 200
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/simplemde/latest/simplemde.min.js"></script>

<script>
    $(document).ready(function() {
        let editor = new SimpleMDE({ element: document.getElementById("content") });
        $('#btn-submit').click(function (e) {
            e.preventDefault();
            $('#content').val(editor.value());
            $('#frm').submit();
        })
    });
</script>
@endpush
