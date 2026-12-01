<?php
    $phim=$_GET['id'];
    $sql="SELECT trailer from phim where id=$phim";
    $res=mysqli_query($conn,$sql);
    $trailer=mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        iframe{
            width: 1280px;
            height: 720px;
        }
    </style>
</head>
<body> 
    <iframe width="560" height="315" src="<?php echo $trailer['trailer'] ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe> 
    
</body>
</html>