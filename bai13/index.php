<?php
     session_start();
     include 'connect.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
   <header>
   
       <div class="thanh-chuc-nang">
            <div class="phai">
                  
                   <ul>
                        <li><a href="index.php?page_layout=trangchu"><img class="logo" src="logo.svg"></a></li>
                        <li><a href="index.php?page_layout=trangchu">Trang Chủ</a></li>
                        <li><a href="index.php?page_layout=daodien">Nhân vật</a></li>   
                        <li><a href="index.php?page_layout=phim">Phim</a></li>
                        <li>Netfix của tôi</li>
                       
                   </ul>
                    
                
            </div>
           <div class="trai">
                <?php
                    if(isset($_SESSION['dangnhap'])){
         
                ?>
                <ul>    <li>Xin chào, <b><?php echo $_SESSION['dangnhap']; ?></a></li>  <li><a href="index.php?page_layout=dangxuat">dang xuat</a></li> </ul>
               
                
                <?php } else{?>
                    <ul>
                        <li><a href=dangnhap.php">Đăng Nhập</a></li>
                        <li><a href="">Đăng kí</a></li>
                    </ul>
                <?php } ?>
               
                
                <ul>
                    
                </ul>       
          </div>
            
       </div>
       
   </header>
  
        <main>
        <?php
        $page = $_GET['page_layout'] ?? 'trangchu';

        switch($page){
            case 'dangnhap':
                include 'dangnhap.php';
                break;
            case 'dangki':
                include 'themtaikhoan.php';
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
            case 'dangxuat':
                include 'dangxuat.php';
                break;
            case 'xemphim':
                include 'xemphim.php';
                break;
            case 'daodien':
                include 'daodien.php';
                break;
            case 'xoadaodien':
                include 'xoadaodien.php';
                break;
            case 'chitiet':
                include 'chitiet.php';
                break;
            case 'trangchu':
            default:
                $sql_linhtinh = "SELECT * FROM linhtin";
                $res_lt = mysqli_query($conn, $sql_linhtinh);
                $banner = mysqli_fetch_assoc($res_lt);
        ?>
                <div class="moi"><a href="http://localhost:3000/index.php?page_layout=xemphim&id=18"><img src="<?php echo $banner['link']?>"</a></div>
                <?php
                $ds_tl = "SELECT * FROM the_loai";
                $res = mysqli_query($conn, $ds_tl);
                
                while($tl = mysqli_fetch_assoc($res)){
                    $tl_id = $tl['id'];
                    $sql_phim = "SELECT p.id, p.ten_phim, p.quoc_gia, p.nam, p.do_tuoi, p.mo_ta, p.trailer, p.poster, p.banner, dd.ho_ten, tl.ten_the_loai 
                                FROM phim p 
                                JOIN dao_dien dd ON p.dao_dien_id = dd.id 
                                JOIN phim_the_loai ptl ON p.id = ptl.phim_id 
                                JOIN the_loai tl ON ptl.the_loai_id = tl.id 
                                WHERE tl.id = $tl_id";                
                    $res_phim = mysqli_query($conn, $sql_phim);
                ?>
                    <div class="phim">
                        <p><?php echo $tl['ten_the_loai']; ?></p>
                        <ul class="list-phim">
                            <?php while($phim = mysqli_fetch_assoc($res_phim)) { ?>
                                <li class="anh-phim">
                                    <img src="<?php echo $phim['banner']; ?>" alt=""> 
                                    <p><a href="index.php?page_layout=chitiet&id=<?php echo $phim['id']; ?>"><?php echo $phim['ten_phim']; ?></a></p> 
                                </li> 
                            <?php } ?>
                        </ul>
                    </div>
                <?php    
                }
                break; 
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
                    <li><a href="#">Quan hẹ với nhà đầu tư</a></li>
                    <li>Thông báo pháp lý</li>
                    
                </ul>
            </div>
        </div>
   </footer>
    
</body>
</html>