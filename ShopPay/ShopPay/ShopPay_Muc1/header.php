<?php
// Phần đầu trang được dùng chung ở tất cả các trang.
$cartTotal = cart_count();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo isset($pageTitle) ? h($pageTitle) . " | ShopPay" : "ShopPay - Mua sắm trực tuyến"; ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="topbar">
    <div class="container">
        <span>✦ ShopPay - Mua sắm tiện lợi, giao hàng tận nơi</span>
        <span>Hotline: 1900 6868 · Hỗ trợ khách hàng 24/7</span>
    </div>
</div>

<header class="header">
    <div class="container">
        <div class="head-main">
            <a class="logo" href="index.php">shop<span>pay</span>.</a>

            <form class="search" action="san_pham.php" method="get">
                <input name="q" placeholder="Bạn đang tìm sản phẩm nào?" value="<?php echo h($_GET["q"] ?? ""); ?>">
                <button type="submit">Tìm kiếm</button>
            </form>

            <div class="head-actions">
                <?php if (logged_in()) { ?>
                    <a href="tai_khoan.php">Xin chào, <?php echo h($_SESSION["user"]["ho_ten"]); ?></a>
                    <a href="dangxuat.php">Thoát</a>
                <?php } else { ?>
                    <a href="dangnhap.php">Đăng nhập</a>
                    <a href="dangky.php">Đăng ký</a>
                <?php } ?>
                <a class="cart-link" href="gio_hang.php">🛒 Giỏ hàng (<?php echo $cartTotal; ?>)</a>
            </div>
        </div>

        <nav class="nav">
            <a href="index.php">Trang chủ</a>
            <a href="san_pham.php">Sản phẩm</a>
            <?php if (logged_in()) { ?><a href="don_hang.php">Đơn hàng của tôi</a><?php } ?>
            <?php if (is_admin()) { ?><a href="admin.php">Quản trị</a><?php } ?>
        </nav>
    </div>
</header>

<main class="container">
