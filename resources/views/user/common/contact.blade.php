@extends('user.layout')

@section('title', 'Liên hệ')

@section('body')
<div class="page-body">
    <div class="container-xl">
        <!-- Page Header -->
        <div class="page-header d-print-none mb-4">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="page-pretitle">Hỗ trợ khách hàng</div>
                    <h2 class="page-title">Liên hệ với chúng tôi</h2>
                </div>
            </div>
        </div>

        <div class="row row-cards">
            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="card card-lg">
                    <div class="card-body">
                        <h3 class="card-title mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-send me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M10 14l11 -11" />
                                <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                            </svg>
                            Gửi tin nhắn cho chúng tôi
                        </h3>

                        <form action="" method="POST" id="contactForm">
                            @csrf

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label required">Họ tên</label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           name="name" 
                                           value="{{ old('name', auth()->user()->name ?? '') }}"
                                           placeholder="Nhập họ tên của bạn"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label required">Email</label>
                                    <input type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           name="email" 
                                           value="{{ old('email', auth()->user()->email ?? '') }}"
                                           placeholder="email@example.com"
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Chủ đề</label>
                                <select class="form-select @error('subject') is-invalid @enderror" name="subject" required>
                                    <option value="">Chọn chủ đề...</option>
                                    <option value="general" {{ old('subject') == 'general' ? 'selected' : '' }}>Câu hỏi chung</option>
                                    <option value="technical" {{ old('subject') == 'technical' ? 'selected' : '' }}>Hỗ trợ kỹ thuật</option>
                                    <option value="payment" {{ old('subject') == 'payment' ? 'selected' : '' }}>Vấn đề thanh toán</option>
                                    <option value="shop" {{ old('subject') == 'shop' ? 'selected' : '' }}>Quản lý gian hàng</option>
                                    <option value="product" {{ old('subject') == 'product' ? 'selected' : '' }}>Sản phẩm/Dịch vụ</option>
                                    <option value="complaint" {{ old('subject') == 'complaint' ? 'selected' : '' }}>Khiếu nại</option>
                                    <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>Khác</option>
                                </select>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Nội dung</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" 
                                          name="message" 
                                          rows="8"
                                          placeholder="Nhập nội dung tin nhắn của bạn..."
                                          required>{{ old('message') }}</textarea>
                                <small class="form-hint">Vui lòng mô tả chi tiết vấn đề của bạn</small>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-clock me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                        <path d="M12 7v5l3 3" />
                                    </svg>
                                    Phản hồi trong 24-48 giờ
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M10 14l11 -11" />
                                        <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                                    </svg>
                                    Gửi tin nhắn
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Contact Info Sidebar -->
            <div class="col-lg-4">
                <!-- Contact Methods -->
                <div class="card mb-3">
                    <div class="card-body">
                        <h3 class="card-title mb-3">Thông tin liên hệ</h3>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-start">
                                <div class="me-3">
                                    <span class="avatar avatar-md bg-primary-lt">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                                            <path d="M3 7l9 6l9 -6" />
                                        </svg>
                                    </span>
                                </div>
                                <div>
                                    <div class="text-muted mb-1">Email</div>
                                    <a href="mailto:support@taphoammo.com" class="text-reset">support@taphoammo.com</a>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex align-items-start">
                                <div class="me-3">
                                    <span class="avatar avatar-md bg-success-lt">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
                                        </svg>
                                    </span>
                                </div>
                                <div>
                                    <div class="text-muted mb-1">Hotline</div>
                                    <a href="tel:1900xxxx" class="text-reset">1900 xxxx</a>
                                    <div class="text-muted small">8:00 - 22:00 hàng ngày</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex align-items-start">
                                <div class="me-3">
                                    <span class="avatar avatar-md bg-info-lt">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                                        </svg>
                                    </span>
                                </div>
                                <div>
                                    <div class="text-muted mb-1">Telegram</div>
                                    <a href="https://t.me/taphoammo" target="_blank" class="text-reset">@taphoammo</a>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex align-items-start">
                                <div class="me-3">
                                    <span class="avatar avatar-md bg-facebook-lt">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M7 10v4h3v7h4v-7h3l1 -4h-4v-2a1 1 0 0 1 1 -1h3v-4h-3a5 5 0 0 0 -5 5v2h-3" />
                                        </svg>
                                    </span>
                                </div>
                                <div>
                                    <div class="text-muted mb-1">Facebook</div>
                                    <a href="https://fb.com/taphoammo" target="_blank" class="text-reset">fb.com/taphoammo</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ Accordion -->
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M8 8a3.5 3 0 0 1 3.5 -3h1a3.5 3 0 0 1 3.5 3a3 3 0 0 1 -2 3a3 4 0 0 0 -2 4" />
                                <path d="M12 19l0 .01" />
                            </svg>
                            Câu hỏi thường gặp
                        </h3>
                        
                        <div class="accordion" id="faqAccordion">
                            <!-- FAQ 1 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq1">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false">
                                        Làm sao để tạo gian hàng?
                                    </button>
                                </h2>
                                <div id="collapse1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p class="mb-2">Để tạo gian hàng, bạn cần:</p>
                                        <ol class="mb-0">
                                            <li>Có tài khoản đã xác thực email</li>
                                            <li>Số dư ví tối thiểu <strong>200.000đ</strong> để ký quỹ</li>
                                            <li>Vào menu <strong>Gian hàng</strong> → <strong>Tạo shop</strong></li>
                                            <li>Điền thông tin và chờ admin duyệt (24-48h)</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ 2 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false">
                                        Cách nạp tiền vào ví
                                    </button>
                                </h2>
                                <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p class="mb-2">Các phương thức nạp tiền:</p>
                                        <ul class="mb-2">
                                            <li><strong>Chuyển khoản ngân hàng:</strong> Tự động duyệt trong 5-10 phút</li>
                                            <li><strong>Ví điện tử:</strong> Momo, ZaloPay, ViettelPay</li>
                                            <li><strong>Thẻ cào:</strong> Viettel, Vinaphone, Mobifone (chiết khấu 20%)</li>
                                        </ul>
                                        <p class="mb-0 text-muted small">💡 Khuyến nghị: Chuyển khoản ngân hàng để không mất phí</p>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ 3 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false">
                                        Chính sách hoàn tiền
                                    </button>
                                </h2>
                                <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p class="mb-2"><strong>Các trường hợp được hoàn tiền:</strong></p>
                                        <ul class="mb-2">
                                            <li>Sản phẩm không đúng mô tả</li>
                                            <li>Seller không giao hàng sau 24h</li>
                                            <li>Tài khoản bị lỗi không sử dụng được</li>
                                        </ul>
                                        <p class="mb-2"><strong>Thời gian xử lý:</strong> 3-5 ngày làm việc</p>
                                        <p class="mb-0 text-danger small">⚠️ Không hoàn tiền cho sản phẩm đã sử dụng hoặc đã đổi mật khẩu</p>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ 4 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq4">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false">
                                        Bảo mật tài khoản
                                    </button>
                                </h2>
                                <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p class="mb-2"><strong>Mẹo bảo mật:</strong></p>
                                        <ul class="mb-2">
                                            <li>Bật xác thực 2 bước (2FA)</li>
                                            <li>Đổi mật khẩu định kỳ (3-6 tháng)</li>
                                            <li>Không chia sẻ mật khẩu cho ai</li>
                                            <li>Cẩn thận với email/link lạ</li>
                                            <li>Đăng xuất sau khi dùng xong</li>
                                        </ul>
                                        <p class="mb-0 text-success small">✓ Hệ thống mã hóa SSL 256-bit đảm bảo an toàn</p>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ 5 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq5">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false">
                                        Phí giao dịch là bao nhiêu?
                                    </button>
                                </h2>
                                <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p class="mb-2"><strong>Bảng phí giao dịch:</strong></p>
                                        <ul class="mb-2">
                                            <li><strong>Người mua:</strong> Miễn phí 100%</li>
                                            <li><strong>Người bán:</strong> 5% trên mỗi đơn hàng thành công</li>
                                            <li><strong>Rút tiền:</strong> 5.000đ/lần (tối đa 50.000đ/tháng)</li>
                                            <li><strong>Nạp tiền:</strong> Miễn phí (chuyển khoản)</li>
                                        </ul>
                                        <p class="mb-0 text-info small">💰 Phí rút tiền được tính vào cuối tháng</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <a href="#" class="btn btn-outline-primary w-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                </svg>
                                Xem tất cả câu hỏi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Đang gửi...';
        });
    }
});
</script>
@endpush

@endsection