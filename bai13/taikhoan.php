<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaiKhoan</title>
    <style>
        table{
            width: 100%;
            margin-bottom: 30px;
        }
        *{
            color:#1f3a3d;
        }
        tr ,th ,td{
            border: none;
            background-color: #A6E3E9;
        }
        .btn-add {
            background-color: #71C9CE;
            color: white; 
            text-decoration: none; 
            padding: 10px;
            margin-bottom: 20px;
        }
        .tk{
            margin-bottom: 30px;
        }
        .capnhat,.xoa{
            display: inline-block;
            background-color: #71C9CE;
            padding: 4px 12px;
            border: 1px solid #1f3a3d;
            margin-left: 10px;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <h1 class="tk">Tài Khoản</h1>
   
    <?php
        $sql = "SELECT * from nguoi_dung";
        $result = mysqli_query($conn,$sql);
    ?>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Tên đăng nhập</th>
            <th>Email</th>
            <th>Họ tên</th>
            <th>Ngày sinh</th>
            <th>Số điện thoại</th>
            <th>Giới tính</th>
            <th>Chức năng</th>
        </tr>
        <?php 
            while($row = mysqli_fetch_assoc($result))
            {
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten_dang_nhap'] ?></td>
            <td><?php echo $row['email'] ?></td>
            <td><?php echo $row['ho_ten'] ?></td>
            <td><?php echo $row['ngay_sinh'] ?></td>
            <td><?php echo $row['sdt'] ?></td>
            <td><?php echo $row['gioi_tinh'] ? 'Nam' : 'Nữ' ?></td>
            <td>
                <a class="xoa" href="index.php?page_layout=xoataikhoan&id=<?php echo $row['id'] ?>">Xóa</a>
                <a class="capnhat" href="index.php?page_layout=capnhatk&id=<?php echo $row['id'] ?>">Cập nhật</a>
            </td>
        </tr>
        <?php
            }
        ?>
    </table>
    <a class="btn-add" href="index.php?page_layout=themtaikhoan">Thêm tài khoản</a>
</body>
</html>