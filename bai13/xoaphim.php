<?php

    $id=$_GET['id'];
     mysqli_query($conn, "DELETE FROM phim_the_loai WHERE phim_id = $id");
    $sql="Delete From phim where id=$id";
    mysqli_query($conn,$sql);
    header("Location:index.php?page_layout=phim");
    
?>