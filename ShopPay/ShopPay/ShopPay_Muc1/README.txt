SHOPPAY - WEBSITE BÁN HÀNG PHP & MYSQL (MỨC 1 - SINH VIÊN MỚI HỌC PHP)
======================================================================

1. CÔNG NGHỆ SỬ DỤNG
- PHP cơ bản (lập trình hướng thủ tục).
- MySQL để lưu dữ liệu.
- HTML và CSS để tạo giao diện.
- Session để lưu trạng thái đăng nhập và giỏ hàng.

2. CÁCH CHẠY BẰNG LARAGON
Bước 1: Giải nén thư mục ShopPay_Muc1 vào:
        C:\laragon\www\ShopPay

Bước 2: Mở Laragon, nhấn Start All.

Bước 3: Mở Database (HeidiSQL hoặc phpMyAdmin), tạo database tên:
        cua_hang

Bước 4: Chọn database cua_hang và Import file cua_hang.sql.

Bước 5: Kiểm tra thông tin kết nối trong db.php:
        host = localhost
        user = root
        password = (để trống theo mặc định Laragon)
        database = cua_hang

Bước 6: Mở trình duyệt:
        http://localhost/ShopPay/

3. TÀI KHOẢN QUẢN TRỊ
Email: admin@shop.com
Mật khẩu: password

Nếu mật khẩu mẫu không đăng nhập được, có thể tạo tài khoản mới qua chức năng Đăng ký,
sau đó đổi vai_tro của tài khoản đó thành 1 trong bảng nguoi_dung để cấp quyền quản trị.

4. CÁC CHỨC NĂNG
- Xem trang chủ và danh mục sản phẩm.
- Xem danh sách sản phẩm.
- Tìm kiếm sản phẩm theo tên.
- Lọc sản phẩm theo danh mục.
- Xem thông tin chi tiết sản phẩm.
- Đăng ký và đăng nhập tài khoản.
- Thêm sản phẩm vào giỏ hàng.
- Sửa số lượng và xóa sản phẩm trong giỏ.
- Đặt hàng với phương thức COD hoặc chuyển khoản.
- Xem danh sách và chi tiết đơn hàng.
- Quản trị viên thêm, sửa và xóa sản phẩm.

5. CẤU TRÚC THƯ MỤC
ShopPay/
|-- index.php             Trang chủ
|-- san_pham.php          Danh sách, tìm kiếm sản phẩm
|-- chi_tiet.php          Chi tiết sản phẩm
|-- gio_hang.php          Giỏ hàng
|-- thanh_toan.php        Thanh toán, tạo đơn hàng
|-- dangky.php            Đăng ký
|-- dangnhap.php          Đăng nhập
|-- dangxuat.php          Đăng xuất
|-- don_hang.php          Lịch sử đơn hàng
|-- chi_tiet_don.php      Chi tiết đơn hàng
|-- tai_khoan.php         Thông tin tài khoản
|-- admin.php             Quản lý sản phẩm
|-- db.php                Kết nối database và hàm dùng chung
|-- header.php            Phần đầu trang
|-- footer.php            Phần chân trang
|-- assets/style.css      Giao diện màu cam - trắng
|-- cua_hang.sql          Cơ sở dữ liệu
|-- uploads/              Ảnh sản phẩm (nếu có)

6. GHI CHÚ HỌC TẬP
- Mỗi file PHP đều có chú thích tiếng Việt để dễ đọc.
- Code dùng mysqli_query, mysqli_fetch_assoc, session và câu lệnh if/while/foreach.
- Một số hàm có sẵn như password_hash/password_verify được dùng để lưu và kiểm tra mật khẩu.
- Đây là phiên bản học tập mức cơ bản, phù hợp để đọc và thuyết trình. Khi triển khai website thật,
  cần bổ sung các biện pháp bảo mật và xử lý giao dịch nâng cao hơn.
