<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<?php
        include 'connect.php';
         if(isset($_GET['page_layout'])){
            $page = $_GET['page_layout'];
            switch($page){
                case 'trangchu':
                    include 'trangchu.php';
                    break;
                case 'taikhoan':
                    include 'taikhoan.php';
                    break;
                case 'danhmuc':
                    include 'danhmuc.php';
                    break;
                case 'phim':
                    include 'phim.php';
                    break;
                case 'xoaphim':
                    include 'xoaphim.php';
                break;
                case 'suaphim':
                    include 'suaphim.php';
                break;
                case 'themphim':
                    include 'themphim.php';
                break;
                case 'themdaodien':
                    include 'themdaodien.php';
                break;
                case 'themtheloai':
                include 'themtheloai.php';
                break;
                case 'suatheloai':
                    include 'suatheloai.php';
                break;
                case 'xoatheloai':
                     include 'xoatheloai.php';
                break;
               case 'capnhatk':
                    include 'capnhatk.php';
                break;
            }
        }
       
        $sql_linhtinh="Select * from linhtin";
        $res_lt=mysqli_query($conn,$sql_linhtinh);
        $banner=mysqli_fetch_assoc($res_lt);


?>
<body>
   <header>
        <ul class="thanh-chuc-nang">
            <li><img class="logo" src="https://occ.a.nflxso.net/dnmt/api/v6/iL4oJVDYZ8KLSrJ6eG2OwtghbfQ/AAAAAfvXMV3j5jJJXHjWo2Gzv6WgejyykrPhC9EcFZUmNc8K7TEnKH0bpu6QcY6xacpJ3nIGLg_23K6IhF5es11UpRhFBqmonagG17QKc71Yo5VREDM2ZMZ4AHKOnEIPj8i5NEON31iYaZQ.svg" alt=""></li>
            <li>Trang Chủ</li>
            <li>Nhân vật</li>
            <li>Series</li>
            <li>Phim</li>
            <li>Mới & Phổ biến</li>
            <li>Netfix của tôi</li>
            <li>duyệt theo ngôn ngữ</li>
        </ul>
   </header>
   <main>
        
        <div class="moi"><img src="<?php echo $banner['link']?>" alt=""></div>
        <?php
            $ds_tl="select * from the_loai";
            $res=mysqli_query($conn,$ds_tl);
            
           
            while( $tl=mysqli_fetch_assoc($res)){
            $tl_id=$tl['id'];
            $sql_phim = "SELECT p.id, p.ten_phim, p.quoc_gia, p.nam, p.do_tuoi, p.mo_ta, p.trailer, p.poster, p.banner, dd.ho_ten, tl.ten_the_loai 
                        FROM phim p 
                        JOIN dao_dien dd ON p.dao_dien_id = dd.id 
                        JOIN phim_the_loai ptl ON p.id = ptl.phim_id 
                        JOIN the_loai tl ON ptl.the_loai_id = tl.id 
                        WHERE tl.id = $tl_id";                
            $res_phim=mysqli_query($conn,$sql_phim);
               
              
        ?>
          
          <div class="phim">
            <p><?php echo $tl['ten_the_loai']; ?></p>
            <ul class="list-phim">
                
                
                <?php while($phim=mysqli_fetch_assoc($res_phim)) {
                    
                ?>
                    <li class="anh-phim"><img src="<?php echo $phim['banner']?>" alt=""> <p><?php echo $phim['ten_phim'] ?></p> </li>   
                <?php } ?>
            </ul>

          </div>
        <?php    
            }
        ?>
       
   </main>
   <footer>
        <div class="gioi-thieu">
            <div class="gt">
                <ul>
                    <li>Mô tả âm thanh</li>
                    <li>Việc làm</li>
                    <li>Tùy chọn cookie</li>
                </ul>
            </div>
             <div class="gt">
                <ul>
                    <li>Thẻ quà tặng</li>
                    <li>Điều khoản sử dụng</li>
                    <li>Thông tin doanh nghiệp</li>
                </ul>
            </div>
             <div class="gt">
                <ul>
                    <li>Trung tâm da phương tiện</li>
                    <li>Quyền riêng tư</li>
                    <li>Liên hệ với chúng tôi</li>
                </ul>
            </div>
            <div class="gt">
                <ul>
                    <li>Quan hẹ với nhà đầu tư</li>
                    <li>Thông báo pháp lý</li>
                    
                </ul>
            </div>
        </div>
   </footer>
    
</body>
</html>