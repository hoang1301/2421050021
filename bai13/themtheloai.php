<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThemTheLoai</title>
    <style>
    .khoi{
        border: 1px solid black;
        border-radius: 2px;
        width: 250px;
        margin: 20vh auto;
        background-color: antiquewhite;
        display: flex;
        text-align: center;
    }
    input{
        width: 100%;
        height: 30px;
        margin: 10px 0;
        border-radius: 5px;
    }
    form{
        padding: 10px;
    }
    h1{
        text-align: center;
        margin: 5px 2px;
    }
    </style>
</head>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tentheloai = $_POST['tentheloai'];

    if (!empty($tentheloai)) {
        $sql_insert = "INSERT INTO the_loai (ten_the_loai) VALUES ('$tentheloai')";
        mysqli_query($conn, $sql_insert);

        header("Location: index.php?page_layout=danhmuc");
    }
}
?>
<body>
    <div class="khoi">
        <div>
        <h1>Thêm thể loại</h1>
        <form action="index.php?page_layout=themtheloai" method="POST">
            <div>
                <input type="text" name="tentheloai" placeholder="Tên thể loại">
            </div>
            <button type="submit">Thêm</button>
        </form>
        </div>
    </div>
</body>
</html>