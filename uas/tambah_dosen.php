<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nip = mysqli_real_escape_string($conn, $_POST['nip']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $kota = mysqli_real_escape_string($conn, $_POST['kota']);
    $no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $kode_matkul = $_POST['kode_matkul'];

    $foto = $_FILES['foto']['name'];
    $tmp_name = $_FILES['foto']['tmp_name'];

    if ($foto != "") {
        move_uploaded_file($tmp_name, "img/" . $foto);
    }

    $query = "INSERT INTO Dosen (nip, nama, jenis_kelamin, tanggal_lahir, alamat, kota, no_telp, foto, kode_matkul) 
              VALUES ('$nip', '$nama', '$jenis_kelamin', '$tanggal_lahir', '$alamat', '$kota', '$no_telp', '$foto', '$kode_matkul')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$query_mk = "SELECT * FROM MataKuliah";
$result_mk = mysqli_query($conn, $query_mk);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Dosen</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --dark: #2b2d42;
            --light: #f8fafc;
            --gray: #64748b;
            --border: #e2e8f0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f1f5f9; 
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .form-container {
            background: white;
            width: 100%;
            max-width: 700px;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .form-header {
            margin-bottom: 30px;
            border-bottom: 2px solid var(--light);
            padding-bottom: 15px;
        }

        .form-header h2 {
            color: var(--primary);
            font-size: 22px;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            transition: 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 5px;
        }

        .radio-group label {
            font-weight: 400;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 14px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            transition: 0.3s;
            border: none;
        }

        .btn-submit { background: var(--primary); color: white; }
        .btn-submit:hover { opacity: 0.9; transform: translateY(-1px); }

        .btn-cancel { background: #f1f5f9; color: var(--gray); }
        .btn-cancel:hover { background: #e2e8f0; }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 600px) {
            .grid-2 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="form-container">
    <div class="form-header">
        <h2>Tambah Data Dosen</h2>
    </div>

    <form action="" method="post" enctype="multipart/form-data">
        <div class="grid-2">
            <div class="form-group">
                <label for="nip">NIP</label>
                <input type="text" name="nip" id="nip" class="form-control" placeholder="Contoh: 1980xxxx" required>
            </div>
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama tanpa gelar" required>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <div class="radio-group">
                    <label><input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki</label>
                    <label><input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan</label>
                </div>
            </div>
            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" required>
            </div>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat Tinggal</label>
            <input type="text" name="alamat" id="alamat" class="form-control" placeholder="Nama jalan, nomor rumah" required>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label for="kota">Kota</label>
                <input type="text" name="kota" id="kota" class="form-control" placeholder="Contoh: Jakarta" required>
            </div>
            <div class="form-group">
                <label for="no_telp">No. Telepon</label>
                <input type="text" name="no_telp" id="no_telp" class="form-control" placeholder="08xxxxxxxxxx" required>
            </div>
        </div>

        <div class="form-group">
            <label for="kode_matkul">Mata Kuliah Diampu</label>
            <select name="kode_matkul" id="kode_matkul" class="form-control">
                <option value="">-- Pilih Mata Kuliah --</option>
                <?php while ($mk = mysqli_fetch_assoc($result_mk)) : ?>
                    <option value="<?= $mk['kode']; ?>"><?= $mk['nama_matkul']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="foto">Foto Profil</label>
            <input type="file" name="foto" id="foto" class="form-control">
        </div>

        <div class="btn-group">
            <button type="submit" name="submit" class="btn btn-submit">Simpan Data</button>
            <a href="index.php" class="btn btn-cancel">Batal</a>
        </div>
    </form>
</div>

</body>
</html>