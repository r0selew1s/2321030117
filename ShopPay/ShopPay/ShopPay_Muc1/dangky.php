
<?php
// Kết nối database và sử dụng session.
require_once "db.php";

// Nếu đã đăng nhập thì chuyển về trang chủ.
if (logged_in()) {
    header("Location: index.php");
    exit;
}

$error = "";

// Kiểm tra khi người dùng nhấn nút Đăng ký.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Lấy thông tin từ biểu mẫu.
    $name = trim($_POST["ho_ten"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["so_dien_thoai"] ?? "");
    $password = $_POST["mat_khau"] ?? "";

    // Kiểm tra thông tin nhập vào.
    if ($name == "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = "Vui lòng nhập đầy đủ thông tin và mật khẩu ít nhất 6 ký tự.";
    } else {

        // Chuyển dữ liệu về dạng an toàn trước khi truy vấn SQL.
        $name_sql = mysqli_real_escape_string($conn, $name);
        $email_sql = mysqli_real_escape_string($conn, $email);
        $phone_sql = mysqli_real_escape_string($conn, $phone);

        // Kiểm tra email đã tồn tại chưa.
        $kiem_tra = mysqli_query($conn, "SELECT * FROM nguoi_dung WHERE email = '$email_sql'");

        if (mysqli_num_rows($kiem_tra) > 0) {

            // Nếu email đã tồn tại thì thông báo.
            $error = "Email này đã được đăng ký. Vui lòng sử dụng email khác.";

        } else {

            // Mã hóa mật khẩu trước khi lưu.
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Thêm tài khoản mới vào database.
            $sql = "INSERT INTO nguoi_dung
                    (ho_ten, email, mat_khau, so_dien_thoai)
                    VALUES ('$name_sql', '$email_sql', '$password_hash', '$phone_sql')";

            if (mysqli_query($conn, $sql)) {

                // Lấy mã người dùng vừa tạo.
                $new_id = mysqli_insert_id($conn);

                // Lưu thông tin tài khoản vào session.
                $_SESSION["user"] = [
                    "ma_nguoi_dung" => $new_id,
                    "ho_ten" => $name,
                    "email" => $email,
                    "vai_tro" => 0
                ];

                // Chuyển về trang chủ sau khi đăng ký.
                header("Location: index.php");
                exit;

            } else {
                $error = "Đăng ký không thành công. Vui lòng thử lại.";
            }
        }
    }
}

// Đặt tiêu đề trang.
$pageTitle = "Đăng ký";

// Gọi phần đầu trang.
require "header.php";
?>

<div class="form-wrap panel">
    <h1>Tạo tài khoản ShopPay</h1>
    <p class="muted">Đăng ký miễn phí để mua sắm thuận tiện hơn.</p>

    <?php if ($error != "") { ?>
        <div class="alert">
            <?php echo h($error); ?>
        </div>
    <?php } ?>

    <form method="post">
        <div class="field">
            <label>Họ và tên</label>
            <input type="text" name="ho_ten" required>
        </div>

        <div class="field">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="field">
            <label>Số điện thoại</label>
            <input type="text" name="so_dien_thoai">
        </div>

        <div class="field">
            <label>Mật khẩu (ít nhất 6 ký tự)</label>
            <input type="password" name="mat_khau" minlength="6" required>
        </div>

        <button type="submit" class="btn" style="width:100%">
            Đăng ký
        </button>
    </form>

    <p class="muted">
        Đã có tài khoản?
        <a style="color:var(--orange)" href="dangnhap.php">Đăng nhập</a>
    </p>
</div>

<?php
// Gọi phần chân trang.
require "footer.php";
?>
