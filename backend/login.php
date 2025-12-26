<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 600px;
    background-color: #f4f4f9;
        }
        form{
            background-color:white;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 500px;
            max-width: 400px;
        }
        input{
            width: 100%;
            border-radius: 4px;

        }
        form a{
            text-decoration:none;
        }
    </style>
</head>
<body>
    <form action="" method='post'>
        Tên đăng nhập:<br>
        <input type="text" name="name" id=""><br><br>
        Mật khẩu:<br>
        <input type="password" name="password" id=""><br><br>
   
        <input style="background-color:#0056b3; color:white" type="submit" value="Đăng nhập" name='btn'><br><br>
        <a href="signup.php">đăng ký</a>
    </form>

    <?php
        require 'connect.php';


        if(isset($_POST['btn'])){
        $name=$_POST['name'];
        $password=$_POST['password'];

       

        $sql="SELECT * FROM users WHERE userId='$name' and password='$password' ";
        $result=mysqli_query($conn,$sql);

        $level=mysqli_fetch_assoc($result);

        if($result->num_rows > 0){
        session_start();
            $_SESSION['userId']=$name;
            $_SESSION['level']=$level['level'];
            
            header('location:trangchu.php');
           
        }else{
            echo "Đăng nhập thất bại";
        }

    }

    ?>
</body>
</html>