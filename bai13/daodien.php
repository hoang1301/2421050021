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
       
        tr ,th ,td{
            color:#1f3a3d;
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
    <h1>Đạo Diễn</h1>
    <?php
        $sql = "SELECT * from dao_dien";
        $result = mysqli_query($conn,$sql);
    ?>
    
    <table>
        <tr>
            <th>ID</th>
            <th class="tentl">Tên đạo diễn</th>
            <th>Hành động</th>
        </tr>
        <?php 
            while($row = mysqli_fetch_assoc($result))
            {
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ho_ten'] ?></td>
            <td>
                <a class="xoa" href="index.php?page_layout=xoadaodien&id=<?php echo $row['id'] ?>">Xóa</a>
            </td>
        </tr>
        <?php
            }
        ?>
    </table>
    <a class="btn-add" href="index.php?page_layout=themdaodien">Thêm đạo diễn</a>
    <script src="script.js"></script>
</body>
</html>