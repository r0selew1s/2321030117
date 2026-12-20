<?php
// db.php: Kết nối PHP với cơ sở dữ liệu MySQL và tạo các hàm dùng chung.

// Mở session để lưu thông tin đăng nhập và giỏ hàng.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Thông tin kết nối. Nếu dùng XAMPP/Laragon mặc định thì thường là root và mật khẩu trống.
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "cua_hang";

// Kết nối đến MySQL.
$conn = mysqli_connect($host, $user, $pass, $db_name);

// Kiểm tra kết nối.
if (!$conn) {
    die("Lỗi kết nối cơ sở dữ liệu: " . mysqli_connect_error());
}

// Hiển thị tiếng Việt đúng.
mysqli_set_charset($conn, "utf8mb4");

// Hàm chống lỗi khi in dữ liệu ra trang web.
function h($text) {
    return htmlspecialchars($text ?? "", ENT_QUOTES, "UTF-8");
}

// Hàm đổi giá tiền thành dạng dễ đọc.
function money($number) {
    return number_format($number, 0, ",", ".") . " đ";
}

// Hàm lấy đường dẫn ảnh sản phẩm.
function image_url($image) {
    if ($image == "") {
        return "https://placehold.co/600x450/fff1e8/f47721?text=ShopPay";
    }

    // Nếu đã là đường dẫn Internet thì giữ nguyên.
    if (strpos($image, "http://") === 0 || strpos($image, "https://") === 0) {
        return $image;
    }

    return "uploads/" . rawurlencode(basename($image));
}

// Đếm tổng số sản phẩm đang có trong giỏ.
function cart_count() {
    $count = 0;
    if (isset($_SESSION["cart"])) {
        foreach ($_SESSION["cart"] as $quantity) {
            $count += $quantity;
        }
    }
    return $count;
}

// Kiểm tra người dùng đã đăng nhập hay chưa.
function logged_in() {
    return isset($_SESSION["user"]);
}

// Kiểm tra tài khoản có phải quản trị viên không.
function is_admin() {
    return logged_in() && $_SESSION["user"]["vai_tro"] == 1;
}

// Chỉ cho quản trị viên mở trang quản lý.
function require_admin() {
    if (!is_admin()) {
        header("Location: dangnhap.php");
        exit;
    }
}
