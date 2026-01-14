<?php
    $hostname = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'pwed';
    $port = 3306;

    $konek = new mysqli($hostname, $username, $password, $database, $port);
    if ($konek->connect_error) {
        die("maaf koneksi gagal".$konek->connect_error);
    }
?>