<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dimas_darmawan"; 

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>