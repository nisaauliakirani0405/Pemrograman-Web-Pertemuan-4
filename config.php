<?php
$host = 'localhost';
$db   = 'pojok_membaca';
$user = 'root';
$pass = '';                     

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>