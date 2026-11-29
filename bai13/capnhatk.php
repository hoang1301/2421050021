<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThemTaiKhoan</title>
    <style>
    .khoi{
            border: 1px solid black;
            border-radius: 2px;
            width: 250px;
            margin: 20vh auto;
            background-color: antiquewhite;
            display: flex;
            text-align: center;
        }
    input{
        width: 100%;
        height: 30px;

        margin:10px 0;
        border-radius: 5px;
    }
    form{
        padding: 10px;
    }
    h1{
        text-align: center;
        margin: 5px 2px;
    }
    .gt{
        display: flex;
    }
    </style>
</head>
<?php
    include 'connect.php';
    $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
    $sql="select * from nguoi_dung where id=$id ";
    $result=mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);
     if($_SERVER['REQUEST_METHOD']=='POST'){
      $tenDangNhap = $_POST['tenDangNhap'] ?? '';
    $matKhau = $_POST['matKhau'] ?? '';
    $email = $_POST['email'] ?? '';
    $hoten = $_POST['hoten'] ?? '';
    $ngaysinh = $_POST['ngaysinh'] ?? '';
    $sdt = $_POST['sdt'] ?? '';
    $gioitinh = $_POST['gioitinh'] ?? '';
    $res="UPDATE nguoi_dung
            SET ten_dang_nhap='$tenDangNhap',
                mat_khau='$matKhau',
                email='$email',
                ho_ten='$hoten',
                ngay_sinh='$ngaysinh',
                sdt='$sdt',
                gioi_tinh='$gioitinh'
            WHERE id = $id;";
    mysqli_query($conn,$res);
    header('Location:index.php?page_layout=taikhoan');
  }
   


?>
<body>
    <div class=khoi>
        <div>
        <h1>Sửa thông tin</h1>
        <form action="capnhatk.php" method="POST">
            <div class="">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <input type="text" name="tenDangNhap" id="" placeholder="<?php echo $row['ten_dang_nhap']; ?>" >
            </div>
            <div class="">
                <input type="password" name="matKhau" id="" placeholder="******" >
            </div>
            <div class="">
                <input type="email" name="email" id="" placeholder="<?php echo $row['email']; ?>" >
            </div>
            <div class="">
                <input type="text" name="hoten" id="" placeholder="<?php echo $row['ho_ten']; ?>" >
            </div>
            <div class="">
                <input type="date" name="ngaysinh" id="" placeholder="<?php echo $row['ngay_sinh']; ?>" >
            </div>
            <div class="">
                <input type="text" name="sdt" id="" placeholder="<?php echo $row['sdt']; ?>" >
            </div>
            <div class="gt">
                <input type="radio" name="gioitinh" id="nam" value="1" > Nam
                <input type="radio" name="gioitinh" id="nu" value="0"> Nữ
                <br>
                <br>
                <p>ban dau:<?php echo $row['gioi_tinh'] == 1 ? 'Nam' : 'Nữ'; ?></p>
            </div>
            <button type="submit">Thêm</button>
        </form>
        </div>
    </div>
    
</body>
</html>
<?php
 
?>
