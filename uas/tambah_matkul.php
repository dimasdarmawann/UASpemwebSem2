<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $kode = $_POST['kode'];
    $nama = $_POST['nama_matkul'];
    $sks = $_POST['sks'];

    $query = "INSERT INTO MataKuliah (kode, nama_matkul, sks) VALUES ('$kode', '$nama', '$sks')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Mata Kuliah Berhasil Ditambah!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Tambah Mata Kuliah</title></head>
<body>
    <h2>Tambah Mata Kuliah Baru</h2>
    <form method="post">
        <table>
            <tr>
                <td>Kode Matkul</td>
                <td><input type="text" name="kode" required placeholder="Contoh: MK02"></td>
            </tr>
            <tr>
                <td>Nama Mata Kuliah</td>
                <td><input type="text" name="nama_matkul" required></td>
            </tr>
            <tr>
                <td>SKS</td>
                <td><input type="number" name="sks" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" name="simpan">Simpan Mata Kuliah</button>
                    <a href="index.php">Kembali</a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>