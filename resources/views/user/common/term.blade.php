@extends('user.layout')

@section('title', 'Điều khoản sử dụng dịch vụ')
@section('body')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title text-uppercase">
                    Điều khoản sử dụng dịch vụ
                </h2>
                <div class="text-muted mt-1">Vui lòng đọc kỹ trước khi tham gia giao dịch</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards">
            <div class="col-lg-12">
                <div class="card card-lg">
                    <div class="card-body">
                        <div class="markdown">
                            <h3 id="1-nguyen-tac-chung">1. Nguyên tắc chung</h3>
                            <p>Website hoạt động như một <strong>sàn giao dịch thương mại điện tử trung gian</strong>, cung cấp không gian để Người bán (Seller) đăng tải các loại tài khoản, dịch vụ số và Người mua (Buyer) tìm kiếm, thực hiện giao dịch.</p>
                            <ul>
                                <li>Chúng tôi không tham gia trực tiếp vào quá trình mua bán giữa hai bên.</li>
                                <li>Mọi giao dịch phải được thực hiện trên hệ thống để được bảo vệ quyền lợi.</li>
                            </ul>

                            <h3 id="2-trach-nhiem-nguoi-ban">2. Trách nhiệm và Cam kết của Người bán (Seller)</h3>
                            <p>Khi tạo gian hàng, Người bán bắt buộc phải tuân thủ:</p>
                            <ul>
                                <li><strong>Tính hợp pháp:</strong> Tuyệt đối không bán tài khoản vi phạm pháp luật (tài khoản ngân hàng, thông tin cá nhân đánh cắp, tài khoản hack...).</li>
                                <li><strong>Chính sách bảo hành:</strong> Phải ghi rõ thời gian và điều kiện bảo hành trong mô tả sản phẩm. Nếu không có mô tả, mặc định bảo hành 24h.</li>
                                <li><strong>Cấm giao dịch ngoài:</strong> Nghiêm cấm mọi hành vi lôi kéo khách hàng giao dịch ngoài sàn để tránh né phí dịch vụ hoặc lừa đảo. Nếu phát hiện, tài khoản sẽ bị khóa vĩnh viễn.</li>
                                <li><strong>Chất lượng:</strong> Tài khoản bàn giao phải đúng với mô tả 100%.</li>
                            </ul>

                            <h3 id="3-trach-nhiem-nguoi-mua">3. Trách nhiệm của Người mua (Buyer)</h3>
                            <ul>
                                <li><strong>Kiểm tra hàng:</strong> Người mua có trách nhiệm kiểm tra tài khoản ngay sau khi nhận.</li>
                                <li><strong>Thời gian khiếu nại:</strong> Mọi khiếu nại phải được thực hiện trong vòng <strong>24h</strong> kể từ khi thanh toán thành công. Sau thời gian này, hệ thống sẽ tự động giải ngân cho Người bán.</li>
                                <li><strong>Bảo mật:</strong> Sau khi nhận tài khoản, Người mua phải thực hiện thay đổi thông tin bảo mật (mật khẩu, email khôi phục...) ngay lập tức. Chúng tôi không chịu trách nhiệm nếu bạn mất tài khoản do không đổi thông tin.</li>
                            </ul>

                            <h3 id="4-co-che-tranh-chap">4. Cơ chế giải quyết tranh chấp (Trọng tài của Sàn)</h3>
                            <p>Khi có khiếu nại, Sàn sẽ đóng vai trò trung gian:</p>
                            <ul>
                                <li>Sàn sẽ tạm giữ tiền giao dịch (Escrow) cho đến khi hai bên thống nhất hoặc có quyết định từ BQT.</li>
                                <li>Nếu Người bán không thể cung cấp bằng chứng đã bàn giao hàng đúng mô tả, tiền sẽ được hoàn trả cho Người mua.</li>
                                <li>Nếu Người mua không thể chứng minh lỗi từ phía Người bán, tiền sẽ được thanh toán cho Người bán.</li>
                                <li><strong>Quyết định của BQT Sàn là quyết định cuối cùng.</strong></li>
                            </ul>

                            <h3 id="5-phi-dich-vu">5. Phí dịch vụ và Rút tiền</h3>
                            <ul>
                                <li>Sàn thu phí chiết khấu trên mỗi đơn hàng thành công theo tỷ lệ quy định tại bảng phí.</li>
                                <li>Tiền bán hàng sẽ được cộng vào số dư "Tạm giữ" và chỉ có thể rút sau khi đơn hàng hết thời gian khiếu nại.</li>
                                <li>Mọi hành vi gian lận nhằm trục lợi từ hệ thống sẽ bị đóng băng số dư ngay lập tức.</li>
                            </ul>

                            <h3 id="6-mien-tru">6. Miễn trừ trách nhiệm pháp lý</h3>
                            <p>Chúng tôi không chịu trách nhiệm đối với bất kỳ thiệt hại nào phát sinh từ:</p>
                            <ul>
                                <li>Sự cố từ phía bên thứ ba (Nhà mạng, Ngân hàng, Nhà cung cấp dịch vụ gốc như Facebook, Google, v.v.).</li>
                                <li>Việc Người mua không tự bảo mật thông tin tài khoản sau khi mua.</li>
                                <li>Các tranh chấp phát sinh sau khi thời hạn bảo hành đã kết thúc.</li>
                            </ul>

                            <div class="hr-text">Hết nội dung</div>
                            
                            <div class="alert alert-important alert-info">
                                <strong>Lưu ý:</strong> Việc tiếp tục sử dụng dịch vụ đồng nghĩa với việc bạn đã đọc, hiểu và đồng ý với tất cả các điều khoản trên.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .markdown h3 {
        margin-top: 1.5rem;
        color: #206bc4;
        border-left: 4px solid #206bc4;
        padding-left: 10px;
    }
    .markdown ul li {
        margin-bottom: 0.5rem;
    }
</style>
@endsection