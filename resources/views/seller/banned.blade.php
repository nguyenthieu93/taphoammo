@extends('user.layout')
@section('title', 'Shop đã bị khóa')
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
                            <span class="avatar avatar-xl bg-danger-lt rounded-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-ban" width="48" height="48" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                    <path d="M5.7 5.7l12.6 12.6" />
                                </svg>
                            </span>
                        </div>

                        <!-- Title & Description -->
                        <h2 class="mb-3 text-danger">Shop đã bị khóa</h2>
                        <p class="text-muted mb-4">
                            Shop của bạn đã bị khóa do vi phạm chính sách của nền tảng.<br>
                            Vui lòng liên hệ bộ phận hỗ trợ để biết thêm chi tiết.
                        </p>

                        <!-- Status Badge -->
                        <div class="mb-4">
                            <span class="badge badge-outline text-danger fs-4 px-3 py-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 9v4" />
                                    <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z" />
                                    <path d="M12 16h.01" />
                                </svg>
                                Shop bị khóa
                            </span>
                        </div>

                        @if($shop->canceled_at)
                        <div class="text-muted small">
                            Ngày khóa: {{ $shop->canceled_at->format('d/m/Y H:i') }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Reason Card -->
            <div class="col-12 col-md-10 col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-danger-lt">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 9v4" />
                                <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z" />
                                <path d="M12 16h.01" />
                            </svg>
                            Lý do khóa shop
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-danger mb-3" role="alert">
                            <h4 class="alert-title">Vi phạm chính sách</h4>
                            <div class="text-muted">
                                Shop của bạn đã vi phạm một hoặc nhiều điều khoản sử dụng của chúng tôi. 
                                Các vi phạm có thể bao gồm:
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <span class="badge bg-red-lt me-3 mt-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M18 6l-12 12" />
                                            <path d="M6 6l12 12" />
                                        </svg>
                                    </span>
                                    <div>
                                        <strong>Bán hàng giả, hàng nhái</strong>
                                        <p class="text-muted mb-0">Bán sản phẩm không rõ nguồn gốc, vi phạm bản quyền</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <span class="badge bg-red-lt me-3 mt-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M18 6l-12 12" />
                                            <path d="M6 6l12 12" />
                                        </svg>
                                    </span>
                                    <div>
                                        <strong>Lừa đảo khách hàng</strong>
                                        <p class="text-muted mb-0">Không giao hàng, giao sai hàng, không hoàn tiền</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <span class="badge bg-red-lt me-3 mt-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M18 6l-12 12" />
                                            <path d="M6 6l12 12" />
                                        </svg>
                                    </span>
                                    <div>
                                        <strong>Nhiều khiếu nại từ khách hàng</strong>
                                        <p class="text-muted mb-0">Tỷ lệ khiếu nại, hoàn tiền cao bất thường</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <span class="badge bg-red-lt me-3 mt-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M18 6l-12 12" />
                                            <path d="M6 6l12 12" />
                                        </svg>
                                    </span>
                                    <div>
                                        <strong>Vi phạm pháp luật</strong>
                                        <p class="text-muted mb-0">Bán hàng cấm, hàng trái phép theo quy định</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Next Steps Card -->
            <div class="col-12 col-md-10 col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-azure-lt">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"></path>
                                <path d="M12 9h.01"></path>
                                <path d="M11 12h1v4h1"></path>
                            </svg>
                            Bước tiếp theo
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <span class="badge bg-azure-lt me-3 mt-1">1</span>
                                    <div>
                                        <strong>Liên hệ bộ phận hỗ trợ</strong>
                                        <p class="text-muted mb-0">Gửi yêu cầu khiếu nại để được giải thích chi tiết</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <span class="badge bg-azure-lt me-3 mt-1">2</span>
                                    <div>
                                        <strong>Cung cấp chứng từ</strong>
                                        <p class="text-muted mb-0">Nếu có sai sót, hãy gửi chứng từ chứng minh</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <span class="badge bg-azure-lt me-3 mt-1">3</span>
                                    <div>
                                        <strong>Cam kết cải thiện</strong>
                                        <p class="text-muted mb-0">Cam kết tuân thủ đầy đủ chính sách nếu được mở khóa</p>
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
                                <a href="{{ route('user.contact') }}" class="btn btn-danger w-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 9h8" />
                                        <path d="M8 13h6" />
                                        <path d="M18 4a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-5l-5 3v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12z" />
                                    </svg>
                                    Liên hệ hỗ trợ ngay
                                </a>
                            </div>
                            <div class="col-12 col-sm-6">
                                <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary w-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l14 0" />
                                        <path d="M5 12l6 6" />
                                        <path d="M5 12l6 -6" />
                                    </svg>
                                    Về trang chủ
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