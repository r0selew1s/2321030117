<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table{
            width: 100%;
        }
        tr,th,td{
            border: 1px solid black;
        }

        a{
            text-decoration: none;
        }

        .xoa{
            color: red;
        }
    </style>
</head>
<body>
    <a href="index.php?trang=themmoitaikhoan">Thêm mới</a>
    <h1><font color="blue">Danh sách tài khoản</font></h1>
    <table>
        <tr>
            <th><font color="blue">id</font></th>
            <th><font color="blue">Tên Đăng Nhập</font></th>            
            <th><font color="blue">Email</font></th>
            <th><font color="blue">Số Điện Thoại</font></th>
            <th><font color="blue">Chức Năng</font></th>
        </tr>
        <?php
            $sql = "select * from nguoi_dung_sach_dt";
            $ketQua = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($ketQua)){         
        ?>
        <tr>
            <td><font color="blue"><?php echo $row['id'] ?></font></td>
            <td><font color="blue"><?php echo $row['ten_dang_nhap'] ?></font></td>
            <td><font color="blue"><?php echo $row['email'] ?></font></td>
            <td><font color="blue"><?php echo $row['so_dien_thoai'] ?></font></td>
            <td>
                <a href="index.php?trang=capnhattaikhoan&id=<?php echo $row['id'] ?>">Sửa</a>
                <a class="xoa" href="index.php?trang=xoataikhoan&id=<?php echo $row['id'] ?>">Xóa</a>
            </td>
        </tr>
        <?php 
            }
        ?>
    </table>
</body>
</html>