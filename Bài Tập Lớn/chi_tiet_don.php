<?php
// Trang xem chi tiết một đơn hàng của chính người dùng.
require_once "db.php";

if (!logged_in()) {
    header("Location: dangnhap.php");
    exit;
}

$order_id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$user_id = (int)$_SESSION["user"]["ma_nguoi_dung"];
// Xử lý xóa đơn hàng
if (isset($_POST["xoa_don_hang"])) {

    // Kiểm tra đơn hàng thuộc về người dùng
    $check = mysqli_query($conn, "
        SELECT * FROM don_hang
        WHERE ma_don_hang = $order_id
        AND ma_nguoi_dung = $user_id
    ");

    if (mysqli_num_rows($check) > 0) {

        // Xóa chi tiết đơn hàng trước
        mysqli_query($conn, "
            DELETE FROM chi_tiet_don_hang
            WHERE ma_don_hang = $order_id
        ");

        // Xóa đơn hàng
        mysqli_query($conn, "
            DELETE FROM don_hang
            WHERE ma_don_hang = $order_id
            AND ma_nguoi_dung = $user_id
        ");

        // Quay lại danh sách đơn hàng
        header("Location: don_hang.php");
        exit;

    } else {
        $error = "Không tìm thấy đơn hàng!";
    }
}
// Kiểm tra đơn hàng có thuộc về tài khoản đang đăng nhập không.
$result = mysqli_query($conn, "SELECT * FROM don_hang
    WHERE ma_don_hang = $order_id AND ma_nguoi_dung = $user_id");
$order = mysqli_fetch_assoc($result);

$pageTitle = "Chi tiết đơn hàng";
require "header.php";
?>

<div class="breadcrumb">Trang chủ / Đơn hàng / Chi tiết</div>

<?php if (!$order) { ?>
    <div class="empty">Không tìm thấy đơn hàng.</div>
<?php } else {
    $items = mysqli_query($conn, "SELECT ct.*, sp.ten_san_pham
        FROM chi_tiet_don_hang ct
        LEFT JOIN san_pham sp ON ct.ma_san_pham = sp.ma_san_pham
        WHERE ct.ma_don_hang = $order_id");
?>
    <section class="section">
        <h2>Đơn hàng #<?php echo $order_id; ?></h2>
        <div class="panel">
            <p>Người nhận: <strong><?php echo h($order["ho_ten_nguoi_nhan"]); ?></strong></p>
            <p>Số điện thoại: <?php echo h($order["so_dien_thoai"]); ?></p>
            <p>Địa chỉ: <?php echo h($order["dia_chi_giao_hang"]); ?></p>
            <p>Ngày đặt: <?php echo h($order["ngay_dat"]); ?></p>
            <p>Trạng thái: <strong><?php echo h($order["trang_thai"]); ?></strong></p>

            <table>
                <tr><th>Sản phẩm</th><th>Số lượng</th><th>Đơn giá</th><th>Thành tiền</th></tr>
                <?php while ($item = mysqli_fetch_assoc($items)) { ?>
                    <tr>
                        <td><?php echo h($item["ten_san_pham"] ?? "Sản phẩm đã ngừng kinh doanh"); ?></td>
                        <td><?php echo $item["so_luong"]; ?></td>
                        <td><?php echo money($item["don_gia"]); ?></td>
                        <td><?php echo money($item["so_luong"] * $item["don_gia"]); ?></td>
                    </tr>
                <?php } ?>
            </table>

            <h3>Tổng tiền: <span class="price"><?php echo money($order["tong_tien"]); ?></span></h3>
            <a class="btn btn-outline" href="don_hang.php">Quay lại</a>
            <form method="POST" style="display:inline;"
                onsubmit="return confirm('Bạn có chắc chắn muốn xóa đơn hàng này không?');">

                <button type="submit" name="xoa_don_hang"
                        style="background:red; color:white; padding:10px 15px; border:none; border-radius:5px; cursor:pointer;">
                    Xóa đơn hàng
                </button>

            </form>
        </div>
    </section>
<?php } ?>

<?php require "footer.php"; ?>
