@extends('admin.layout')
@section('title', 'Giao dịch Seller')

@section('body')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">Giao dịch Seller</h2>
            </div>
        </div>
    </div>
</div>

<div class="container-xl mt-4">
    <div class="row">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.seller.transactions-withdraw') }}" method="get">
                    <div class="row g-2 align-items-end">
                        <div class="col-sm-6 col-md-3">
                            @include('admin.partials.input-search-user')
                        </div>
                        <div class="col-sm-6 col-md-2">
                            <input name="filter[created_at]" 
                                   type="date" 
                                   class="form-control"
                                   placeholder="Ngày giao dịch" 
                                   value="{{ request()->input('filter.created_at') }}">
                        </div>
                        <div class="col-sm-6 col-md-2">
                            <select name="filter[transaction_type]" class="form-select" id="select-type">
                                <option value="">Loại giao dịch</option>
                                @foreach(\App\Enums\SellerTransactionTypeEnum::cases() as $type)
                                    <option value="{{ $type->value }}" 
                                        @selected(request()->input('filter.transaction_type') == $type->value)>
                                        {{ \App\Enums\SellerTransactionTypeEnum::getDescription($type) }}  <!-- ✅ ĐÚNG -->
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 col-md-2">
                            <select name="filter[status]" class="form-select" id="select-status">
                                <option value="">Trạng thái</option>
                                <option value="{{ \App\Models\SellerTransaction::$STATUS_PENDING }}" 
                                    @selected(request()->input('filter.status') == \App\Models\SellerTransaction::$STATUS_PENDING)>
                                    Chờ duyệt
                                </option>
                                <option value="{{ \App\Models\SellerTransaction::$STATUS_SUCCESS }}" 
                                    @selected(request()->input('filter.status') == \App\Models\SellerTransaction::$STATUS_SUCCESS)>
                                    Thành công
                                </option>
                                <option value="{{ \App\Models\SellerTransaction::$STATUS_CANCEL }}" 
                                    @selected(request()->input('filter.status') == \App\Models\SellerTransaction::$STATUS_CANCEL)>
                                    Đã hủy
                                </option>
                            </select>
                        </div>
                        <div class="col-auto ms-auto">
                            <a href="{{ route('admin.seller.transactions-withdraw') }}" 
                               class="btn btn-secondary" 
                               style="width: 84px">
                                Làm lại
                            </a>
                            <button class="btn btn-info" type="submit" style="width: 84px">Lọc</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead>
                            <tr>
                                <th style="width: 100px;">ID</th>
                                <th style="width: 150px;">Seller</th>
                                <th style="width: 150px;">Loại GD</th>
                                <th style="width: 120px;">Số tiền</th>
                                <th style="width: 100px;">Phí</th>
                                <th style="width: 120px;">Trạng thái</th>
                                <th style="width: 200px;">Ghi chú</th>
                                <th style="width: 140px;">Thời gian</th>
                                <th style="width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                <tr>
                                    <!-- Giao dịch -->
                                    <td class="text-nowrap">
                                        <div class="fw-bold text-primary">#{{ $transaction->id }}</div>
                                    </td>
                                    
                                    <!-- Seller -->
                                    <td class="text-nowrap">
                                        {!! $transaction->user->href !!}
                                        @if($transaction->user->shop)
                                            <div class="text-muted small">{!! $transaction->user->shop->href !!}</div>
                                        @endif
                                    </td>
                                    
                                    <!-- Loại GD -->
                                    <td>
                                        <span class="badge bg-{{ $transaction->color_transaction_type }}-lt">
                                            {{ $transaction->transaction_type_text }}
                                        </span>
                                    </td>
                                    
                                    <!-- Số tiền -->
                                    <td class="text-nowrap">
                                        <div class="fw-bold text-{{ $transaction->color_transaction_type }}">
                                            {{ $transaction->amount_text }}
                                        </div>
                                    </td>
                                    
                                    <!-- Phí -->
                                    <td class="text-nowrap">
                                        @if($transaction->fee > 0)
                                            <span class="text-danger">{{ number_format($transaction->fee, 0, ',', '.') }}đ</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    
                                    <!-- Trạng thái -->
                                    <td class="text-center">
                                        <span class="badge bg-{{ $transaction->status_color }}">
                                            {{ $transaction->status_text }}
                                        </span>
                                    </td>
                                    
                                    <!-- Ghi chú -->
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;" title="{{ $transaction->note }}">
                                            {{ $transaction->note ?: '—' }}
                                        </div>
                                    </td>
                                    
                                    <!-- Thời gian -->
                                    <td class="text-nowrap text-muted small">
                                        <div class="mb-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z"/>
                                                <path d="M16 3v4"/><path d="M8 3v4"/><path d="M4 11h16"/>
                                            </svg>
                                            {{ $transaction->created_at->format('d/m/Y H:i') }}
                                        </div>
                                        @if($transaction->updated_at != $transaction->created_at)
                                        <div class="text-muted">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                                <path d="M12 7l0 5l3 3"/>
                                            </svg>
                                            {{ $transaction->updated_at->format('d/m/Y H:i') }}
                                        </div>
                                        @endif
                                    </td>
                                    
                                    <!-- Action -->
                                    <td class="text-center">
                                        @if($transaction->status == \App\Models\SellerTransaction::$STATUS_PENDING)
                                            <div class="btn-group" role="group">
                                                <button type="button" 
                                                        class="btn btn-sm btn-success approve-btn"
                                                        data-transaction-id="{{ $transaction->id }}"
                                                        data-amount="{{ $transaction->amount_formatted }}"
                                                        title="Phê duyệt">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M5 12l5 5l10 -10"/>
                                                    </svg>
                                                    Duyệt
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger reject-btn"
                                                        data-transaction-id="{{ $transaction->id }}"
                                                        data-amount="{{ $transaction->amount_formatted }}"
                                                        title="Từ chối">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M18 6l-12 12"/><path d="M6 6l12 12"/>
                                                    </svg>
                                                    Từ chối
                                                </button>
                                            </div>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        Không có giao dịch nào
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer d-flex align-items-center">
                    {!! $transactions->appends(request()->input())->links() !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
<style>
.text-truncate {
    display: inline-block;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('#select-type').select2({
        placeholder: 'Chọn loại giao dịch'
    });
    
    $('#select-status').select2({
        placeholder: 'Chọn trạng thái'
    });

    // Phê duyệt
    $('.approve-btn').click(function() {
        const transactionId = $(this).data('transaction-id');
        const amount = $(this).data('amount');
        
        Swal.fire({
            title: 'Xác nhận phê duyệt',
            html: `Bạn có chắc muốn phê duyệt giao dịch #${transactionId}?<br><strong>Số tiền: ${amount}</strong>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2fb344',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Phê duyệt',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = $('<form>', {
                    method: 'POST',
                    action: '{{ route("admin.seller.transactions.update-status", ":id") }}'.replace(':id', transactionId)
                });
                
                form.append($('<input>', {
                    type: 'hidden',
                    name: '_token',
                    value: '{{ csrf_token() }}'
                }));
                
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'status',
                    value: '{{ \App\Models\SellerTransaction::$STATUS_SUCCESS }}'
                }));
                
                $('body').append(form);
                form.submit();
            }
        });
    });

    // Từ chối
    $('.reject-btn').click(function() {
        const transactionId = $(this).data('transaction-id');
        const amount = $(this).data('amount');
        
        Swal.fire({
            title: 'Xác nhận từ chối',
            html: `Bạn có chắc muốn từ chối giao dịch #${transactionId}?<br><strong>Số tiền ${amount} sẽ được hoàn lại</strong>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Từ chối',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = $('<form>', {
                    method: 'POST',
                    action: '{{ route("admin.seller.transactions.update-status", ":id") }}'.replace(':id', transactionId)
                });
                
                form.append($('<input>', {
                    type: 'hidden',
                    name: '_token',
                    value: '{{ csrf_token() }}'
                }));
                
                form.append($('<input>', {
                    type: 'hidden',
                    name: 'status',
                    value: '{{ \App\Models\SellerTransaction::$STATUS_CANCEL }}'
                }));
                
                $('body').append(form);
                form.submit();
            }
        });
    });
});
</script>
@endpush