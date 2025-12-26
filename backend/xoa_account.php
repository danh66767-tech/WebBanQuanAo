<?php
    require 'connect.php';
    $this_id=$_GET['this_id'];
    $sql="DELETE FROM users WHERE id_users='$this_id'";
    mysqli_query($conn,$sql);
    header('location:account.php');

?>