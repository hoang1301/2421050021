<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DanhMuc</title>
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
        .tentl{
            width: 1500px;
        }
    </style>
</head>
<body>
    <h1>Danh mục</h1>
    <?php
        $sql = "SELECT * from the_loai";
        $result = mysqli_query($conn,$sql);
    ?>
    
    <table>
        <tr>
            <th>ID</th>
            <th class="tentl">Tên thể loại</th>
            <th>Hành động</th>
        </tr>
        <?php 
            while($row = mysqli_fetch_assoc($result))
            {
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten_the_loai'] ?></td>
            <td>
                <a class="xoa" href="index.php?page_layout=xoatheloai&id=<?php echo $row['id'] ?>">Xóa</a>
                <a class="capnhat" href="index.php?page_layout=suatheloai&id=<?php echo $row['id'] ?>">Cập nhật</a>
            </td>
        </tr>
        <?php
            }
        ?>
    </table>
    <a class="btn-add" href="index.php?page_layout=themtheloai">Thêm thể loại</a>
</body>
</html>