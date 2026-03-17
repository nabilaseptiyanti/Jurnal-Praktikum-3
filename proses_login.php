<?php

$username = $_POST['username'];
$password = $_POST['password'];

$user = "admin";
$pass = "123";

if($username == $user && $password == $pass){
    echo "<h2>Login Berhasil</h2>";
    echo "Selamat datang di sistem PASCER";
    echo "<br><a href='dashboard.php'>Masuk ke Dashboard</a>";
}else{
    echo "Login gagal, username atau password salah";
}

?>