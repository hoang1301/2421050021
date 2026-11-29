    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>ThemTaiKhoan</title>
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

            margin:10px 0;
            border-radius: 5px;
        }
        form{
            padding: 10px;
        }
        h1{
            text-align: center;
            margin: 5px 2px;
        }
        .gt{
            display: flex;
        }
        </style>
    </head>
   <?php
    $id = $_GET['id'];

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $tenphim = $_POST['tenphim'];
        $quocgia = $_POST['quocgia'];
        $nam = $_POST['nam'];
        $dotuoi = $_POST['dotuoi'];
        $mota = $_POST['mota'];
        $iddaodien = $_POST['iddaodien'];
        $idtheloai = $_POST['idtheloai'];

        if (!empty($tenphim) && !empty($quocgia) && !empty($nam) && !empty($dotuoi) && !empty($mota) && !empty($iddaodien) && !empty($idtheloai)) {
            $sql_update = "UPDATE phim 
                           SET ten_phim = '$tenphim', 
                               quoc_gia = '$quocgia', 
                               nam = '$nam', 
                               do_tuoi = '$dotuoi', 
                               mo_ta = '$mota', 
                               dao_dien_id = '$iddaodien' 
                           WHERE id = '$id'";
            mysqli_query($conn, $sql_update);

            mysqli_query($conn, "DELETE FROM phim_the_loai WHERE phim_id = '$id'");
            mysqli_query($conn, "INSERT INTO phim_the_loai (phim_id, the_loai_id) VALUES ('$id', '$idtheloai')");

            header("Location: index.php?page_layout=phim");
        }
    }

            $res_phim = mysqli_query($conn, "SELECT * FROM phim WHERE id = '$id'");
            $phim = mysqli_fetch_assoc($res_phim);

            $res_ptl = mysqli_query($conn, "SELECT the_loai_id FROM phim_the_loai WHERE phim_id = '$id'");
            $ptl = mysqli_fetch_assoc($res_ptl);
            $the_loai_cu = $ptl['the_loai_id'] ?? '';

            $sql = "select * from dao_dien";
            $res = mysqli_query($conn, $sql);
            $sql_tl = "select * from the_loai";
            $res_tl = mysqli_query($conn, $sql_tl);
    ?>

    <body>
        <div class=khoi>
            <div>
            <h1>Sửa thông tin</h1>
            <form action="index.php?page_layout=suaphim&id=<?php echo $id; ?>" method="POST">
                <div class="">
                    
                </div>
                <div class="">
                    <input type="text" name="tenphim" id="" placeholder="tên phim">
                </div>
                <div class="">
                    <input type="text" name="quocgia" id="" placeholder="Quốc Gia">
                </div>
                <div class="">
                    <input type="text" name="nam" id="" placeholder="Năm sản xuất">
                </div>
                <div class="">
                    <input type="text" name="dotuoi" id="" placeholder="Đô tuổi">
                </div>
                <div class="">
                    <input type="text" name="mota" id="" placeholder="mô tả">
                </div>
              <div>
                    <select name="iddaodien">
                        <option value="">Pick đạo diễn</option>
                        <?php while($dd = mysqli_fetch_assoc($res)){ ?>
                            <option value="<?php echo $dd['id']; ?>" <?php if($dd['id'] == $phim['dao_dien_id']) echo 'selected'; ?>>
                                <?php echo $dd['ho_ten']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div>
                    <select name="idtheloai">
                        <option value="">Pick thể loại</option>
                        <?php while($tl = mysqli_fetch_assoc($res_tl)){ ?>
                            <option value="<?php echo $tl['id']; ?>" <?php if($tl['id'] == $the_loai_cu) echo 'selected'; ?>>
                                <?php echo $tl['ten_the_loai']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            
                <button type="submit">Sửa</button>
            </form>
            </div>
        </div>
        
    </body>
    </html>

