<?php
$host = 'localhost';
$user = 'root';      // ganti sesuai user database Anda
$pass = '';          // ganti sesuai password
$dbname = 'payment_db';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>