
<?php
require 'connect.php';

if (isset($_POST['btn2'])) {
    $id_sp = $_POST['id_sp'];
    $sql = "DELETE FROM giohang WHERE id_sp='$id_sp'";
    mysqli_query($conn, $sql);
    header('location: giohang.php');
   $conn->close();
}



    $this_id=$_GET['this_id'];
    $sql_xoa="DELETE FROM giohang WHERE id_sp='$this_id'";
    mysqli_query($conn,$sql_xoa);
    $sql_delete="DELETE  FROM sanpham WHERE id_sp='$this_id'";
    mysqli_query($conn,$sql_delete);
    header('location:them.php');

?>

        