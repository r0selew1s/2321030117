<?php
// Trang quản trị: thêm, sửa và xóa sản phẩm.
require_once "db.php";
require_admin();

$message = "";
$error = "";
// Xử lý thêm danh mục
if (isset($_POST["them_danh_muc"])) {
    $ten_danh_muc = trim($_POST["ten_danh_muc"]);

    if ($ten_danh_muc != "") {
        $ten = mysqli_real_escape_string($conn, $ten_danh_muc);

        $sql = "INSERT INTO danh_muc (ten_danh_muc)
                VALUES ('$ten')";

        if (mysqli_query($conn, $sql)) {
            $message = "Đã thêm danh mục.";
        } else {
            $error = "Không thể thêm danh mục.";
        }
    }
}

// Xử lý xóa danh mục
if (isset($_POST["xoa_danh_muc"])) {
    $id = (int)$_POST["ma_danh_muc"];

    $sql = "DELETE FROM danh_muc
            WHERE ma_danh_muc = $id";

    if (mysqli_query($conn, $sql)) {
        $message = "Đã xóa danh mục.";
    } else {
        $error = "Không thể xóa danh mục.";
    }
}
// Xử lý dữ liệu khi quản trị viên gửi biểu mẫu.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"] ?? "";

    if ($action == "save") {
        $id = (int)($_POST["id"] ?? 0);
        $name = trim($_POST["ten_san_pham"] ?? "");
        $category_id = (int)($_POST["ma_danh_muc"] ?? 0);
        $price = (int)($_POST["gia"] ?? 0);
        $stock = (int)($_POST["so_luong_ton"] ?? 0);
        
// Lấy tên ảnh cũ khi đang sửa sản phẩm.
$image = $edit["hinh_anh"] ?? "";

// Kiểm tra người quản trị có chọn ảnh mới không.
if (isset($_FILES["hinh_anh"]) && $_FILES["hinh_anh"]["error"] != UPLOAD_ERR_NO_FILE) {

    // Kiểm tra quá trình tải ảnh có lỗi không.
    if ($_FILES["hinh_anh"]["error"] == UPLOAD_ERR_OK) {

        // Lấy thông tin ảnh.
        $ten_anh = $_FILES["hinh_anh"]["name"];
        $duoi_file = strtolower(pathinfo($ten_anh, PATHINFO_EXTENSION));

        // Chỉ cho phép các định dạng ảnh phổ biến.
        $dinh_dang_cho_phep = ["jpg", "jpeg", "png", "gif", "webp"];

        if (in_array($duoi_file, $dinh_dang_cho_phep)) {

            // Tạo tên ảnh mới để tránh trùng tên.
            $ten_moi = uniqid("anh_") . "." . $duoi_file;

            // Đường dẫn lưu ảnh trong thư mục uploads.
            $duong_dan = "uploads/" . $ten_moi;

            // Chuyển ảnh từ máy tính vào thư mục uploads.
            if (move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $duong_dan)) {
                $image = $ten_moi;
            } else {
                $error = "Không thể lưu ảnh vào thư mục uploads.";
            }

        } else {
            $error = "Chỉ được tải ảnh JPG, JPEG, PNG, GIF hoặc WEBP.";
        }

    } else {
        $error = "Có lỗi xảy ra khi tải ảnh lên.";
    }
}

        $description = trim($_POST["mo_ta"] ?? "");

        if ($name == "" || $price < 0 || $stock < 0) {
            $error = "Vui lòng nhập thông tin sản phẩm hợp lệ.";
        } else {
            // Làm sạch các trường dạng chữ trước khi lưu.
            $name_sql = mysqli_real_escape_string($conn, $name);
            $image_sql = mysqli_real_escape_string($conn, $image);
            $description_sql = mysqli_real_escape_string($conn, $description);

            if ($id > 0) {
                // Cập nhật sản phẩm đã có.
                $sql = "UPDATE san_pham SET
                    ma_danh_muc = $category_id,
                    ten_san_pham = '$name_sql',
                    gia = $price,
                    hinh_anh = '$image_sql',
                    mo_ta = '$description_sql',
                    so_luong_ton = $stock
                    WHERE ma_san_pham = $id";
                mysqli_query($conn, $sql);
                $message = "Đã cập nhật sản phẩm.";
            } else {
                // Thêm sản phẩm mới.
                $sql = "INSERT INTO san_pham
                    (ma_danh_muc, ten_san_pham, gia, hinh_anh, mo_ta, so_luong_ton)
                    VALUES ($category_id, '$name_sql', $price, '$image_sql', '$description_sql', $stock)";
                mysqli_query($conn, $sql);
                $message = "Đã thêm sản phẩm.";
            }
        }
    }

    if ($action == "delete") {
        $id = (int)$_POST["id"];
        mysqli_query($conn, "DELETE FROM san_pham WHERE ma_san_pham = $id");
        $message = "Đã xóa sản phẩm.";
    }
}

// Nếu bấm nút Sửa thì lấy dữ liệu sản phẩm để đưa lên biểu mẫu.
$edit = null;
if (isset($_GET["edit"])) {
    $edit_id = (int)$_GET["edit"];
    $result = mysqli_query($conn, "SELECT * FROM san_pham WHERE ma_san_pham = $edit_id");
    $edit = mysqli_fetch_assoc($result);
}

