<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

if (isset($_GET['id'])) {
    $nip = $_GET['id'];
    $query = "DELETE FROM Dosen WHERE nip = '$nip'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil dihapus'); window.location='index.php';</script>";
    }
}
?>