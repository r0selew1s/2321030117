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

        img{
            width: 50%;
        }
    </style>
</head>
<body>
    <a href="index.php?trang=themmoisach">Thêm mới</a>
    <h1><font color="blue">Danh sách</font></h1>
    <table>
        <tr>
            <th><font color="blue">ID</font></th>
            <th><font color="blue">Tên Sách</font></th>
            <th><font color="blue">Năm</font></th>
            <th><font color="blue">Tác giả</font></th>
            <th><font color="blue">Thông tin</font></th>
            <th><font color="blue">Chức năng</font></th>
        </tr>
        <?php
            $sql = "select * from sach p";
            $ketQua = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($ketQua)){         
        ?>
        <tr>
            <td><font color="blue"><?php echo $row['id'] ?></font></td>
            <td><font color="blue"><?php echo $row['ten_sach'] ?></font></td>
            <td><font color="blue"><?php echo $row['nam'] ?></font></td>
            <td><font color="blue"><?php echo $row['gioi_thieu'] ?></font></td>
            <td><font color="blue"><?php echo $row['tac_gia_id'] ?></font></td>

            <td>
                <a href="index.php?trang=capnhattaikhoan&id=<?php echo $row['id'] ?>">Cập nhật</a>
                <a class="xoa" href="index.php?trang=xoaphim&id=<?php echo $row['id'] ?>">Xóa</a>
            </td>
        </tr>
        <?php 
            }
        ?>
    </table>
</body>
</html>