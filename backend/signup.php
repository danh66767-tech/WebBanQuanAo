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
    Tên đăng nhập:
    <input type="text" name="name" id=""><br><br>
    Mật khẩu:
    <input type="password" name="password" id=""><br><br>
    Chức vụ:
    <select name="level" id="">
        <option value="1">người dùng</option>
        <option value="2">quản lý</option>

    </select><br><br>
    <input style="background-color:green; color:white" type="submit" value="Đăng ký" name='btn'><br><br>
    <a href="login.php">Đăng nhập</a>
</form>

<?php
    require 'connect.php';
    if(isset($_POST['btn'])){
        $name=$_POST['name'];
        $password=$_POST['password'];
        $level=$_POST['level'];

        $sql="INSERT INTO users(userId,password,level)
        VALUES('$name','$password','$level')";
        $result=mysqli_query($conn,$sql);
        header('location:login.php');
    }

?>
</body>
</html>