    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Phim</title>
            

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
            img{
                width: 100px;
            }

            
        </style>
    </head>

    <body>
        <?php
            $sql="Select p.id, p.ten_phim, p.quoc_gia, p.nam, p.do_tuoi, p.mo_ta,
                dd.ho_ten, tl.ten_the_loai,p.trailer,p.poster From phim  p join dao_dien dd ON p.dao_dien_id=dd.id
            join phim_the_loai ptl ON p.id=ptl.phim_id join the_loai tl on ptl.the_loai_id=tl.id
            ";
            $res=mysqli_query($conn,$sql);
        ?>
        <h1>PHIM</h1>
        <br>
        <table>
            <tr>
                <th>Tên Phim</th>
                <th>Quốc Gia</th>
                <th>Năm sản xuất</th>
                <th>Độ Tuổi</th>
                <th>Mô Tả</th>
                <th>Đạo Diễn</th>
                <th>Thể Loại</th>
                <th>Trailer</th>
                <th>poster</th>
                <th>Chức Năng</th>
            </tr>
                <?php

                    while($row=mysqli_fetch_assoc($res)){?>
                
                            <tr>
                                <td><?php echo $row['ten_phim']?></td>
                                <td><?php echo $row['quoc_gia']?>
                                <td><?php echo $row['nam']?></td>
                                <td><?php echo $row['do_tuoi']?>
                                <td><?php echo $row['mo_ta']?>
                                <td><?php echo $row['ho_ten']?>
                                <td><?php echo $row['ten_the_loai']?>
                                <td><iframe width="100" height="69" src="<?php echo $row['trailer']?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></td>
                                <td><img src="<?php echo $row['poster']?>" alt="">
                                <td>
                                    <form action="">
                                        <a class="xoa" href="index.php?page_layout=xoaphim&id=<?php echo $row['id']?>">xóa</a>
                                        <a class="capnhat" href="index.php?page_layout=suaphim&id=<?php echo $row['id']?>">Sửa Phim</a>
                                    </form>
                                </td>


                                
                            </tr>
                    
                        
                        
                    
                        
                <?php
                    }
                ?>
            
        </table>
        <a class="btn-add" href="index.php?page_layout=themphim">Thêm Phim</a>
        <a class="btn-add" href="index.php?page_layout=themdaodien">Thêm Đạo Diễn</a>
        <a class="btn-add" href="index.php?page_layout=themtheloai">Thêm Thể Loại</a>



    </body>
    </html>