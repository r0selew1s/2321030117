<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <style>
        body{
    background-color: #d6eaf1;
    color: white;
        ul{
            margin: 0px;
        }
        nav{
            background-color: aqua;
        }
        ul{
            display: flex;
            gap: 20px;
        }
        li{
            list-style: none;
            padding: 10px;
            a{
                text-decoration: none;
                color: black;
                font-weight: bold;
            }
            a:hover{
                background-color: grey;
            }
        }
    </style>
</head>
<body>
    <?php
        include("connect.php");
        session_start();
        if(!isset($_SESSION['dangNhapThanhCong']) && !$_SESSION['dangNhapThanhCong'] == "sucses"){
            header('location: dangnhap.php');
        }
    ?>
    <nav>
        <ul>
            <li><a href="index.php?trang=taikhoan">Tài khoản</a></li>
            <li><a href="index.php?trang=sach">Sách</a></li>
            <li><a href="index.php?trang=dangxuat">Đăng xuất</a></li>
        </ul>
    </nav>
    <?php
        if(isset($_GET['trang'])){
            switch($_GET['trang']){
                case "taikhoan":
                    include("taikhoan.php");
                    break;
                case "sach":
                    include("sach.php");
                    break;
                case "themmoitaikhoan":
                    include("themmoitaikhoan.php");
                    break;
                case "capnhattaikhoan":
                    include("capnhattaikhoan.php");
                    break;
                case "themmoisach":
                    include("themmoisach.php");
                    break;
                case "xoataikhoan":
                    include("xoataikhoan.php");
                    break;
                case "dangxuat":
                    session_destroy();
                    header('location: dangnhap.php');
                    break;
            } 
        }
    ?>
</body>
</html>