<?php
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM đao_dien where id = '$id'");
header("Location: index.php?page_layout=daodien");
?>