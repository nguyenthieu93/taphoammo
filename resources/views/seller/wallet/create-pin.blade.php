@extends('seller.layout')
@section('title', 'Thiết lập mã PIN')

@section('body')
<div class="page-body">
    <div class="container-xl">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z" />
                                <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" />
                                <path d="M8 11v-4a4 4 0 1 1 8 0v4" />
                            </svg>
                            Thiết lập mã PIN rút tiền
                        </h3>
                    </div>
                    <div class="card-body">
                        @include('shared.flash-message')
                        
                        <div class="alert alert-info mb-4">
                            <h4 class="alert-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                    <path d="M12 9h.01" />
                                    <path d="M11 12h1v4h1" />
                                </svg>
                                Lưu ý quan trọng
                            </h4>
                            <ul class="mb-0">
                                <li>Mã PIN gồm 6 chữ số</li>
                                <li>Mã PIN được sử dụng để xác thực khi rút tiền</li>
                                <li>Không chia sẻ mã PIN với bất kỳ ai</li>
                                <li>Mã PIN chỉ được thiết lập 1 lần duy nhất</li>
                            </ul>
                        </div>
                        
                        <form action="{{ route('user.seller.store-pin') }}" method="POST">
                            @csrf
                            
                            <div class="mb-4">
                                <label class="form-label required">Mã PIN (6 số)</label>
                                <div class="row g-2">
                                    <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin_display[0]" data-pin-input maxlength="1" pattern="[0-9]" required></div>
                                    <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin_display[1]" data-pin-input maxlength="1" pattern="[0-9]" required></div>
                                    <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin_display[2]" data-pin-input maxlength="1" pattern="[0-9]" required></div>
                                    <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin_display[3]" data-pin-input maxlength="1" pattern="[0-9]" required></div>
                                    <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin_display[4]" data-pin-input maxlength="1" pattern="[0-9]" required></div>
                                    <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin_display[5]" data-pin-input maxlength="1" pattern="[0-9]" required></div>
                                </div>
                                <input type="hidden" name="pin" id="pin_value">
                                @error('pin')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label required">Xác nhận mã PIN</label>
                                <div class="row g-2">
                                    <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin_confirm_display[0]" data-pin-confirm-input maxlength="1" pattern="[0-9]" required></div>
                                    <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin_confirm_display[1]" data-pin-confirm-input maxlength="1" pattern="[0-9]" required></div>
                                    <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin_confirm_display[2]" data-pin-confirm-input maxlength="1" pattern="[0-9]" required></div>
                                    <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin_confirm_display[3]" data-pin-confirm-input maxlength="1" pattern="[0-9]" required></div>
                                    <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin_confirm_display[4]" data-pin-confirm-input maxlength="1" pattern="[0-9]" required></div>
                                    <div class="col"><input type="text" class="form-control form-control-lg text-center" name="pin_confirm_display[5]" data-pin-confirm-input maxlength="1" pattern="[0-9]" required></div>
                                </div>
                                <input type="hidden" name="pin_confirmation" id="pin_confirmation_value">
                                @error('pin_confirmation')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('user.seller.dashboard') }}" class="btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l14 0" />
                                        <path d="M5 12l6 6" />
                                        <path d="M5 12l6 -6" />
                                    </svg>
                                    Hủy
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l5 5l10 -10" />
                                    </svg>
                                    Xác nhận
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Auto focus cho PIN
    $('[data-pin-input]').on('input', function(e) {
        let value = $(this).val().replace(/[^\d]/g, '');
        
        if (value.length > 1) {
            let current_index = parseInt($(this).attr('name').split('[')[1].split(']')[0]);
            let values = value.split('');
            
            for (let i = 0; i < values.length && (current_index + i) < 6; i++) {
                $('[name="pin_display[' + (current_index + i) + ']"]').val(values[i]);
            }
            
            let next_index = current_index + values.length;
            if (next_index < 6) {
                $('[name="pin_display[' + next_index + ']"]').focus();
            }
        } else {
            $(this).val(value);
            let current_index = parseInt($(this).attr('name').split('[')[1].split(']')[0]);
            
            if (value && current_index < 5) {
                $('[name="pin_display[' + (current_index + 1) + ']"]').focus();
            }
        }
        
        // Thu thập PIN
        let pin = '';
        for (let i = 0; i < 6; i++) {
            pin += $('[name="pin_display[' + i + ']"]').val();
        }
        $('#pin_value').val(pin);
    });
    
    // Auto focus cho PIN confirmation
    $('[data-pin-confirm-input]').on('input', function(e) {
        let value = $(this).val().replace(/[^\d]/g, '');
        
        if (value.length > 1) {
            let current_index = parseInt($(this).attr('name').split('[')[1].split(']')[0]);
            let values = value.split('');
            
            for (let i = 0; i < values.length && (current_index + i) < 6; i++) {
                $('[name="pin_confirm_display[' + (current_index + i) + ']"]').val(values[i]);
            }
            
            let next_index = current_index + values.length;
            if (next_index < 6) {
                $('[name="pin_confirm_display[' + next_index + ']"]').focus();
            }
        } else {
            $(this).val(value);
            let current_index = parseInt($(this).attr('name').split('[')[1].split(']')[0]);
            
            if (value && current_index < 5) {
                $('[name="pin_confirm_display[' + (current_index + 1) + ']"]').focus();
            }
        }
        
        // Thu thập PIN confirmation
        let pin_confirm = '';
        for (let i = 0; i < 6; i++) {
            pin_confirm += $('[name="pin_confirm_display[' + i + ']"]').val();
        }
        $('#pin_confirmation_value').val(pin_confirm);
    });
    
    // Backspace
    $('[data-pin-input], [data-pin-confirm-input]').on('keydown', function(e) {
        if (e.key === 'Backspace') {
            let current_index = parseInt($(this).attr('name').split('[')[1].split(']')[0]);
            
            if (this.value === '' && current_index > 0) {
                let prefix = $(this).attr('data-pin-input') !== undefined ? 'pin_display' : 'pin_confirm_display';
                $('[name="' + prefix + '[' + (current_index - 1) + ']"]').focus();
            }
        }
    });
    
    // Focus vào ô đầu tiên
    $('[name="pin_display[0]"]').focus();
});
</script>
@endpush
@endsection