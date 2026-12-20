<?php
// Trang giỏ hàng: thêm, sửa số lượng và xóa sản phẩm.
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"] ?? "";
    $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;

    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = [];
    }

    if ($action == "add") {
        $quantity = isset($_POST["so_luong"]) ? (int)$_POST["so_luong"] : 1;
        if ($quantity < 1) $quantity = 1;

        $check = mysqli_query($conn, "SELECT so_luong_ton FROM san_pham WHERE ma_san_pham = $id");
        $product = mysqli_fetch_assoc($check);

        // Chỉ thêm sản phẩm nếu sản phẩm còn tồn kho.
        if ($product && $quantity + ($_SESSION["cart"][$id] ?? 0) <= $product["so_luong_ton"]) {
            if (isset($_SESSION["cart"][$id])) {
                $_SESSION["cart"][$id] += $quantity;
            } else {
                $_SESSION["cart"][$id] = $quantity;
            }
            $_SESSION["message"] = "Đã thêm sản phẩm vào giỏ hàng.";
        } else {
            $_SESSION["message"] = "Số lượng yêu cầu vượt quá hàng tồn kho.";
        }
    }

    if ($action == "update") {
        $quantity = (int)($_POST["so_luong"] ?? 1);
        if ($quantity <= 0) {
            unset($_SESSION["cart"][$id]);
        } else {
            $check = mysqli_query($conn, "SELECT so_luong_ton FROM san_pham WHERE ma_san_pham = $id");
            $product = mysqli_fetch_assoc($check);
            if ($product && $quantity <= $product["so_luong_ton"]) {
                $_SESSION["cart"][$id] = $quantity;
            } else {
                $_SESSION["message"] = "Số lượng vượt quá số lượng tồn kho.";
            }
        }
    }

    if ($action == "delete") {
        unset($_SESSION["cart"][$id]);
    }

    header("Location: gio_hang.php");
    exit;
}

// Lấy thông tin sản phẩm đang có trong giỏ.
$cart = $_SESSION["cart"] ?? [];
$items = [];
$total = 0;

if (count($cart) > 0) {
    $ids = array_map("intval", array_keys($cart));
    $id_list = implode(",", $ids);
    $result = mysqli_query($conn, "SELECT * FROM san_pham WHERE ma_san_pham IN ($id_list)");
    while ($row = mysqli_fetch_assoc($result)) {
        $items[] = $row;
    }
}

$pageTitle = "Giỏ hàng";
require "header.php";
?>

<div class="breadcrumb">Trang chủ / Giỏ hàng</div>
<section class="section">
    <h2>Giỏ hàng của bạn</h2>

    <?php if (isset($_SESSION["message"])) { ?>
        <div class="alert"><?php echo h($_SESSION["message"]); ?></div>
        <?php unset($_SESSION["message"]); ?>
    <?php } ?>

    <?php if (count($items) == 0) { ?>
        <div class="empty">
            <div class="emoji">🛒</div>
            <h3>Giỏ hàng đang trống</h3>
            <p>Hãy chọn vài sản phẩm bạn yêu thích nhé.</p>
            <a class="btn" href="san_pham.php">Tiếp tục mua sắm</a>
        </div>
    <?php } else { ?>
        <div class="panel" style="overflow:auto">
            <table>
                <tr><th>Sản phẩm</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th><th></th></tr>
                <?php foreach ($items as $product) {
                    $id = (int)$product["ma_san_pham"];
                    $quantity = (int)$cart[$id];
                    $subtotal = $quantity * $product["gia"];
                    $total += $subtotal;
                ?>
                    <tr>
                        <td>
                            <div style="display:flex;gap:12px;align-items:center">
                                <img class="table-img" src="<?php echo h(image_url($product["hinh_anh"])); ?>">
                                <strong><?php echo h($product["ten_san_pham"]); ?></strong>
                            </div>
                        </td>
                        <td><?php echo money($product["gia"]); ?></td>
                        <td>
                            <form method="post" style="display:flex;gap:5px">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                <input class="qty" type="number" name="so_luong" min="1" max="<?php echo $product["so_luong_ton"]; ?>" value="<?php echo $quantity; ?>">
                                <button class="btn" style="margin:0;padding:8px">Lưu</button>
                            </form>
                        </td>
                        <td><strong><?php echo money($subtotal); ?></strong></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                <button class="btn btn-outline" style="margin:0;padding:8px">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>

            <div style="text-align:right;margin-top:22px">
                <h2>Tổng cộng: <span class="price"><?php echo money($total); ?></span></h2>
                <a class="btn btn-outline" href="san_pham.php">Tiếp tục mua</a>
                <a class="btn" href="thanh_toan.php">Tiến hành đặt hàng →</a>
            </div>
        </div>
    <?php } ?>
</section>

<?php require "footer.php"; ?>
