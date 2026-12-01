<?php
    session_start();
    unset($_SESSION['dangnhap']);
    header("Location: index.php");
exit;
?>