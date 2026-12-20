<?php
    session_start();
    include('connect.php');
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $tendn=$_POST['user'];
        $pass=$_POST['pass'];
        $sql="Select * From user where username='$tendn'&& PASSWORD='$pass'";
        $res=mysqli_query($conn,$sql);
        if(mysqli_num_rows($res)>0){
            echo"da ketnoi"; 
        }

    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="dangnhap.php" method="POST">
        username:<input type="text" name="user" >
        <br>
        password: <input type="password" name="pass" id="">
        <br>
        <button type="submit">submit</button>
    </form>
    
</body>
</html>
