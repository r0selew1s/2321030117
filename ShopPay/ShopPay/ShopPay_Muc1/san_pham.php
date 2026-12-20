<?php
// Trang hiển thị tất cả sản phẩm, có tìm kiếm và lọc theo danh mục.
require_once "db.php";

$pageTitle = "Sản phẩm";
$keyword = "";
$category_id = 0;

if (isset($_GET["q"])) {
    $keyword = trim($_GET["q"]);
}
if (isset($_GET["dm"])) {
    $category_id = (int)$_GET["dm"];
}

// escape_string giúp xử lý ký tự đặc biệt trước khi đưa từ khóa vào câu SQL.
$keyword_sql = mysqli_real_escape_string($conn, $keyword);

$sql = "SELECT * FROM san_pham WHERE 1=1";

if ($keyword != "") {
    $sql .= " AND ten_san_pham LIKE '%$keyword_sql%'";
}
if ($category_id > 0) {
    $sql .= " AND ma_danh_muc = $category_id";
}
$sql .= " ORDER BY ma_san_pham DESC";

$products = mysqli_query($conn, $sql);
$categories = mysqli_query($conn, "SELECT * FROM danh_muc ORDER BY ten_danh_muc");

require "header.php";
?>

<div class="breadcrumb">Trang chủ / Sản phẩm</div>
<section class="section">
    <div class="section-head">
        <div><h2>Tất cả sản phẩm</h2><p><?php echo mysqli_num_rows($products); ?> sản phẩm phù hợp</p></div>
    </div>

    <div style="display:flex;gap:9px;flex-wrap:wrap;margin-bottom:22px">
        <a class="btn btn-outline" href="san_pham.php">Tất cả</a>
        <?php while ($category = mysqli_fetch_assoc($categories)) { ?>
            <a class="btn btn-outline" href="san_pham.php?dm=<?php echo $category['ma_danh_muc']; ?>">
                <?php echo h($category["ten_danh_muc"]); ?>
            </a>
        <?php } ?>
    </div>

    <div class="product-grid">
        <?php if (mysqli_num_rows($products) > 0) { ?>
            <?php while ($product = mysqli_fetch_assoc($products)) { ?>
                <article class="product-card">
                    <a href="chi_tiet.php?id=<?php echo $product['ma_san_pham']; ?>">
                        <img src="<?php echo h(image_url($product["hinh_anh"])); ?>" alt="<?php echo h($product["ten_san_pham"]); ?>">
                        <div class="product-info">
                            <h3><?php echo h($product["ten_san_pham"]); ?></h3>
                            <div class="price"><?php echo money($product["gia"]); ?></div>
                            <div class="stock">Còn <?php echo $product["so_luong_ton"]; ?> sản phẩm</div>
                            <div class="card-actions"><span class="btn">Chi tiết sản phẩm</span></div>
                        </div>
                    </a>
                </article>
            <?php } ?>
        <?php } else { ?>
            <div class="empty">Không tìm thấy sản phẩm phù hợp.</div>
        <?php } ?>
    </div>
</section>

<?php require "footer.php"; ?>
