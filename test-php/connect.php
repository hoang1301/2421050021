<?php
$conn = mysqli_connect('localhost', 'root', '', 'user');
if (!$conn) {
    die('Loi ket noi: ' . mysqli_connect_error());
}