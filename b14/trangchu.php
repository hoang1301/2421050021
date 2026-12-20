<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>
        
        <nav>
            <ul>
                <li><a href="index.php?page_layout=trangchu">Trang chu</a></li>
                <li><a href="index.php?page_layout=taikhoan">>Tai khoan</a></li>
                <li><a href="index.php?page_layout=phim">>Phim</a></li>
                <li><a href="index.php?page_layout=danhmuc">>danh muc</a></li>
            </ul>
        </nav>
        <table>
            <tr>
                <td><?php echo></td>
            </tr>
        </table>
    
</body>
</html>
<?php
    if(isset($_GET['page_layout'])){
        $page=$_GET['page_layout'];
        switch($page){
            case 'trangchu':
                include 'trangchu.php';
                break;
            case 'taikhoan.php':
                include 'taikhoan.php';
                break;
            case 'phim.php':
                include 'phim.php';
                break;
            case 'danhmuc.php':
                include 'danhmuc.php';
                break;
        }

    }

?>