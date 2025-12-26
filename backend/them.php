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
        <img src="../img/panner6.webp" alt="">
    </div>
    <div class="content">


    <?php
    require 'connect.php';
        $sql_loai="SELECT * FROM loaisp";
        $result_loai=mysqli_query($conn,$sql_loai);

        $sql_hang="SELECT * FROM hang";
        $result_hang=mysqli_query($conn,$sql_hang);

        if(isset($_POST['add'])){
            $ten_sp=$_POST['ten_sp'];
            $loai=$_POST['loai'];
            $hang=$_POST['hang'];
            $dia_chi=$_POST['dia_chi'];
            $gia=$_POST['gia'];
            $nam_sx=$_POST['nam_sx'];

           
            $sql_sp="INSERT INTO sanpham(ten_sp,id_loai,id_hang,dia_chi,gia,nam_sx)
            VALUES('$ten_sp','$loai','$hang','$dia_chi','$gia','$nam_sx')
            ";
          mysqli_query($conn, $sql_sp);
           
           $conn->close();
            
        }

?>

        <form action="" method='post' class='form'>
            <p>Tên sản phẩm:</p> 
            <input type="text" name="ten_sp" id=""><br>

            <p>Tên loại:</p> 
            <select name="loai" id="">
            <?php while($row=mysqli_fetch_assoc($result_loai)){
                ?>
                <option value="<?php echo $row['id_loai'] ?>"><?php echo $row['ten_loai'] ?></option>
          <?php  } ?>
        
        </select>

            <p>Tên hãng:</p> 
            <select name="hang" id="">
            <?php while($row=mysqli_fetch_assoc($result_hang)){
                ?>
            
            <option value="<?php echo $row['id_hang'] ?>"><?php echo $row['ten_hang'] ?></option>
        <?php } ?>
        
            </select>

            <p>Địa chỉ:</p> 
            <input type="text" name="dia_chi" id=""><br>

            <p>Giá:</p> 
            <input type="number" name="gia" id=""><br>

            <p>Năm sản xuất:</p> 
            <input type="number" name="nam_sx" id=""><br>

            <input type="submit" value="Thêm sản phẩm" name='add' class='them'>
        </form>



<table border="1" width="100%">
    <tr style="text-align:center">
        <th>Mã sản phẩm</th>
        <th>Tên sản phẩm</th>
        <th>Tên loại</th>
        <th>Hãng</th>
        <th>Địa chỉ</th>
        <th>Giá cả</th>
        <th>Năm sản xuất</th>
        <th>Xóa</th>
        <th>Sửa</th>



    </tr>

<?php
    require 'connect.php';
    $sql="SELECT sanpham.id_sp ,sanpham.ten_sp,sanpham.id_loai,sanpham.id_hang,sanpham.dia_chi,sanpham.gia,sanpham.nam_sx,loaisp.id_loai,loaisp.ten_loai,hang.id_hang,hang.ten_hang 
    FROM sanpham
    INNER JOIN loaisp ON sanpham.id_loai=loaisp.id_loai
    INNER JOIN hang ON sanpham.id_hang=hang.id_hang
    ";
    $result=mysqli_query($conn,$sql);
    while(  $row=mysqli_fetch_assoc($result)){
?>
    <tr >
        <td><?php echo $row['id_sp']; ?></td>
        <td><?php echo $row['ten_sp']; ?></td>
        <td><?php echo $row['ten_loai']; ?></td>
        <td><?php echo $row['ten_hang']; ?></td>
        <td><?php echo $row['dia_chi']; ?></td>
        <td><?php echo $row['gia']; ?></td>
        <td><?php echo $row['nam_sx']; ?></td>
        <td><a class="xoa" href="xoa.php?this_id=<?php echo $row['id_sp'] ?>">Xóa</a></td>
        <td><a class="sua" href="sua.php?this_id=<?php echo $row['id_sp'] ?>">Sửa</a></td>

    </tr>
<?php
    }

    ?>

</table>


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