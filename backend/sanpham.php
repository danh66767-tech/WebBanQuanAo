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

        <?php
        require 'connect.php';
        $sql_search="SELECT * FROM loaisp";
        $result=mysqli_query($conn,$sql_search);
        ?>
        <form action="search_sp.php" class="search" method="post">
            
        <label class="name" for="">Loại sản phẩm</label>
            <select name="type" id="">
                <?php while($row=mysqli_fetch_assoc($result)){

                  ?>
                <option value="<?php echo $row['id_loai'] ?>"><?php echo $row['ten_loai'] ?></option>
                <?php  } ?>
            </select>
             
            <label class="name" for="">Địa chỉ</label>
            <input type="text" name="address" id="">
            <input  type="submit" value="Tìm kiếm">
             
         </form>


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
        <img src="../img/panner.webp" alt="">
    </div>
    <div class="content">
        <?php
        require 'connect.php';
        $sql="SELECT sanpham.id_sp ,sanpham.ten_sp,sanpham.id_loai,sanpham.id_hang,sanpham.dia_chi,sanpham.gia,sanpham.nam_sx,loaisp.id_loai,loaisp.ten_loai,hang.id_hang,hang.ten_hang 
        FROM sanpham
        INNER JOIN loaisp ON sanpham.id_loai=loaisp.id_loai
        INNER JOIN hang ON sanpham.id_hang=hang.id_hang
        ";
        $result=mysqli_query($conn,$sql);
            while ($row = mysqli_fetch_assoc($result)) {
                echo "
                <div class='product'>
                    <form action='' method='post'>
                    <img width='250px' style='border-radius:8px; box-shadow:0 2px 4px rgba(0, 0, 0, 0.1);' src='../img/aosomi.webp' alt=''>
                    <p>Mã sản phẩm: ".$row['id_sp']."</p>
                    <p>Tên sản phẩm: ".$row['ten_sp']."</p>
                    <p>Hãng: ".$row['ten_hang']."</p>
                    <p>Giá: ".$row['gia']."</p>
                    <p>Địa chỉ: ".$row['dia_chi']."</p>


                    <input type='hidden' name='id_sp' value=' ".  $row['id_sp'] ."'>
                    <input type='hidden' name='ten_sp' value=' ".  $row['ten_sp'] ."'>
                    <input type='hidden' name='ten_hang' value=' ".  $row['ten_hang'] ."'>
                    <input type='hidden' name='gia' value=' ".  $row['gia'] ."'>
                    <input type='hidden' name='dia_chi' value=' ".  $row['dia_chi'] ." '>
                
                    <input type='submit' value='Chọn sản phẩm' class='submit' name='btn'>
                    </form>
                </div>";
            }
            if(isset($_POST['btn'])){
                if(isset($_SESSION['userId'])){
            $id_sp=$_POST['id_sp'];
            $ten_sp=$_POST['ten_sp'];
            $gia=$_POST['gia'];
            $dia_chi=$_POST['dia_chi'];

            $check="SELECT * FROM giohang WHERE id_sp='$id_sp'";
            $result=mysqli_query($conn,$check);
            if(mysqli_num_rows($result) > 0){
                echo "Sản phẩm đã có trong giỏ hàng , xin vui lòng chọn sản phẩm khác";
            }else{
            $sql_sp="INSERT INTO giohang(id_sp,ten_sp,gia,dia_chi)
            VALUES('$id_sp','$ten_sp','$gia','$dia_chi')
            ";
          mysqli_query($conn, $sql_sp);
           
           $conn->close();
            }
        }else{
            echo "Bạn cần đăng nhập tài khoản để có thể thêm vào giỏ hàng";
        }
        }

        ?>
          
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