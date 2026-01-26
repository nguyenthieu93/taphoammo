@extends('user.layout')
@section('title', 'Chính sách bảo mật thông tin')
@section('body')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title text-uppercase">
                    Chính sách bảo mật thông tin
                </h2>
                <div class="text-muted mt-1">Cam kết bảo vệ quyền riêng tư của khách hàng tại sàn</div>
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
                            <h3 id="1-thu-thap-thong-tin">1. Thu thập thông tin cá nhân</h3>
                            <p>Khi bạn đăng ký tài khoản và sử dụng sàn, chúng tôi có thể thu thập các thông tin sau:</p>
                            <ul>
                                <li><strong>Thông tin cơ bản:</strong> Họ tên, địa chỉ email, số điện thoại, địa chỉ IP.</li>
                                <li><strong>Thông tin giao dịch:</strong> Lịch sử mua hàng, lịch sử nạp tiền, rút tiền và các hoạt động trao đổi qua hệ thống tin nhắn.</li>
                                <li><strong>Dữ liệu kỹ thuật:</strong> Trình duyệt sử dụng, cookies để duy trì trạng thái đăng nhập và tối ưu hóa trải nghiệm người dùng.</li>
                            </ul>

                            <h3 id="2-su-dung-thong-tin">2. Mục đích sử dụng thông tin</h3>
                            <p>Chúng tôi chỉ sử dụng thông tin thu thập được cho các mục đích:</p>
                            <ul>
                                <li>Quản lý tài khoản người dùng và xác thực danh tính.</li>
                                <li>Xử lý các giao dịch mua bán và nạp/rút tiền trên hệ thống.</li>
                                <li>Gửi thông báo về trạng thái đơn hàng hoặc các thay đổi quan trọng về chính sách.</li>
                                <li>Hỗ trợ giải quyết tranh chấp giữa Người mua và Người bán.</li>
                                <li>Ngăn chặn các hành vi gian lận, tấn công mạng hoặc vi phạm pháp luật.</li>
                            </ul>

                            <h3 id="3-bao-mat-du-lieu">3. Bảo mật dữ liệu sản phẩm</h3>
                            <p>Đây là phần quan trọng nhất đối với sàn giao dịch tài khoản:</p>
                            <ul>
                                <li><strong>Dữ liệu tài khoản bán:</strong> Mọi thông tin tài khoản (username, password, v.v.) mà Người bán đăng tải sẽ được mã hóa trong cơ sở dữ liệu.</li>
                                <li><strong>Giới hạn quyền truy cập:</strong> Chỉ Người mua đơn hàng đó và Quản trị viên (trong trường hợp xử lý khiếu nại) mới có quyền xem dữ liệu này.</li>
                                <li>Chúng tôi cam kết không sử dụng hoặc tiết lộ nội dung sản phẩm mà Người bán đăng tải cho bất kỳ bên thứ ba nào vì mục đích thương mại.</li>
                            </ul>

                            <h3 id="4-chia-se-thong-tin">4. Chia sẻ thông tin với bên thứ ba</h3>
                            <p>Chúng tôi <strong>không bán, trao đổi hoặc chia sẻ</strong> thông tin cá nhân của bạn cho bên thứ ba, ngoại trừ các trường hợp:</p>
                            <ul>
                                <li>Theo yêu cầu bằng văn bản từ cơ quan nhà nước có thẩm quyền theo quy định của pháp luật Việt Nam.</li>
                                <li>Chia sẻ thông tin cần thiết với các đơn vị thanh toán (Ngân hàng, Ví điện tử) để thực hiện lệnh nạp/rút tiền.</li>
                                <li>Trường hợp bảo vệ quyền lợi chính đáng của sàn trước các hành vi tấn công, gian lận từ người dùng.</li>
                            </ul>

                            <h3 id="5-cookies">5. Sử dụng Cookies</h3>
                            <p>Chúng tôi sử dụng cookies để nhận diện bạn khi đăng nhập và lưu trữ các tùy chọn cá nhân. Bạn có thể từ chối cookies trong cài đặt trình duyệt, nhưng điều này có thể làm ảnh hưởng đến một số tính năng của sàn.</p>

                            <h3 id="6-chinh-sua-xoa-du-lieu">6. Quyền của người dùng</h3>
                            <ul>
                                <li>Bạn có quyền kiểm tra, cập nhật hoặc điều chỉnh thông tin cá nhân bằng cách đăng nhập vào tài khoản.</li>
                                <li>Bạn có quyền yêu cầu tạm khóa hoặc xóa tài khoản. Tuy nhiên, các dữ liệu liên quan đến lịch sử giao dịch sẽ được lưu trữ tối thiểu trong một khoảng thời gian theo quy định pháp luật để phục vụ việc đối soát.</li>
                            </ul>

                            <div class="hr-text">Hết nội dung</div>
                            
                            <div class="alert alert-important alert-success">
                                <strong>An tâm:</strong> Hệ thống của chúng tôi áp dụng các chuẩn bảo mật SSL và mã hóa dữ liệu cao cấp để đảm bảo thông tin của bạn luôn an toàn.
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
        color: #2fb344; /* Đổi sang màu xanh lá cho cảm giác an toàn */
        border-left: 4px solid #2fb344;
        padding-left: 10px;
    }
    .markdown ul li {
        margin-bottom: 0.5rem;
    }
</style>
@endsection