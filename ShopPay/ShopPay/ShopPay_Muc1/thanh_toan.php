<?php
// Trang thanh toán và lưu đơn hàng vào cơ sở dữ liệu.
require_once "db.php";

// Khách hàng cần đăng nhập trước khi đặt hàng.
if (!logged_in()) {
    $_SESSION["return_to"] = "thanh_toan.php";
    header("Location: dangnhap.php");
    exit;
}

$cart = $_SESSION["cart"] ?? [];
if (count($cart) == 0) {
    header("Location: gio_hang.php");
    exit;
}

$error = "";
$total = 0;

// Tính tổng tiền giỏ hàng.
foreach ($cart as $product_id => $quantity) {
    $product_id = (int)$product_id;
    $result = mysqli_query($conn, "SELECT gia FROM san_pham WHERE ma_san_pham = $product_id");
    $product = mysqli_fetch_assoc($result);
    if ($product) {
        $total += $product["gia"] * $quantity;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["ho_ten"] ?? "");
    $phone = trim($_POST["so_dien_thoai"] ?? "");
    $address = trim($_POST["dia_chi"] ?? "");
    $note = trim($_POST["ghi_chu"] ?? "");
    $payment = $_POST["payment"] ?? "COD";

    if ($name == "" || $phone == "" || $address == "") {
        $error = "Vui lòng nhập đầy đủ thông tin nhận hàng.";
    } else {
        // Lấy mã người dùng đang đăng nhập.
        $user_id = (int)$_SESSION["user"]["ma_nguoi_dung"];

        // Chuyển các nội dung dạng chữ về dạng an toàn để lưu vào SQL.
        $name_sql = mysqli_real_escape_string($conn, $name);
        $phone_sql = mysqli_real_escape_string($conn, $phone);
        $address_sql = mysqli_real_escape_string($conn, $address);
        $note_sql = mysqli_real_escape_string($conn, $note);
        $payment_sql = mysqli_real_escape_string($conn, $payment);

        // Kiểm tra lại số lượng hàng trong kho trước khi tạo đơn.
        $enough_stock = true;
        foreach ($cart as $product_id => $quantity) {
            $product_id = (int)$product_id;
            $quantity = (int)$quantity;
            $check = mysqli_query($conn, "SELECT so_luong_ton FROM san_pham WHERE ma_san_pham = $product_id");
            $product = mysqli_fetch_assoc($check);

            if (!$product || $quantity < 1 || $quantity > $product["so_luong_ton"]) {
                $enough_stock = false;
                break;
            }
        }

        if (!$enough_stock) {
            $error = "Có sản phẩm không đủ số lượng trong kho. Vui lòng kiểm tra lại giỏ hàng.";
        } else {
            // Tạo đơn hàng chính.
            $sql_order = "INSERT INTO don_hang
                (ma_nguoi_dung, ho_ten_nguoi_nhan, so_dien_thoai, dia_chi_giao_hang, ghi_chu, tong_tien, phuong_thuc_thanh_toan)
                VALUES ($user_id, '$name_sql', '$phone_sql', '$address_sql', '$note_sql', $total, '$payment_sql')";

            if (mysqli_query($conn, $sql_order)) {
                $order_id = mysqli_insert_id($conn);

                // Lưu từng sản phẩm vào bảng chi tiết đơn hàng.
                foreach ($cart as $product_id => $quantity) {
                    $product_id = (int)$product_id;
                    $quantity = (int)$quantity;

                    $result = mysqli_query($conn, "SELECT gia FROM san_pham WHERE ma_san_pham = $product_id");
                    $product = mysqli_fetch_assoc($result);
                    $price = (int)$product["gia"];

                    mysqli_query($conn, "INSERT INTO chi_tiet_don_hang
                        (ma_don_hang, ma_san_pham, so_luong, don_gia)
                        VALUES ($order_id, $product_id, $quantity, $price)");

                    // Trừ số lượng sản phẩm trong kho.
                    mysqli_query($conn, "UPDATE san_pham
                        SET so_luong_ton = so_luong_ton - $quantity
                        WHERE ma_san_pham = $product_id");
                }

                // Xóa giỏ hàng sau khi đặt hàng thành công.
                unset($_SESSION["cart"]);
                header("Location: don_hang.php?success=" . $order_id);
                exit;
            } else {
                $error = "Không thể tạo đơn hàng. Vui lòng thử lại.";
            }
        }
    }
}

$pageTitle = "Thanh toán";
require "header.php";
?>

<div class="breadcrumb">Trang chủ / Giỏ hàng / Thanh toán</div>
<section class="section">
    <h2>Thông tin nhận hàng</h2>
    <div class="panel" style="max-width:720px">
        <?php if ($error != "") { ?><div class="alert"><?php echo h($error); ?></div><?php } ?>

        <form method="post">
            <div class="field">
                <label>Họ và tên người nhận *</label>
                <input name="ho_ten" required value="<?php echo h($_POST["ho_ten"] ?? $_SESSION["user"]["ho_ten"]); ?>">
            </div>
            <div class="field">
                <label>Số điện thoại *</label>
                <input name="so_dien_thoai" required value="<?php echo h($_POST["so_dien_thoai"] ?? ""); ?>">
            </div>
            <div class="field">
                <label>Địa chỉ giao hàng *</label>
                <textarea name="dia_chi" rows="3" required><?php echo h($_POST["dia_chi"] ?? ""); ?></textarea>
            </div>
            <div class="field">
                <label>Ghi chú</label>
                <textarea name="ghi_chu" rows="2"><?php echo h($_POST["ghi_chu"] ?? ""); ?></textarea>
            </div>
            <div class="field">
                <label>Phương thức thanh toán</label>
                <select name="payment">
                    <option value="COD">Thanh toán khi nhận hàng (COD)</option>
                    <option value="Chuyển khoản">Chuyển khoản</option>
                </select>
            </div>
            <h3>Tổng thanh toán: <span class="price"><?php echo money($total); ?></span></h3>
            <button class="btn" type="submit">Xác nhận đặt hàng</button>
        </form>
    </div>
</section>

<?php require "footer.php"; ?>
