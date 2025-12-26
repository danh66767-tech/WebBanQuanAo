<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="../themify-icons/themify-icons.css">
    <title>Coolmate - Thương hiệu thời trang nổi tiếng</title>
</head>
<body>
    <div class="header">
        <div class="header-list">
            <a href=""><img width="80px" src="../img/logo2.png" alt=""></a>
            <a href=""><img width="80px" src="../img/logo-84rising-own.svg" alt=""></a>
            <a href="">COOLXPRINT</a>
        </div>

        <div class="header-list">
            <a href="">Tham gia COOLCLUB</a>
            <a href="">BLOG</a>
            <a href="">Về Coolmate</a>
            <a href="">Trung tâm CSKH</a>
            <?php  
            session_start();

            if(isset($_SESSION['userId'])){
            echo '<a href="logout.php">Đăng xuất</a>';
        }elseif(isset($_SESSION['userId'])==False){
             echo '<a href="login.php">Đăng nhập</a>';
            }
            ?>
           
        </div>
    </div>
    <div class="nav">
        <div class="nav-list">
            <img src="../img/logo.svg" alt="">
        </div>
        
        <div class="nav-list">
        <ul>
            <li><a href="trangchu.php">Trang chủ</a></li>
            <li><a href="sanpham.php">Sản phẩm</a></li>
            <li><a href="giohang.php">Giỏ hàng</a></li>
            <?php   
if (isset($_SESSION['userId']) && isset($_SESSION['level'])) {
    if ($_SESSION['level'] == 2) {
        echo '<li><a href="themloai.php">Quản lý loại</a></li>';
        echo '<li><a href="them.php">Quản lý sản phẩm</a></li>';
        echo '<li><a href="account.php">Quản lý tài khoản</a></li>';

    }
}

?>
 <li><a href="https://vnexpress.net/tag/quan-ao-32920">Tin tức mua sắm</a></li>
           </ul>
        </div>

        <div class="nav-list">
            <img src="../img/logo2.png" alt="">
        </div>
    </div>
    <div class="panner">
        <img src="../img/panner4.webp" alt="">
    </div>
    <div class="content">

        <form action="" method='post' class='form'>
            <p>Tên loại sản phẩm:</p> 
            <input type="text" name="ten_loai" id=""><br>

            <input type="submit" value="Thêm loại hàng" name='add' class='them'>
        </form>

        <form action="" method="post" class="form">

        <p>Tên hãng:</p> 
        <input type="text" name="ten_hang" id=""><br>
        <input type="submit" value="Thêm loại hàng" name='add1' class='them'>
        </form>

        <?php
        require 'connect.php';
        if(isset($_POST['add'])){

        $ten_loai=$_POST['ten_loai'];
        $sql="INSERT INTO loaisp(ten_loai)
        VALUES('$ten_loai')";
        mysqli_query($conn,$sql);

  
    }

    if(isset($_POST['add1'])){

        $ten_hang=$_POST['ten_hang'];
        $sql_hang="INSERT INTO hang(ten_hang)
        VALUES('$ten_hang')";
        mysqli_query($conn,$sql_hang);
    }

    
?>
 </div>
<div class="table">
    <div class="table-list">
<table border="1" width="98%" >
    <tr>
        <th>id_loai</th>
        <th>Tên loại</th>
        <th>Xóa</th>
        <th>Sửa</th>


    </tr>

<?php
    require 'connect.php';
    $sql="SELECT * FROM loaisp
    ";
    $result=mysqli_query($conn,$sql);
    while(  $row=mysqli_fetch_assoc($result)){
?>
    <tr>
        <td><?php echo $row['id_loai']; ?></td>
        <td><?php echo $row['ten_loai']; ?></td>
        <td ><a class="xoa" href="xoa_type.php?id=<?php echo $row['id_loai'] ?>">Xóa</a></td>
        <td ><a class="sua" href="sua_type.php?id=<?php echo $row['id_loai'] ?>">Sửa</a></td>
    </tr>
<?php
    }

    ?>

</table>
</div>

<div class="table-list">
<table border="1" width="100%"  >
    <tr>
        <th>id_hang</th>
        <th>Tên hãng</th>
        <th>Xóa</th>
        <th>Sửa</th>


    </tr>

<?php
    require 'connect.php';
    $sql="SELECT * FROM hang
    ";
    $result_hang=mysqli_query($conn,$sql);
    while(  $row_hang=mysqli_fetch_assoc($result_hang)){
?>
    <tr>
        <td><?php echo $row_hang['id_hang']; ?></td>
        <td><?php echo $row_hang['ten_hang']; ?></td>
        <td ><a class="xoa" href="xoa_hang.php?this_id=<?php echo $row_hang['id_hang'] ?>">Xóa</a></td>
        <td ><a class="sua" href="sua_hang.php?this_id=<?php echo $row_hang['id_hang'] ?>">Sửa</a></td>
    </tr>
<?php
    }

    ?>

</table>
</div>
</div>
   
    <div class="footer">
        <div class="footer-list">
            <p><h3>COOLMATE lắng nghe bạn!</h3></p>
            <p>Chúng tôi luôn trân trọng và mong đợi nhận được mọi ý kiến đóng góp từ khách hàng để có thể nâng cấp trải nghiệm dịch vụ và sản phẩm tốt hơn nữa.</p>
        </div>

        <div class="footer-list">
            
            <p style="text-align: center">
                <img src="../img/phone.svg" alt="">
                Hotline
                1900.272737 - 028.7777.2737
                (8:30 - 22:00)</p>

                <p style="padding-left:16px">
                    <img src="../img/email.svg" alt="">
                    Email
                Cool@coolmate.me</p>
        </div>

        <div class="footer-list">
           <ul>
            <li><a href=""><img width="35px" src="../img/fb.png" alt=""></a></li>
            <li><a href=""><img width="50px" src="../img/zalo.png" alt=""></a></li>
            <li><a href=""><img width="50px" src="../img/ig.svg" alt=""></a></li>
            <li><a href=""><img width="50px" src="../img/tiktok.png" alt=""></a></li>
            <li><a href=""><img width="55px" src="../img/youtube.svg" alt=""></a></li>
           </ul>
        </div>
    </div>
</body>
</html>