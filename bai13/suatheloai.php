<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SuaTheLoai</title>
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
$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tentheloai = $_POST['tentheloai'];
    if (!empty($tentheloai)) {
        mysqli_query($conn, "UPDATE the_loai SET ten_the_loai = '$tentheloai' WHERE id = '$id'");
        header("Location: index.php?page_layout=danhmuc");
    }
}
$res = mysqli_query($conn, "SELECT * FROM the_loai WHERE id = '$id'");
$tl = mysqli_fetch_assoc($res);
?>
<body>
    <div class="khoi">
        <div>
        <h1>Sửa thể loại</h1>
        <form action="index.php?page_layout=suatheloai&id=<?php echo $id; ?>" method="POST">
            <div>
                <input type="text" name="tentheloai" value="<?php echo $tl['ten_the_loai']; ?>" placeholder="Tên thể loại">
            </div>
            <button type="submit">Sửa</button>
        </form>
        </div>
    </div>
</body>
</html>