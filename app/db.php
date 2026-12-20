<?php
$host = "db";
$user = "root";
$pass = "rootpassword";
$dbname = "vinyl_vault";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>