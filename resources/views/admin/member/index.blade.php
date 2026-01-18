@extends('admin.layout')
@section('title', 'Danh sách thành viên')

@section('body')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        Danh sách thành viên
                    </h2>
                </div>

            </div>
        </div>
    </div>
    <div class="container-xl mt-4">
        <div class="row">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.members.index') }}" method="get">
                        <div class="row g-2">
                            <label class="form-label"></label>
                            <div class="col-sm-6 col-md-4">
                            @include('admin.partials.input-search-user')
                            </div>
                            <div class="col-sm-6 col-md-4">
                                <select name="filter[status]" class="form-select" >
                                    <option value="">Trạng thái</option>
                                    @foreach(\App\Models\User::$statuses as $key => $status)
                                        <option value="{{ $key }}" @selected($key === request()->input('filter.status'))>{{ $status }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <a href="{{ route('admin.members.index') }}" class="btn btn-secondary  mb-md-0"
                                   style="width: 84px">Làm lại</a>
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
                        <table class="table table-vcenter card-table" style="width: 100%">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>TÊN</th>
                                <th>EMAIL</th>
                                <th>SỐ DƯ</th>
                                <th>TRẠNG THÁI</th>
                                <th style="width: 220px">ONLINE</th>
                                <th style="width: 250px">Tạo lúc</th>
                                <th style="width: 200px"></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($users as $index =>  $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td class="text-nowrap"><a href="{{ route('admin.members.show', $user->id) }}">{!!  $user->name_with_label  !!}</a></td>
                                    <td class="text-nowrap">{!!  $user->email  !!}</td>
                                    <td class="text-nowrap">{!!  $user->wallet->balance_formatted  !!}</td>
                                    <td>{!!  $user->status_html  !!}</td>
                                    <td class="text-nowrap">{!! $user->is_online_html !!} @if($user->last_activity)({!!  $user->last_activity_human  !!})@endif </td>
                                    <td class="text-nowrap">{{ $user->created_at }}</td>
                                    <td class="text-nowrap">
                                        <a class="btn btn-sm btn-indigo" href="{{ route('admin.members.show', [$user->id]) }}">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="icon icon-tabler icon-tabler-id" width="24" height="24"
                                                 viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                 fill="none"
                                                 stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path
                                                        d="M3 4m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v10a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z"></path>
                                                <path d="M9 10m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                                                <path d="M15 8l2 0"></path>
                                                <path d="M15 12l2 0"></path>
                                                <path d="M7 16l10 0"></path>
                                            </svg>
                                            Chi tiết
                                        </a>
                                        <a class="btn btn-sm btn-info open-chat" href="#" data-user-id="{{ $user->id }}" data-chat="">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-brand-hipchat">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M17.802 17.292s.077 -.055 .2 -.149c1.843 -1.425 3 -3.49 3 -5.789c0 -4.286 -4.03 -7.764 -9 -7.764c-4.97 0 -9 3.478 -9 7.764c0 4.288 4.03 7.646 9 7.646c.424 0 1.12 -.028 2.088 -.084c1.262 .82 3.104 1.493 4.716 1.493c.499 0 .734 -.41 .414 -.828c-.486 -.596 -1.156 -1.551 -1.416 -2.29z"></path>
                                                <path d="M7.5 13.5c2.5 2.5 6.5 2.5 9 0"></path>
                                            </svg>
                                            Chat
                                        </a>

                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer d-flex align-items-center">
                        {!! $users->appends(request()->input())->links() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel">
        <div class="offcanvas-header">
            <h2 class="offcanvas-title" id="offcanvasEndLabel">Chi tiết đơn hàng</h2>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div id="detail-order"></div>
            <div class="mt-3">
                <button class="btn btn-primary" type="button" data-bs-dismiss="offcanvas">
                    Đóng
                </button>
            </div>
        </div>
    </div>

@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#select-states').select2();

            $(document).on('click', '.open-chat', function (e) {
                e.preventDefault();
                let user_id = $(this).data('user-id');
                let data_chat = $(this).data('chat');
                $('#show_chat_id').val(user_id);
                $('#data_chat').val(JSON.stringify(data_chat));
                console.log('data_chat', data_chat)
            })
        });

        $(document).on('click', '.show-detail-order', function (e) {
            e.preventDefault();
            let order_id = $(this).closest('tr').find('td:first').text();
            $.ajax({
                url: '/orders/' + order_id,
                method: 'get',
                success: function (response) {
                    $('#detail-order').html(response);
                }
            })
        })
    </script>
@endpush
