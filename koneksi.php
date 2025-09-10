<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'db_maut_rs';

$koneksi = new mysqli($host, $user, $pass, $dbname);

if ($koneksi->connect_error) {
    die('Koneksi gagal: ' . $koneksi->connect_error);
}

return $koneksi;