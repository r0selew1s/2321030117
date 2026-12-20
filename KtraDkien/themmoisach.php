<?php
    if(isset($_POST['tenSach'])
        && isset($_POST['tacGia'])
        && isset($_POST['nam'])
        && isset($_POST['gioiThieu']))
        {
            $tenSach = $_POST['ten_sach'];
            $tacGia = $_POST['tac_gia'];
            $nam = $_POST['nam'];
            $gioiThieu = $_POST['gioi_thieu'];
            if(!empty($tenSach) 
                && !empty($nam)
                && !empty($tacGia)
                && !empty($gioiThieu)
            ){
                        $sqlsach = "INSERT INTO `sach`(`ten_sach`, `tac_gia`, `nam`, `gioi_thieu`)
                        VALUES ('$tenSach','$tacGia','$nam','$gioiThieu')";

                        if(mysqli_query($conn, $sqlsach)){
                         
                        }
                        else{
                            echo "thêm không thành công!";
                        }
                    }
                }   
            }else{
                echo "Vui lòng nhập đầy đủ thông tin!";
            }
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        form{
            width: 30%;
            margin: 20px auto;
            padding: 20px;
            background-color: antiquewhite;
        }
    </style>
</head>
<body>
    <h1>Thêm sách mới</h1>
    <form action="index.php?trang=themsachmoi" method="POST" enctype="multipart/form-data">
        <div>
            <p>Tên sach</p>
            <input name="tenSach" type="text">
        </div>
        <div>
            <p>Tác giả</p>
            <input name="tacGia" type="text">
        </div>
        <div>
            <p>Thông tin đầu sách</p>
            <textarea name="thongTinDauSach"></textarea>
        </div>
        <div>
    
        <div>
            <button>Thêm</button>
        </div>
    </form>
</body>
</html>