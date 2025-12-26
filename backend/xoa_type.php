<?php
require 'connect.php';
$id=$_GET['id'];
$sql="DELETE FROM giohang 
WHERE id_sp IN (
SELECT id_sp 
FROM sanpham 
WHERE id_loai ='$id')";
mysqli_query($conn,$sql);

$sql_sp="DELETE FROM sanpham WHERE id_loai ='$id'";
mysqli_query($conn,$sql_sp);

$sql_loai="DELETE FROM loaisp WHERE id_loai ='$id' ";
mysqli_query($conn,$sql_loai);
header('location:themloai.php');
$conn->close();


?>