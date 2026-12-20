<?php
// Trang thông tin tài khoản người dùng.
require_once "db.php";

if (!logged_in()) {
    header("Location: dangnhap.php");
    exit;
}

$pageTitle = "Tài khoản";
require "header.php";
?>

<div class="form-wrap panel">
    <h2>Thông tin tài khoản</h2>
    <p>Họ tên: <strong><?php echo h($_SESSION["user"]["ho_ten"]); ?></strong></p>
    <p>Email: <?php echo h($_SESSION["user"]["email"]); ?></p>
    <p>Vai trò: <?php echo is_admin() ? "Quản trị viên" : "Khách hàng"; ?></p>
    <a class="btn" href="don_hang.php">Xem đơn hàng</a>
</div>

<?php require "footer.php"; ?>
