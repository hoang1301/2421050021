<?php
    session_start();
    include "connect.php";
    $sql = "SELECT 
            bh.id,
            bh.ten_bai_hat,
            bh.link_nhac,
            bh.link_anh,
            bh.thoi_luong,
            bh.loai,
            GROUP_CONCAT(DISTINCT tg.ten_tac_gia SEPARATOR ', ') AS ten_tac_gia,
            GROUP_CONCAT(DISTINCT ab.ten_album SEPARATOR ', ') AS ten_album
        FROM bai_hat bh
        LEFT JOIN nhac_tac_gia ntg ON bh.id = ntg.id_nhac
        LEFT JOIN tac_gia tg ON ntg.id_tac_gia = tg.id
        LEFT JOIN nhac_album na ON bh.id = na.id_nhac
        LEFT JOIN album ab ON na.id_album = ab.id
        GROUP BY bh.id
        ORDER BY bh.id ASC";
    $res_nhac = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        * {
            margin: 0px;
            padding: 0px;
            text-decoration: none;
            list-style: none;
            box-sizing: border-box;
        }

        body {
            background-color: black;
            color: white;
            padding-bottom: 90px;  
        }

        header {
            background-color: black;
            width: 100%;
            height: 72px;
            display: grid;
            grid-template-columns: 1fr auto 1fr; 
            align-items: center;
            padding: 0 24px;
        }

        .dn-dk {
            display: flex;
            align-items: center;
            gap: 24px;
            justify-self: end;   
        }
        .logo {
            height: 72px;
        }

        .search-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-box i {
            position: absolute;
            left: 16px;
            color: #b3b3b3;
            font-size: 16px;
        }

        .search {
            border-radius: 9999px;
            border: none;
            background-color: #242424;
            height: 48px;
            width: 340px;
            padding-left: 44px;
            color: white;
            font-size: 15px;
        }

        .dn-dk {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .dk {
            height: 48px;
            line-height: 48px;
            color: white;
            font-size: 16px;
            white-space: nowrap;
        }

        .dn {
            color: black;
            background-color: white;
            height: 48px;
            width: 144.53px;
            text-align: center;
            line-height: 48px;
            border-radius: 9999px;
        }

        main {
            display: flex;
            width: 100%;
            min-height: calc(100vh - 150px);
        }

        .chuc-nang {
            width: 13%;
            min-width: 180px;
            background-color: black;
            display: flex;
            flex-direction: column;
            gap: 50px;
        }

        .cn-tren {
            display: flex;
            flex-direction: column;
            gap: 30px;
            margin-top: 30px;
        }

        .c1 {
            margin-left: 20px;
        }

        .c1 ul {
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .c1 ul li > div {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .c1 ul li a {
            color: white;
            font-size: 16px;
        }

        .ym {
            color: #555555;
        }

        i {
            color: white;
        }

        .bai-hat {
            flex: 1;
            min-width: 0;
            background-color: black;
            display: flex;
            flex-direction: column;
        }

        footer {
            background-color: black;
            display: flex;
            flex-direction: column;
            gap: 50px;
            min-height: 420px;
            justify-content: center;
            padding: 32px 0;
        }

        .line {
            width: 90%;
            height: 1px;
            flex-shrink: 0;
            background-color: #242424;
            margin: 0 auto;
        }

        .ft {
            display: flex;
            color: white;
            gap: 30px;
            font-size: 16px;
            justify-content: center;
        }

        .ft ul li a {
            color: white;
        }

        .sp-player{
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 80px;
            z-index: 1000;
            border: 0;
            border-radius: 12px 12px 0 0;
            display: block;
        }

        .khung_admin{
            width: 400px;
            margin: 30px auto;
        }
        .khung_admin h2{
            text-align: center;
            margin-bottom: 10px;
        }
        .khung_admin p{
            margin: 16px 0 8px;
        }
        .khung_admin input[type="text"],
        .khung_admin input[type="password"],
        .khung_admin select{
            width: 100%;
            height: 48px;
            padding: 0 14px;
            border: 1px solid #727272;
            border-radius: 6px;
            background-color: #242424;
            color: white;
            font-size: 15px;
        }
        .khung_admin .chon_tac_gia label{
            display: block;
            margin: 6px 0;
        }
        .khung_admin .nut{
            display: block;
            margin: 30px auto 0;
            width: 300px;
            height: 48px;
            border: none;
            border-radius: 9999px;
            background-color: yellow;
            cursor: pointer;
        }
        .khung_admin .loi{ color: #ff6b6b; text-align: center; }
        .khung_admin .thanh_cong{ color: #1ed760; text-align: center; }
    </style>
</head>
<body>
    <header>
        <div>
            <img class="logo" src="img/logo.png" alt="">
        </div>
        <div>
            <form action="" class="search-box">
                <i style="color: white; font-size: 15px;" class="fa fa-search" aria-hidden="true"></i>
                <input class="search" type="text" name="" id="">
            </form>
        </div>

        <div class="dn-dk">
        <?php if (isset($_SESSION['ten_dang_nhap'])) { ?>
            <?php if (($_SESSION['vai_tro'] ?? '') === 'admin') { ?>
                <a class="dk" href="index.php?page_layout=them_bai_hat">Thêm nhạc</a>
                <a class="dk" href="index.php?page_layout=them_nguoi_dung">Thêm người dùng</a>
            <?php } ?>
            <span class="dk">Xin chào, <b><?php echo htmlspecialchars($_SESSION['ten_dang_nhap']); ?></b></span>
            <a class="dn" href="dangxuat.php">Đăng xuất</a>
        <?php } else { ?>
            <a class="dk" href="dangky.php">Đăng ký</a>
            <a class="dn" href="dangnhap.php">Đăng nhập</a>
        <?php } ?>
        </div>
    </header>

    <main>
        <div class="chuc-nang">
            <div class="cn-tren">
                <div class="c1">
                    <ul>
                        <li>
                            <div>
                                <i class="fa fa-headphones" aria-hidden="true"></i>
                                <a href="">Feed</a>
                            </div>
                        </li>
                        <li>
                            <div>
                                <i class="fa fa-list" aria-hidden="true"></i>
                                <a href="">Playlists</a>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="c1">
                    <ul>
                        <li class="ym">YOUR MUSIC</li>
                        <li>
                            <div>
                                <i class="fa fa-heart" aria-hidden="true"></i>
                                <a href="">Favourites</a>
                            </div>
                        </li>
                        <li>
                            <div>
                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                <a href="">Listen Later</a>
                            </div>
                        </li>
                        <li>
                            <div>
                                <i class="fa fa-podcast" aria-hidden="true"></i>
                                <a href="">Podcast</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="bai-hat">
            <div class="ds-bai-hat">
                <?php
                $page = $_GET['page_layout'] ?? 'trangchu';

                switch($page)
                {
                    case 'them_bai_hat':
                        include 'them_bai_hat.php';
                        break;
                    case 'them_nguoi_dung':
                        include 'them_nguoi_dung.php';
                        break;
                    case 'trangchu':
                    default:
                        include 'trangchu.php';
                        break;
                }
                ?>
            </div>
            <footer>
                <div class="line"></div>
                <div class="ft">
                    <ul>
                        <li class="tieu_de"><b>Công ty</b></li>
                        <li><a href="#">Giới thiệu</a></li>
                        <li><a href="#">Việc làm</a></li>
                        <li><a href="#">For the Record</a></li>
                    </ul>

                    <ul>
                        <li class="tieu_de"><b>Cộng đồng</b></li>
                        <li><a href="#">Dành cho các Nghệ sĩ</a></li>
                        <li><a href="#">Dành cho Nhà sáng tạo</a></li>
                        <li><a href="#">Dành cho Tác giả</a></li>
                        <li><a href="#">Nhà phát triển</a></li>
                        <li><a href="#">Quảng cáo</a></li>
                        <li><a href="#">Nhà đầu tư</a></li>
                        <li><a href="#">Nhà cung cấp</a></li>
                    </ul>

                    <ul>
                        <li class="tieu_de"><b>Đường liên kết hữu ích</b></li>
                        <li><a href="#">Hỗ trợ</a></li>
                        <li><a href="#">Ứng dụng Di động Miễn phí</a></li>
                        <li><a href="#">Phổ biến theo quốc gia</a></li>
                        <li><a href="#">Top lời bài hát</a></li>
                        <li><a href="#">Thêm nhạc</a></li>
                    </ul>

                    <ul>
                        <li class="tieu_de"><b>Các gói của Spotify</b></li>
                        <li><a href="#">Premium Individual</a></li>
                        <li><a href="#">Premium Student</a></li>
                        <li><a href="#">Spotify Free</a></li>
                    </ul>
                </div>
            </footer>
        </div>
    </main>

    <iframe class="sp-player" data-testid="embed-iframe" src="https://open.spotify.com/embed/track/16LxkZoBIPTdI1sbQTzlg4?utm_source=generator&si=b7067cd957cf4f3c&theme=0" width="100%" height="80" frameBorder="0" allowfullscreen="" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"></iframe>
</body>
</html>