$categories = mysqli_query($conn, "SELECT * FROM danh_muc ORDER BY ma_danh_muc");
$products = mysqli_query($conn, "SELECT * FROM san_pham ORDER BY ma_san_pham DESC");

$pageTitle = "Quản trị sản phẩm";
require "header.php";
?>

<div class="breadcrumb">Trang chủ / Quản trị</div>
<section class="section">
    <h2>Quản lý sản phẩm</h2>
    <!-- Quản lý danh mục -->
<div class="panel" style="margin-bottom:22px">

    <h3>Quản lý danh mục sản phẩm</h3>

    <!-- Form thêm danh mục -->
    <form method="post">

        <div class="field">
            <label>Tên danh mục</label>

            <input type="text"
                   name="ten_danh_muc"
                   placeholder="Nhập tên danh mục"
                   required>
        </div>

        <button class="btn" name="them_danh_muc">
            Thêm danh mục
        </button>

    </form>

    <hr>

    <h3>Danh sách danh mục</h3>

    <?php
    $ds_danh_muc = mysqli_query(
        $conn,
        "SELECT * FROM danh_muc ORDER BY ma_danh_muc DESC"
    );
    ?>
    <table>
        <tr>
            <th>Mã danh mục</th>
            <th>Tên danh mục</th>
            <th>Thao tác</th>
        </tr>
        <?php while ($dm = mysqli_fetch_assoc($ds_danh_muc)) { ?>
        <tr>
            <td><?php echo $dm["ma_danh_muc"]; ?></td>
            <td><?php echo h($dm["ten_danh_muc"]); ?></td>
            <td>
                <form method="post"
                      style="display:inline"
                      onsubmit="return confirm('Bạn chắc chắn muốn xóa danh mục?')">

                    <input type="hidden"
                           name="ma_danh_muc"
                           value="<?php echo $dm["ma_danh_muc"]; ?>">

                    <button class="btn btn-outline"
                            name="xoa_danh_muc">
                        Xóa
                    </button>

                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
    <?php if ($message != "") { ?><div class="alert"><?php echo h($message); ?></div><?php } ?>
    <?php if ($error != "") { ?><div class="alert"><?php echo h($error); ?></div><?php } ?>

    <div class="panel" style="margin-bottom:22px">
        <h3><?php echo $edit ? "Cập nhật sản phẩm" : "Thêm sản phẩm mới"; ?></h3>

        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?php echo $edit["ma_san_pham"] ?? 0; ?>">

            <div class="field"><label>Tên sản phẩm</label>
                <input name="ten_san_pham" required value="<?php echo h($edit["ten_san_pham"] ?? ""); ?>">
            </div>

            <div class="field"><label>Danh mục</label>
                <select name="ma_danh_muc">
                    <?php while ($category = mysqli_fetch_assoc($categories)) { ?>
                        <option value="<?php echo $category["ma_danh_muc"]; ?>"
                            <?php if (($edit["ma_danh_muc"] ?? 0) == $category["ma_danh_muc"]) echo "selected"; ?>>
                            <?php echo h($category["ten_danh_muc"]); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="field"><label>Giá (VNĐ)</label>
                <input type="number" min="0" name="gia" required value="<?php echo h($edit["gia"] ?? ""); ?>">
            </div>

            <div class="field"><label>Số lượng tồn</label>
                <input type="number" min="0" name="so_luong_ton" required value="<?php echo h($edit["so_luong_ton"] ?? 0); ?>">
            </div>

            <div class="field">
                <label>Chọn ảnh sản phẩm</label>
                <input type="file" name="hinh_anh" accept="image/*">

                <?php if (!empty($edit["hinh_anh"])) { ?>
                    <p>Ảnh hiện tại:</p>
                    <img src="<?php echo h(image_url($edit["hinh_anh"])); ?>"
                        width="120" alt="Ảnh sản phẩm">
                <?php } ?>
            </div>

            <div class="field"><label>Mô tả</label>
                <textarea name="mo_ta" rows="3"><?php echo h($edit["mo_ta"] ?? ""); ?></textarea>
            </div>

            <button class="btn">Lưu sản phẩm</button>
            <?php if ($edit) { ?><a class="btn btn-outline" href="admin.php">Hủy sửa</a><?php } ?>
        </form>
    </div>

    <div class="panel" style="overflow:auto">
        <table>
            <tr><th>Mã</th><th>Sản phẩm</th><th>Giá</th><th>Tồn kho</th><th>Thao tác</th></tr>
            <?php while ($product = mysqli_fetch_assoc($products)) { ?>
                <tr>
                    <td><?php echo $product["ma_san_pham"]; ?></td>
                    <td><?php echo h($product["ten_san_pham"]); ?></td>
                    <td><?php echo money($product["gia"]); ?></td>
                    <td><?php echo $product["so_luong_ton"]; ?></td>
                    <td>
                        <a style="color:var(--orange)" href="admin.php?edit=<?php echo $product["ma_san_pham"]; ?>">Sửa</a>
                        <form method="post" style="display:inline" onsubmit="return confirm('Bạn chắc chắn muốn xóa?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $product["ma_san_pham"]; ?>">
                            <button class="btn btn-outline" style="padding:6px 9px;margin:0">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</section>

<?php require "footer.php"; ?>
