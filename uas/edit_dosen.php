<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$id = $_GET['id'];
$query_old = mysqli_query($conn, "SELECT * FROM Dosen WHERE nip = '$id'");
$d = mysqli_fetch_assoc($query_old);

if (isset($_POST['submit'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jk = $_POST['jenis_kelamin'];
    $tgl = $_POST['tanggal_lahir'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $kota = mysqli_real_escape_string($conn, $_POST['kota']);
    $telp = $_POST['no_telp'];
    $mk = $_POST['kode_matkul'];

    $foto_name = $_FILES['foto']['name'];
    $tmp_file = $_FILES['foto']['tmp_name'];

    if (!empty($foto_name)) {
        $foto_final = $id . "_" . $foto_name;
        if ($d['foto'] && file_exists("img/" . $d['foto'])) {
            unlink("img/" . $d['foto']);
        }
        move_uploaded_file($tmp_file, "img/" . $foto_final);
    } else {
        $foto_final = $d['foto'];
    }

    $sql = "UPDATE Dosen SET 
            nama='$nama', jenis_kelamin='$jk', tanggal_lahir='$tgl', 
            alamat='$alamat', kota='$kota', no_telp='$telp', 
            kode_matkul='$mk', foto='$foto_final' 
            WHERE nip='$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php';</script>";
    }
}

$matkul_query = mysqli_query($conn, "SELECT * FROM MataKuliah");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Dosen</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table td { padding: 8px; }
        input[type="text"], input[type="date"], select, textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Edit Data Dosen</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <table>
            <tr><td>NIP</td><td><input type="text" name="nip" value="<?= $d['nip']; ?>" readonly></td></tr>
            <tr><td>Nama</td><td><input type="text" name="nama" value="<?= $d['nama']; ?>" required></td></tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>
                    <input type="radio" name="jenis_kelamin" value="Laki-laki" <?= ($d['jenis_kelamin'] == 'Laki-laki') ? 'checked' : ''; ?>> Laki-laki
                    <input type="radio" name="jenis_kelamin" value="Perempuan" <?= ($d['jenis_kelamin'] == 'Perempuan') ? 'checked' : ''; ?>> Perempuan
                </td>
            </tr>
            <tr><td>Tanggal Lahir</td><td><input type="date" name="tanggal_lahir" value="<?= $d['tanggal_lahir']; ?>" required></td></tr>
            <tr><td>Alamat</td><td><textarea name="alamat" required><?= $d['alamat']; ?></textarea></td></tr>
            <tr><td>Kota</td><td><input type="text" name="kota" value="<?= $d['kota']; ?>" required></td></tr>
            <tr><td>No Telepon</td><td><input type="text" name="no_telp" value="<?= $d['no_telp']; ?>" required></td></tr>
            <tr>
                <td>Mata Kuliah</td>
                <td>
                    <select name="kode_matkul" required>
                        <?php while($mk = mysqli_fetch_assoc($matkul_query)) : ?>
                            <option value="<?= $mk['kode']; ?>" <?= ($mk['kode'] == $d['kode_matkul']) ? 'selected' : ''; ?>><?= $mk['nama_matkul']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Foto</td>
                <td>
                    <?php if($d['foto']): ?>
                        <img src="img/<?= $d['foto']; ?>" width="80"><br>
                    <?php endif; ?>
                    <input type="file" name="foto">
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" name="submit">Simpan Perubahan</button>
                    <a href="index.php">Batal</a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>