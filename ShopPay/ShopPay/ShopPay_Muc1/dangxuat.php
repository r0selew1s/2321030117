<?php
// Xóa thông tin đăng nhập khỏi session để đăng xuất.
require_once "db.php";
unset($_SESSION["user"]);
header("Location: index.php");
exit;
