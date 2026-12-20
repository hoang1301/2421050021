<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "connect.php";

if (isset($_POST['user'], $_POST['password'])) {
    $user = trim($_POST['user']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM `nguoi_dung` WHERE (ten_dang_nhap = '$user' OR email = '$user') AND mat_khau = '$password'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $tdn = mysqli_fetch_assoc($result);
        $_SESSION['ten_dang_nhap'] = $tdn['ten_dang_nhap'];
        $_SESSION['vai_tro'] = $tdn['vai_tro'];
        header("Location: index.php");
        exit;
    } else {
        $dangnhap_error = "Tên đăng nhập hoặc mật khẩu không chính xác!";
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
    <H1><b>Chào mừng bạn đã quay trở lại</b></H1>
    <?php if (isset($dangnhap_error)) { ?>
                <p class="error-msg"><?php echo htmlspecialchars($dangnhap_error); ?></p>
            <?php } ?>
    <form action="" method="POST">
        <p><b>Tên đăng nhập</b></p>
        <input type="text" name="user" id="email">
        <p><b>Mật Khẩu</b></p>
        <input type="password" name="password" id="mat_khau">
        <button class="nut">Đăng nhập</button>        
    </form>
    <a class="dk" href="dangky.php">Đăng ký</a>
    
</body>
</html>