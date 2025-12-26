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
        <img src="../img/panner2.webp" alt="">
    </div>
    <div class="content">
    <?php
        require 'connect.php';

     
if(isset($_SESSION['userId'])){
        $sql="SELECT sanpham.id_sp ,sanpham.ten_sp,sanpham.id_loai,sanpham.id_hang,sanpham.dia_chi,sanpham.gia,sanpham.nam_sx,loaisp.id_loai,loaisp.ten_loai,hang.id_hang,hang.ten_hang,giohang.id
        FROM sanpham
        INNER JOIN loaisp ON sanpham.id_loai=loaisp.id_loai
        INNER JOIN hang ON sanpham.id_hang=hang.id_hang
        INNER JOIN giohang ON sanpham.id_sp=giohang.id_sp
        ";
       $result=mysqli_query($conn,$sql);
       while ($row = mysqli_fetch_assoc($result)) {
                echo  "
                <div class='product'>
                    <form action='xoa.php' method='post'>
                    <img width='250px' style='border-radius:8px; box-shadow:0 2px 4px rgba(0, 0, 0, 0.1);' src='../img/aosomi.webp' alt=''>
                    <p>Mã sản phẩm: ".$row['id_sp']."</p>
                    <p>Tên sản phẩm: ".$row['ten_sp']."</p>
                    <p>Hãng: ".$row['ten_hang']."</p>
                    <p>Giá: ".$row['gia']."</p>
                    <p>Địa chỉ: ".$row['dia_chi']."</p>

                    <input type='hidden' name='id_sp' value=' ".  $row['id_sp'] ."'>
                    <input type='submit' value='Xóa sản phẩm' class='delete' name='btn2'>
                    </form>
                </div>";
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