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
                color: black;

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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenDangNhap = $_POST['tenDangNhap'] ?? '';
    $matKhau = $_POST['matKhau'] ?? '';
    $email = $_POST['email'] ?? '';
    $hoten = $_POST['hoten'] ?? '';
    $ngaysinh = $_POST['ngaysinh'] ?? '';
    $sdt = $_POST['sdt'] ?? '';
    $gioitinh = $_POST['gioitinh'] ?? '';

    $res = "INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, email, ho_ten, ngay_sinh, sdt, gioi_tinh) 
            VALUES('$tenDangNhap','$matKhau','$email','$hoten','$ngaysinh','$sdt','$gioitinh')";
    mysqli_query($conn, $res);
    
}
?>
<body>
    <div class="khoi">
        <div>
        <h1>Thêm tài khoản</h1>
        <form action="index.php?page_layout=themtaikhoan" method="POST">
            <div>
                <input type="text" name="tenDangNhap" placeholder="Tên đăng nhập" required>
            </div>
            <div>
                <input type="password" name="matKhau" placeholder="Mật khẩu" required>
            </div>
            <div>
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <div>
                <input type="text" name="hoten" placeholder="Họ và tên" required>
            </div>
            <div>
                <input type="date" name="ngaysinh" placeholder="Ngày sinh" required>
            </div>
            <div>
                <input type="text" name="sdt" placeholder="Số điện thoại" required>
            </div>
            <div class="gt">
                <input type="radio" name="gioitinh" id="nam" value="1" required> Nam
                <input type="radio" name="gioitinh" id="nu" value="0"> Nữ
            </div>
            <button type="submit">Thêm</button>
        </form>
        </div>
    </div>
</body>
</html>