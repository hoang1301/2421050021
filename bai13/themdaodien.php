<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThemDaoDien</title>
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
    $hoten = $_POST['hoten'];

    if (!empty($hoten)) {
        $sql_insert = "INSERT INTO dao_dien (ho_ten) VALUES ('$hoten')";
        mysqli_query($conn, $sql_insert);

        header("Location: index.php?page_layout=phim");
    }
}
?>
<body>
    <div class="khoi">
        <div>
        <h1>Thêm đạo diễn</h1>
        <form action="index.php?page_layout=themdaodien" method="POST">
            <div>
                <input type="text" name="hoten" placeholder="Họ tên đạo diễn">
            </div>
            <button type="submit">Thêm</button>
        </form>
        </div>
    </div>
</body>
</html>