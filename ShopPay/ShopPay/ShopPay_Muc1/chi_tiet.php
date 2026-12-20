<?php
// Trang xem thông tin chi tiết của một sản phẩm.
require_once "db.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$result = mysqli_query($conn, "SELECT * FROM san_pham WHERE ma_san_pham = $id");
$product = mysqli_fetch_assoc($result);

$pageTitle = $product ? $product["ten_san_pham"] : "Chi tiết sản phẩm";
require "header.php";
?>

<?php if (!$product) { ?>
    <div class="empty">Không tìm thấy sản phẩm. <a href="san_pham.php">Quay lại</a></div>
<?php } else { ?>
    <div class="breadcrumb"><a href="index.php">Trang chủ</a> / <a href="san_pham.php">Sản phẩm</a> / <?php echo h($product["ten_san_pham"]); ?></div>

    <section class="section detail">
        <div class="detail-image">
            <img src="<?php echo h(image_url($product["hinh_anh"])); ?>" alt="<?php echo h($product["ten_san_pham"]); ?>">
        </div>

        <div>
            <div class="eyebrow">Sản phẩm ShopPay</div>
            <h1><?php echo h($product["ten_san_pham"]); ?></h1>
            <div class="price"><?php echo money($product["gia"]); ?></div>
            <p class="muted" style="line-height:1.8"><?php echo nl2br(h($product["mo_ta"])); ?></p>
            <p>Kho hàng: <strong><?php echo $product["so_luong_ton"] > 0 ? "Còn hàng" : "Tạm hết hàng"; ?></strong>
                (<?php echo $product["so_luong_ton"]; ?> sản phẩm)</p>

            <?php if ($product["so_luong_ton"] > 0) { ?>
                <form action="gio_hang.php" method="post">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="id" value="<?php echo $product["ma_san_pham"]; ?>">
                    <label>Số lượng</label>
                    <input class="qty" type="number" name="so_luong" value="1" min="1" max="<?php echo $product["so_luong_ton"]; ?>">
                    <br><button class="btn" type="submit">🛒 Thêm vào giỏ hàng</button>
                </form>
            <?php } else { ?>
                <button class="btn" disabled>Hết hàng</button>
            <?php } ?>
        </div>
    </section>
<?php } ?>

<?php require "footer.php"; ?>
