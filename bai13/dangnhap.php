<?php
        session_start();
    if (isset($_POST['user'], $_POST['password'])) {
        $user = $_POST['user'];
        $password = $_POST['password'];
        $sql = "SELECT * FROM `nguoi_dung` WHERE ten_dang_nhap = '$user' and mat_khau = '$password'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $tdn=mysqli_fetch_assoc($result);
            $_SESSION['dangnhap'] = $tdn['ten_dang_nhap'];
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
    <title>DangNhap</title>
    <style>
        body{
            background-color: #000000;
        }
        
        .khoi{
            border: none;
            border-radius: 10px;
            width: 450px;
            margin: 20vh auto;
            background-color: #71C9CE;
            height: 350px;
            text-align: center;
            
        }
        .nhap{
            display: flex;
            flex-direction:column;
        }
        input{
            padding:5px 0;
            margin:10px 0;
            border-radius: 5px;
        }
        form{
            padding: 10px;
        }
        h1{
            margin: 5px 2px;
        }
        .nhap input{
            height: 30px;
            color: #000000;
        }
        .nhap button{
            margin-left: 33px;
            width: 350px;
            height: 45px;
            border: none;
            background-color: #A6E3E9;
            border-radius: 10px;
        }
        .nhap a{
            margin-left: 33px;
            width: 350px;
            height: 45px;
            border: none;
            background-color: #A6E3E9;
            border-radius: 10px;
            text-decoration: none;
            color: black;
            margin-top: 10px;
            text-align: center;
        }
        .error-msg {
            color: #b00020;
            margin: 6px 0;
            font-size: 14px;
        }
        
    </style>
</head>
<body>

    <div class="khoi">
        <div class="" >
            <h1>Đăng nhập</h1>
            <?php if (isset($dangnhap_error)) { ?>
                <p class="error-msg"><?php echo htmlspecialchars($dangnhap_error); ?></p>
            <?php } ?>

            <form class="nhap" method="POST">
                <!-- <p><b>Tên đăng nhập</b></p> -->
                <input type="text" name="user" id="" placeholder="Tên đăng nhập">
                <!-- <p><b>Mật khẩu</b></p> -->
                <input type="password" name="password" id="" placeholder="Mật khẩu">
                <button>Đăng nhập</button>
                <a href="themtaikhoan.php"><p>Dang Ki</p></a>
            </form>
        </div>
    </div>
</body>