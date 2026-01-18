@extends('user.layout')
@section('title', 'Chờ duyệt' )
@section('body')
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <!-- Main Card -->
                <div class="card card-md shadow-sm">
                    <div class="card-body text-center py-5">
                        <!-- Icon -->
                        <div class="mb-4">
                            <span class="avatar avatar-xl bg-primary-lt rounded-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-clock-hour-4" width="48" height="48" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                    <path d="M12 12l3 2" />
                                    <path d="M12 7v5" />
                                </svg>
                            </span>
                        </div>

                        <!-- Title & Description -->
                        <h2 class="mb-3">Shop đang chờ kích hoạt</h2>
                        <p class="text-muted mb-4">
                            Shop của bạn đang được đội ngũ quản trị xem xét và phê duyệt.<br>
                            Thời gian xử lý: <strong class="text-primary">24-48 giờ</strong>
                        </p>

                        <!-- Status Badge -->
                        <div class="mb-4">
                            <span class="badge badge-outline text-warning fs-4 px-3 py-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-hourglass" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M6.5 7h11" />
                                    <path d="M6.5 17h11" />
                                    <path d="M6 20v-2a6 6 0 1 1 12 0v2a1 1 0 0 1 -1 1h-10a1 1 0 0 1 -1 -1z" />
                                    <path d="M6 4v2a6 6 0 1 0 12 0v-2a1 1 0 0 0 -1 -1h-10a1 1 0 0 0 -1 1z" />
                                </svg>
                                Đang chờ xét duyệt
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Card -->
            <div class="col-12 col-md-10 col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary-lt">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"></path>
                                <path d="M12 9h.01"></path>
                                <path d="M11 12h1v4h1"></path>
                            </svg>
                            Lưu ý quan trọng
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <span class="badge bg-azure-lt me-3 mt-1">1</span>
                                    <div>
                                        <strong>Kiểm tra thông tin</strong>
                                        <p class="text-muted mb-0">Đảm bảo thông tin shop đã điền đầy đủ và chính xác</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <span class="badge bg-azure-lt me-3 mt-1">2</span>
                                    <div>
                                        <strong>Theo dõi email</strong>
                                        <p class="text-muted mb-0">Kiểm tra email thường xuyên để nhận thông báo kích hoạt</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <span class="badge bg-azure-lt me-3 mt-1">3</span>
                                    <div>
                                        <strong>Hỗ trợ</strong>
                                        <p class="text-muted mb-0">Liên hệ hỗ trợ nếu quá 48 giờ chưa được duyệt</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="col-12 col-md-10 col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <a href="{{ route('user.create-shop.edit', ['id' => $shop->id]) }}" class="btn btn-primary w-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                        <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                        <path d="M16 5l3 3" />
                                    </svg>
                                    Chỉnh sửa thông tin
                                </a>
                            </div>
                            <div class="col-12 col-sm-6">
                                <a href="{{ route('user.contact') }}" class="btn btn-outline-primary w-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 9h8" />
                                        <path d="M8 13h6" />
                                        <path d="M18 4a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-5l-5 3v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12z" />
                                    </svg>
                                    Liên hệ hỗ trợ
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .page-body {
        padding: 3rem 0;
        min-height: calc(100vh - 200px);
    }
    .card {
        border: none;
    }
    .avatar-xl {
        width: 5rem;
        height: 5rem;
        font-size: 2rem;
    }
    .badge.fs-4 {
        font-size: 1rem !important;
    }
</style>
@endsection