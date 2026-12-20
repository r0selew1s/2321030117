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
    <a href="index.php?trang=themmoiphim">Thêm mới</a>
    <h1>Danh sách phim</h1>
    <table>
        <tr>
            <th>id</th>
            <th>Tên phim</th>
            <th>Thời lượng</th>
            <th>Năm</th>
            <th>Giới thiệu</th>
            <th>Đạo diễn</th>
            <th>Thể loại</th>
            <th>Trailer</th>
            <th>Poster</th>
            <th>Chức năng</th>
        </tr>
        <?php
            $sql = "select p.*, dd.ten_dao_dien, tl.ten_the_loai from phim p 
                    join dao_dien dd on p.dao_dien_id = dd.id
                    join phim_the_loai ptl on p.id = ptl.phim_id
                    join the_loai tl on ptl.the_loai_id = tl.id";
            $ketQua = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($ketQua)){         
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten_phim'] ?></td>
            <td><?php echo $row['thoi_luong'] ?></td>
            <td><?php echo $row['nam'] ?></td>
             <td><?php echo $row['gioi_thieu'] ?></td>
            <td><?php echo $row['ten_dao_dien'] ?></td>
            <td><?php echo $row['ten_the_loai'] ?></td>
            <td><?php echo $row['trailer'] ?></td>
            <td><img src="<?php echo $row['poster'] ?>" alt=""></td>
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