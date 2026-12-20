<?php
    if(isset($_POST['tenPhim'])
        && isset($_POST['thoiLuong'])
        && isset($_POST['nam'])
        && isset($_POST['gioiThieu'])
        && isset($_POST['theLoai'])
        && isset($_POST['daoDien'])
        && isset($_POST['trailer']))
        {
            $tenPhim = $_POST['tenPhim'];
            $thoiLuong = $_POST['thoiLuong'];
            $nam = $_POST['nam'];
            $gioiThieu = $_POST['gioiThieu'];
            $theLoai = $_POST['theLoai'];
            $daoDien = $_POST['daoDien'];
            $trailer = $_POST['trailer'];
            if(!empty($tenPhim)
                && !empty($thoiLuong)
                && !empty($nam)
                && !empty($gioiThieu)
                && !empty($theLoai)
                && !empty($daoDien)
                && !empty($trailer))
            {
                //người dùng nhập đủ thông tin
                #########Bắt đầu xử lý thêm ảnh
                // Xử lý ảnh
                $target_dir = "upload/";
                $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);

                $uploadOk = 1;
                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                // Kiểm tra xem file ảnh có hợp lệ không
                if(isset($_POST["submit"])) {
                    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
                    if($check !== false) {
                        $uploadOk = 1;
                    } else {
                        echo "File không phải là ảnh.";
                        $uploadOk = 0;
                    }
                }

                // Kiểm tra nếu file đã tồn tại
                if (file_exists($target_file)) {
                    echo "File này đã tồn tại trên hệ thông";
                    $uploadOk = 2;
                }

                // Kiểm tra kích thước file
                // if ($_FILES["fileToUpload"]["size"] > 500000) {
                //     echo "File quá lớn";
                //     $uploadOk = 0;
                // }

                // Cho phép các định dạng file ảnh nhất định
                if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
                && $imageFileType != "gif" ) {
                    echo "Chỉ những file JPG, JPEG, PNG & GIF mới được chấp nhận.";
                    $uploadOk = 0;
                }
                
                #########Kết thúc xử lý ảnh
                if($uploadOk == 0){
                    echo "File của bạn chưa được tải lên";
                }
                else{
                    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                        #code cũ
                        $sqlPhim = "INSERT INTO `phim`(`ten_phim`, `thoi_luong`, `nam`, `gioi_thieu`, `dao_dien_id`, `trailer`, `poster`)
                        VALUES ('$tenPhim','$thoiLuong','$nam','$gioiThieu','$daoDien','$trailer','$target_file')";

                        

                        if(mysqli_query($conn, $sqlPhim)){
                            $phim_id = mysqli_insert_id($conn);
                            $sqlPhimTheLoai = "INSERT INTO `phim_the_loai`(`phim_id`, `the_loai_id`) VALUES ('$phim_id','$theLoai')";
                            if(mysqli_query($conn, $sqlPhimTheLoai)){
                                header("location: index.php?trang=phim");
                            }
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
    <h1>Thêm mới phim</h1>
    <form action="index.php?trang=themmoiphim" method="POST" enctype="multipart/form-data">
        <div>
            <p>Tên phim</p>
            <input name="tenPhim" type="text">
        </div>
        <div>
            <p>Thời lượng</p>
            <input name="thoiLuong" type="number">
        </div>
        <div>
            <p>Năm</p>
            <input name="nam" type="number">
        </div>
        <div>
            <p>Giới thiệu</p>
            <textarea name="gioiThieu"></textarea>
        </div>
        <div>
            <p>Thể loại</p>
            <select name="theLoai" id="">
                 <?php
                    $sqlTheLoai = "select * from the_loai";
                    $ketQuaTheLoai = mysqli_query($conn, $sqlTheLoai);
                    while($row = mysqli_fetch_assoc($ketQuaTheLoai)){     
                ?>
                    <option value="<?php echo $row['id'] ?>"><?php echo $row['ten_the_loai'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <p>Đạo diễn</p>
            <select name="daoDien" id="">
                 <?php
                    $sqlDaoDien = "select * from dao_dien";
                    $ketQuaDaoDien= mysqli_query($conn, $sqlDaoDien);
                    while($row = mysqli_fetch_assoc($ketQuaDaoDien)){     
                ?>
                    <option value="<?php echo $row['id'] ?>"><?php echo $row['ten_dao_dien'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <p>Trailer</p>
            <input name="trailer" type="text">
        </div>
        <div>
            <p>Poster</p>
            <input name="fileToUpload" type="file">
        </div>
        <div>
            <button>Thêm</button>
        </div>
    </form>
</body>
</html>