<?php 

$host = "localhost"; 

$user = "root"; // tài khoản MySQL 

$pass = "";     // mật khẩu MySQL 

$db   = "qlthuocankhang"; 

 

$conn = new mysqli($host, $user, $pass, $db); 

if ($conn->connect_error) { 

    die("Kết nối thất bại : ". $conn->connect_error); 

} 

echo "Thành công"; 

$conn->set_charset("utf8"); 

?> 

 