@extends('admin.layout')
@section('title', $user->name)

@section('body')
    <div class="modal" id="modal-update-balance" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('admin.members.update-balance', $user->id) }}">
                    <div class="modal-header">
                        <h5 class="modal-title">Điều chỉnh số dư</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label required">Nhập số tiền cần điều chỉnh</label>
                            <input type="text" class="form-control" autocomplete="off" name="amount"/>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ghi chú</label>
                            <textarea class="form-control" name="note"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-auto" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Điều chỉnh</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        Ví tiền chính
                    </h2>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                  <span class="d-none d-sm-inline">
                  </span>
                        <a href="#" class="btn btn-red  d-sm-inline-block" data-bs-toggle="modal"
                           data-bs-target="#modal-update-balance">
                            <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-coins"
                                 width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                 fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                z
                                <path d="M9 14c0 1.657 2.686 3 6 3s6 -1.343 6 -3s-2.686 -3 -6 -3s-6 1.343 -6 3z"/>
                                <path d="M9 14v4c0 1.656 2.686 3 6 3s6 -1.344 6 -3v-4"/>
                                <path
                                    d="M3 6c0 1.072 1.144 2.062 3 2.598s4.144 .536 6 0c1.856 -.536 3 -1.526 3 -2.598c0 -1.072 -1.144 -2.062 -3 -2.598s-4.144 -.536 -6 0c-1.856 .536 -3 1.526 -3 2.598z"/>
                                <path d="M3 6v10c0 .888 .772 1.45 2 2"/>
                                <path d="M3 11c0 .888 .772 1.45 2 2"/>
                            </svg>
                            ĐIỀU CHỈNH SỐ DƯ
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl mt-2">
            <div class="row g-2">
                <div class="col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            THÔNG TIN TÀI KHOẢN
                        </div>
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table" style="width: 100%">
                                <tr>
                                    <th>ID</th>
                                    <td>{{ $user->id }}</td>
                                </tr>
                                <tr>
                                    <th>NAME</th>
                                    <td>{!!  $user->name_with_label !!}</td>
                                </tr>
                                <tr>
                                    <th>ONLINE</th>
                                    <td>{!! $user->is_online_html !!} @if($user->last_activity)({!!  $user->last_activity_human  !!})@endif</td>
                                </tr>
                                <tr>
                                    <th>EMAIL</th>
                                    <td>{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <th>SỐ DƯ</th>
                                    <td>{{ number_format($balance) }} VNĐ</td>
                                </tr>
                                <tr>
                                    <th>TỔNG NẠP</th>
                                    <td>{{ number_format($total_deposit) }} VNĐ</td>
                                </tr>
                                <tr>
                                    <th>PROVIDER ID</th>
                                    <td>{{ $user->provider_user_id }}</td>
                                </tr>

                                <tr>
                                    <th>TRẠNG THÁI</th>
                                    <td>{!! $user->status_html !!}</td>
                                </tr>
                                <tr>
                                    <th>NGÀY THAM GIA</th>
                                    <td>{{ $user->created_at }}</td>
                                </tr>
                                <tr>
                                <th>ĐIỂM UY TÍN</th>
                                <td></td>
                                </tr>

                                <tr>
                                    <th>ĐẶT LẠI MẬT KHẨU</th>
                                    <td><a style="padding:2px" href="{{ route('admin.members.reset-password', $user->id) }}" class="btn btn-success  d-sm-inline-block btn-reset-passwords">
                                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-lock-open">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 11m0 2a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2z" />
                                    <path d="M12 16m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                    <path d="M8 11v-5a4 4 0 0 1 8 0" />
                                </svg>
                            Reset passwords
                        </a></td>
                                </tr>
                                <tr>
                                    <th>OPTIONS</th>
                                    <td>{{ json_encode($user->options) }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            Lịch sử giao dịch
                            <a style="margin-left: 10px" href="/wallet?filter%5Buser_id%5D={{ $user->id }}">[Xem tất
                                cả]</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead>
                                <tr>
                                    <th style="width: 80px">ID</th>
                                    <th>USER ID</th>
                                    <th style="width: 180px">THÀNH VIÊN</th>
                                    <th style="width: 180px">LOẠI GIAO DỊCH</th>
                                    <th style="width: 180px">Trạng thái</th>
                                    <th style="width: 180px">GIÁ TRỊ</th>
                                    <th>Ghi chú</th>
                                    <th style="width: 180px;">Thời gian tạo</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($transactions as $transaction)
                                    <tr>
                                        <td>{{ $transaction->id }}</td>
                                        <td>{{ $transaction->user_id }}</td>
                                        <td>{!! $transaction->user->href  !!} </td>
                                        <td>{{ $transaction->transaction_type_text }}</td>
                                        <td><span
                                                class="badge bg-{{ $transaction->status_color }}">{{ $transaction->status_text }}</span>
                                        </td>
                                        <td><span
                                                style="color: {{ $transaction->color_transaction_type }}">{{ $transaction->amount_text }}</span>
                                        </td>
                                        <td>{{ $transaction->note }}</td>
                                        <td>{{ $transaction->created_at }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('styles')

@endpush
@push('scripts')

    <script src="/assets/libs/litepicker/dist/litepicker.js?1684106062" defer></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            window.Litepicker && (new Litepicker({
                element: document.getElementById('datepicker'),
                buttonText: {
                    previousMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-left -->
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg>`,
                    nextMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-right -->
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg>`,
                },
            }));
        });

    </script>

<script>
        $(document).ready(function () {
            $('.btn-reset-passwords').click(function (e) {
                e.preventDefault();
                let url = $(this).attr('href');
                Swal.fire({
                    title: "Reset Passwords?",
                    text: "Bạn có chắc chắn muốn đặt lại mật khẩu cho tài khoản này không? Hành động này không thể hoàn tác!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Reset Passwords",
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });
        })
    </script>
@endpush

