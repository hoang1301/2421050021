<?php
    $id=$_GET['id'];
     $sql="SELECT p.id, p.ten_phim, p.quoc_gia, p.nam, p.do_tuoi, p.mo_ta,
                   dd.ho_ten, tl.ten_the_loai, p.trailer, p.poster, p.banner
            FROM phim p
            JOIN dao_dien dd ON p.dao_dien_id = dd.id
            JOIN phim_the_loai ptl ON p.id = ptl.phim_id
            JOIN the_loai tl ON ptl.the_loai_id = tl.id
            WHERE p.id = $id ";
     $res=mysqli_query($conn,$sql);
     $phim=mysqli_fetch_assoc($res);
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .anh-phimm{
    width: 100% ;
    margin: 0 ;
    margin-left: 30px;
    display: flex;
    justify-content: flex-start;
}
.linh-xem{
    display: inline-block;
    background-color: #FFE093;
    color: black;
    width: 140px;
    height: 50px;
    display: inline-flex;
    align-items: center;       
    justify-content: center;   
    border-radius: 20px;
    
}
.anhh{
    width: 500px;
    height: auto;
    margin: 0 ;
    border-radius: 10px;
}
.thong-tin{
    margin-left: 30px;
}
     
    </style>
</head>
<body>
   <div class="anh-phimm"> <img class="anhh" src="<?php echo $phim['banner']?>" alt="">
        <div class="thong-tin">
            <h2><?php echo $phim['ten_phim']?></h2>
            <p>Đạo Diễn:<?php echo $phim['ho_ten']?></p>
            <p>Thể loại:<?php echo $phim['ten_the_loai'] ?></p>
            <p>Chi tiết:<?php echo $phim['mo_ta']?></p>
            <a class="linh-xem" href="index.php?page_layout=xemphim&id=<?php echo $id?>">XEM PHIM</a>
            
        </div>


    </div>


    
</body>
</html>
