
<?php
require_once "db.php";

if (!logged_in()) {
    header("Location: dangnhap.php");
    exit;
}

$user_id = (int)$_SESSION["user"]["ma_nguoi_dung"];

$message = "";
$error = "";

// Xử lý hủy đơn hàng
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["huy_don"])) {

    $ma_don = (int)$_POST["ma_don_hang"];

    // Bắt đầu giao dịch
    mysqli_begin_transaction($conn);

    try {
        // Kiểm tra đơn hàng thuộc người đang đăng nhập
        $sql = "SELECT * FROM don_hang
                WHERE ma_don_hang = ?
                AND ma_nguoi_dung = ?
                FOR UPDATE";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $ma_don, $user_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $order = mysqli_fetch_assoc($result);

        if (!$order) {
            throw new Exception("Không tìm thấy đơn hàng.");
        }

        // Chỉ được hủy khi đơn đang chờ xác nhận
        if ($order["trang_thai"] != "Chờ xác nhận") {
            throw new Exception("Đơn hàng không thể hủy ở trạng thái hiện tại.");
        }

        // Lấy danh sách sản phẩm trong đơn
        $sql = "SELECT ma_san_pham, so_luong
                FROM chi_tiet_don_hang
                WHERE ma_don_hang = ?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $ma_don);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        // Hoàn lại số lượng tồn kho
        while ($item = mysqli_fetch_assoc($result)) {

            $sql_kho = "UPDATE san_pham
                        SET so_luong_ton = so_luong_ton + ?
                        WHERE ma_san_pham = ?";

            $stmt_kho = mysqli_prepare($conn, $sql_kho);

            mysqli_stmt_bind_param(
                $stmt_kho,
                "ii",
                $item["so_luong"],
                $item["ma_san_pham"]
            );

            mysqli_stmt_execute($stmt_kho);
        }

        // Cập nhật trạng thái đơn hàng
        $sql = "UPDATE don_hang
                SET trang_thai = 'Đã hủy'
                WHERE ma_don_hang = ?
                AND ma_nguoi_dung = ?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $ma_don, $user_id);
        mysqli_stmt_execute($stmt);

        mysqli_commit($conn);

        header("Location: don_hang.php?cancel=success");
        exit;

    } catch (Exception $e) {

        mysqli_rollback($conn);
        $error = $e->getMessage();
    }
}

// Lấy danh sách đơn hàng
$sql = "SELECT * FROM don_hang
        WHERE ma_nguoi_dung = ?
        ORDER BY ngay_dat DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$orders = mysqli_stmt_get_result($stmt);

$pageTitle = "Đơn hàng của tôi";
require "header.php";
?>

<div class="breadcrumb">Trang chủ / Đơn hàng của tôi</div>

<section class="section">

    <h2>Đơn hàng của tôi</h2>

    <?php if (isset($_GET["success"])) { ?>
        <div class="alert">
            Đặt hàng thành công!
            Mã đơn hàng #<?php echo (int)$_GET["success"]; ?>.
        </div>
    <?php } ?>

    <?php if (isset($_GET["cancel"])) { ?>
        <div class="alert">
            Hủy đơn hàng thành công!
        </div>
    <?php } ?>

    <?php if ($error != "") { ?>
        <div class="alert">
            <?php echo h($error); ?>
        </div>
    <?php } ?>

    <?php if (mysqli_num_rows($orders) == 0) { ?>

        <div class="empty">
            Bạn chưa có đơn hàng nào.
        </div>

    <?php } else { ?>

        <div class="panel" style="overflow:auto">

            <table>

                <tr>
                    <th>Mã đơn</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>

                <?php while ($order = mysqli_fetch_assoc($orders)) { ?>

                    <tr>

                        <td>
                            #<?php echo $order["ma_don_hang"]; ?>
                        </td>

                        <td>
                            <?php echo h($order["ngay_dat"]); ?>
                        </td>

                        <td>
                            <?php echo money($order["tong_tien"]); ?>
                        </td>

                        <td>
                            <?php echo h($order["phuong_thuc_thanh_toan"]); ?>
                        </td>

                        <td>
                            <?php echo h($order["trang_thai"]); ?>
                        </td>

                        <td>

                            <a style="color:var(--orange)"
                               href="chi_tiet_don.php?id=<?php echo $order["ma_don_hang"]; ?>">
                                Chi tiết
                            </a>

                            <?php if ($order["trang_thai"] == "Chờ xác nhận") { ?>

                                <form method="post"
                                      style="display:inline"
                                      onsubmit="return confirm('Bạn có chắc muốn hủy đơn hàng này không?')">

                                    <input type="hidden"
                                           name="ma_don_hang"
                                           value="<?php echo $order["ma_don_hang"]; ?>">

                                    <button type="submit"
                                            name="huy_don"
                                            style="color:red; border:0; background:none; cursor:pointer;">
                                        Hủy đơn
                                    </button>

                                </form>

                            <?php } ?>

                        </td>

                    </tr>

                <?php } ?>

            </table>

        </div>

    <?php } ?>

</section>

<?php require "footer.php"; ?>
