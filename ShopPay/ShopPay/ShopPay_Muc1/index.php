
<?php
// Trang chủ ShopPay
require_once "db.php";

$pageTitle = "Trang chủ";

// Lấy danh mục
$categories = mysqli_query($conn, "SELECT * FROM danh_muc ORDER BY ma_danh_muc");

// Lấy sản phẩm
$products = mysqli_query($conn, "SELECT * FROM san_pham ORDER BY ma_san_pham DESC LIMIT 8");

// Khai báo icon cho từng danh mục
$icons = [
    1 => "images/icon-dienthoai.png",
    2 => "images/icon-laptop.jpg",
    3 => "images/icon-phukien.png",
    4 => "images/icon-nam.jpg",
    5 => "images/icon-nu.png",
    6 => "images/icon-dongho.png",
    7 => "images/icon-day.png",
];

require "header.php";
?>

<section class="hero">
    <div class="hero-copy">
        <div class="eyebrow">Chào mừng đến với ShopPay</div>
        <h1>Mua sắm thông minh.<br>
            <span style="color:var(--orange)">Sống tiện nghi hơn.</span>
        </h1>
        <p>Khám phá điện thoại, laptop và phụ kiện công nghệ với trải nghiệm mua sắm nhanh chóng, tiện lợi.</p>
        <a class="btn" href="san_pham.php">Khám phá ngay →</a>
    </div>
    <div class="hero-art">🛍️</div>
</section>

<section class="section">
    <div class="section-head">
        <div>
            <h2>Danh mục nổi bật</h2>
            <p>Lựa chọn sản phẩm theo nhu cầu của bạn</p>
        </div>
    </div>

    <div class="category-row">
        <?php while ($category = mysqli_fetch_assoc($categories)) {
            $id = $category["ma_danh_muc"];
            $icon = $icons[$id] ?? "images/icon-default.png";
        ?>
            <a class="category" href="san_pham.php?dm=<?php echo $id; ?>">
                <span class="cat-icon">
                    <img src="<?php echo h($icon); ?>" alt="Icon danh mục">
                </span>
                <span>
                    <strong><?php echo h($category["ten_danh_muc"]); ?></strong>
                    <small>Xem sản phẩm →</small>
                </span>
            </a>
        <?php } ?>
    </div>
</section>

<section class="section">
    <div class="section-head">
        <div>
            <h2>Sản phẩm nổi bật</h2>
            <p>Những lựa chọn dành cho bạn</p>
        </div>
        <a href="san_pham.php" style="color:var(--orange);font-weight:700">Xem tất cả →</a>
    </div>

    <div class="product-grid">
        <?php if ($products && mysqli_num_rows($products) > 0) { ?>
            <?php while ($product = mysqli_fetch_assoc($products)) { ?>
                <article class="product-card">
                    <a href="chi_tiet.php?id=<?php echo $product['ma_san_pham']; ?>">
                        <img src="<?php echo h(image_url($product["hinh_anh"])); ?>"
                             alt="<?php echo h($product["ten_san_pham"]); ?>">
                        <div class="product-info">
                            <h3><?php echo h($product["ten_san_pham"]); ?></h3>
                            <div class="price"><?php echo money($product["gia"]); ?></div>
                            <div class="stock">Còn <?php echo $product["so_luong_ton"]; ?> sản phẩm</div>
                            <div class="card-actions">
                                <span class="btn">Xem chi tiết</span>
                            </div>
                        </div>
                    </a>
                </article>
            <?php } ?>
        <?php } else { ?>
            <p>Chưa có sản phẩm trong cửa hàng.</p>
        <?php } ?>
    </div>
</section>

<?php require "footer.php"; ?>
