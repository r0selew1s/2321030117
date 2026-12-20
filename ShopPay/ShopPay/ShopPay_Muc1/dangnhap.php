<?php
// Trang đăng nhập dành cho khách hàng và quản trị viên.
require_once "db.php";

if (logged_in()) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["mat_khau"] ?? "";
    $email_sql = mysqli_real_escape_string($conn, $email);

    // Tìm tài khoản theo email.
    $result = mysqli_query($conn, "SELECT * FROM nguoi_dung WHERE email = '$email_sql' LIMIT 1");
    $user = mysqli_fetch_assoc($result);

    // So sánh mật khẩu nhập vào với mật khẩu đã mã hóa trong database.
    if ($user && password_verify($password, $user["mat_khau"])) {
        $_SESSION["user"] = [
            "ma_nguoi_dung" => $user["ma_nguoi_dung"],
            "ho_ten" => $user["ho_ten"],
            "email" => $user["email"],
            "vai_tro" => $user["vai_tro"]
        ];

        $next_page = $_SESSION["return_to"] ?? "index.php";
        unset($_SESSION["return_to"]);
        header("Location: " . $next_page);
        exit;
    } else {
        $error = "Email hoặc mật khẩu không chính xác.";
    }
}

$pageTitle = "Đăng nhập";
require "header.php";
?>

<div class="form-wrap panel">
    <h1>Chào mừng trở lại!</h1>
    <p class="muted">Đăng nhập để tiếp tục mua sắm tại ShopPay.</p>

    <?php if ($error != "") { ?><div class="alert"><?php echo h($error); ?></div><?php } ?>

    <form method="post">
        <div class="field"><label>Email</label><input type="email" name="email" required></div>
        <div class="field"><label>Mật khẩu</label><input type="password" name="mat_khau" required></div>
        <button class="btn" style="width:100%">Đăng nhập</button>
    </form>

    <p class="muted">Chưa có tài khoản? <a style="color:var(--orange)" href="dangky.php">Đăng ký ngay</a></p>
</div>

<?php require "footer.php"; ?>
