<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$login = mysqli_query($konek, "SELECT * FROM user WHERE username='$username'");
$cek = mysqli_num_rows($login);

if ($cek > 0) {
    $data = mysqli_fetch_assoc($login);

    if (password_verify($password, $data['password'])) {
        
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $data['role'];
        $_SESSION['status'] = 'login';
        $_SESSION['id_user'] = $data['id_user'];

        if ($data['role'] == "admin") {
            header("location:adminn.php");
        } else {
            header("location:index.php");
        }
    
    } else {
        header("location:login.php?pesan=gagal");
    }
} else {
    header("location:login.php?pesan=gagal");
}
?>