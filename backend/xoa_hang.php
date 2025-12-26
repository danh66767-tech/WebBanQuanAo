<?php
require 'connect.php';
$this_id=$_GET['this_id'];
$sql="DELETE FROM giohang 
WHERE id_sp IN (
SELECT id_sp 
FROM sanpham 
WHERE id_hang ='$this_id')";
mysqli_query($conn,$sql);

$sql_sp="DELETE FROM sanpham WHERE id_hang ='$this_id'";
mysqli_query($conn,$sql_sp);

$sql_hang="DELETE FROM hang WHERE id_hang ='$this_id' ";
mysqli_query($conn,$sql_hang);
header('location:themloai.php');
$conn->close();

?>