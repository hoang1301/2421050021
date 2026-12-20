<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "connect.php";

if (isset($_POST['user'], $_POST['email'], $_POST['password'], $_POST['password2'])) {
    $user = trim($_POST['user']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    if ($password != $password2) {
        $dangky_error = "Mật khẩu nhập lại không khớp!";
    } else {
        // kiểm tra tên đăng nhập hoặc email đã có chưa
        $sql = "SELECT * FROM `nguoi_dung` WHERE ten_dang_nhap = '$user' OR email = '$email'";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $dangky_error = "Tên đăng nhập hoặc email đã được sử dụng!";
        } else {
            $sql = "INSERT INTO `nguoi_dung` (ten_dang_nhap, email, mat_khau, vai_tro)
                    VALUES ('$user', '$email', '$password', 'user')";

            if (mysqli_query($conn, $sql)) {
                header("Location: dangnhap.php");
                exit;
            } else {
                $dangky_error = "Đăng ký thất bại, vui lòng thử lại!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký</title>
    <style>
        body{
            background-color:black ;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
        }
        .logo{
            width: 85.88px;
            height: 80px;
        }
        h1{
            color: white;
        }
        form{
            width: 324px;
            margin: 0 auto;
            text-align: left;
        }
        form p{
            margin: 16px 0 8px;
            color: white;
        }
        form input{
            width: 100%;
            height: 48px;
            padding: 0 14px;
            box-sizing: border-box;
            border: 1px solid #727272;
            border-radius: 6px;
            background-color: #242424;
            color: white;
            font-size: 15px;
        }
        .nut{
            display: block;
            margin: 30px auto 0;
            width: 300px;
            height: 48px;
            border: none;
            border-radius: 9999px;
            background-color: yellow;
            cursor: pointer;
        }
        .dk{
            display: block;
            margin: 10px auto 0;
            width: 300px;
            height: 48px;
            line-height: 48px;
            text-align: center;
            background-color: yellow;
            color: black;
            border-radius: 9999px;
            text-decoration: none;
        }
        .error-msg {
            color: #b00020;
            margin: 6px 0;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div>
        <img class="logo" src="img/logo.png" alt="">
    </div>
    <h1><b>Đăng ký tài khoản</b></h1>
    <?php if (isset($dangky_error)) { ?>
        <p class="error-msg"><?php echo htmlspecialchars($dangky_error); ?></p>
    <?php } ?>
    <form action="" method="POST">
        <p><b>Tên đăng nhập</b></p>
        <input type="text" name="user" required>
        <p><b>Email</b></p>
        <input type="email" name="email" required>
        <p><b>Mật Khẩu</b></p>
        <input type="password" name="password" required>
        <p><b>Nhập lại mật khẩu</b></p>
        <input type="password" name="password2" required>
        <button class="nut">Đăng ký</button>
    </form>
    <a class="dk" href="dangnhap.php">Đăng nhập</a>
</body>
</html>
