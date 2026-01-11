<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$search = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';

$query = "SELECT Dosen.*, MataKuliah.nama_matkul 
          FROM Dosen 
          LEFT JOIN MataKuliah ON Dosen.kode_matkul = MataKuliah.kode
          WHERE Dosen.nama LIKE '%$search%' OR Dosen.nip LIKE '%$search%'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Kampus - Data Dosen</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --success: #2ec4b6;
            --danger: #e71d36;
            --warning: #ff9f1c;
            --dark: #2b2d42;
            --light: #f8fafc;
            --gray: #64748b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f1f5f9; 
            color: var(--dark);
            padding: 40px 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header-section h2 { font-size: 24px; font-weight: 700; color: var(--primary); }

        .logout-link {
            color: var(--danger);
            text-decoration: none;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            transition: 0.3s;
        }
        
        .logout-link:hover { background: #fff1f2; }

        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 20px;
        }

        .btn-group { display: flex; gap: 10px; align-items: center; }

        .btn { 
            padding: 0 20px; 
            text-decoration: none; 
            border-radius: 8px; 
            color: white; 
            font-size: 14px; 
            font-weight: 600;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 42px;
        }

        .btn:hover { transform: translateY(-2px); opacity: 0.9; }
        .btn-tambah { background-color: var(--primary); }
        .btn-info { background-color: var(--success); }
        .btn-pdf { background-color: var(--gray); }
        .btn-edit { background-color: var(--warning); padding: 0 12px; height: 32px; font-size: 13px; }
        .btn-hapus { background-color: var(--danger); padding: 0 12px; height: 32px; font-size: 13px; }

        .search-form { display: flex; align-items: center; }
        
        .search-form input {
            padding: 0 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px 0 0 8px;
            outline: none;
            width: 250px;
            height: 42px;
            font-size: 14px;
        }

        .search-form button {
            padding: 0 20px;
            background: var(--dark);
            color: white;
            border-radius: 0 8px 8px 0;
            border: none;
            cursor: pointer;
            height: 42px;
            font-weight: 600;
        }

        table { width: 100%; border-collapse: collapse; }

        th { 
            background-color: #f8fafc; 
            color: var(--gray); 
            text-transform: uppercase; 
            font-size: 11px; 
            font-weight: 700;
            padding: 15px;
            border-bottom: 2px solid #edf2f7;
            text-align: left;
        }

        td { 
            padding: 12px 15px; 
            border-bottom: 1px solid #f1f5f9; 
            font-size: 14px; 
            vertical-align: middle;
        }

        .text-center { text-align: center !important; }

        .img-profile {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .badge-matkul { color: var(--primary); font-weight: 600; }
        .text-muted { color: #94a3b8; font-size: 13px; }

        .gender-container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }

        .gender-label {
            display: inline-block;
            width: 25px;
            text-align: center;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-section">
        <div>
            <h2>Data Dosen Kampus</h2>
            <p class="text-muted">Selamat datang, <strong>Administrator</strong></p>
        </div>
        <a href="logout.php" class="logout-link">Keluar 👋</a>
    </div>

    <div class="action-bar">
        <div class="btn-group">
            <a href="tambah_dosen.php" class="btn btn-tambah">+ Tambah Dosen</a>
            <a href="data_matakuliah.php" class="btn btn-info">Mata Kuliah</a>
            <a href="cetak_laporanpdf.php" target="_blank" class="btn btn-pdf">Cetak PDF</a>
        </div>

        <form action="" method="get" class="search-form">
            <input type="text" name="cari" value="<?= htmlspecialchars($search); ?>" placeholder="Cari NIP atau Nama...">
            <button type="submit">Cari</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 80px;">Profil</th>
                <th style="width: 100px;">NIP</th>
                <th>Nama Lengkap</th>
                <th class="text-center" style="width: 120px;">Jenis Kelamin</th>
                <th>Alamat & Kota</th>
                <th style="width: 150px;">Telepon</th>
                <th>Mata Kuliah</th>
                <th class="text-center" style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0) : ?>
                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                <tr>
                    <td class="text-center">
                        <?php 
                        $foto_path = "img/" . $row['foto'];
                        if (!empty($row['foto']) && file_exists($foto_path)): ?>
                            <img src="<?= $foto_path; ?>" class="img-profile">
                        <?php else: ?>
                            <div class="img-profile" style="display:flex; align-items:center; justify-content:center; background:#eee; font-size:9px; color:#aaa; margin: 0 auto;">NO PIC</div>
                        <?php endif; ?>
                    </td>
                    <td><strong><?= $row['nip']; ?></strong></td>
                    <td><?= $row['nama']; ?></td>
                    <td class="text-center">
                        <div class="gender-container">
                            <span class="gender-label"><?= ($row['jenis_kelamin'] == 'Laki-laki' || $row['jenis_kelamin'] == 'L') ? 'L' : 'P'; ?></span>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($row['alamat']); ?>, <br><span class="text-muted"><?= htmlspecialchars($row['kota']); ?></span></td>
                    <td><?= htmlspecialchars($row['no_telp']); ?></td>
                    <td><?= $row['nama_matkul'] ? '<span class="badge-matkul">'.$row['nama_matkul'].'</span>' : '<small style="color:red">Belum diatur</small>'; ?></td>
                    <td class="text-center">
                        <div style="display: flex; gap: 5px; justify-content: center;">
                            <a href="edit_dosen.php?id=<?= $row['nip']; ?>" class="btn btn-edit">Edit</a>
                            <a href="hapus_dosen.php?id=<?= $row['nip']; ?>" class="btn btn-hapus" onclick="return confirm('Hapus data?')">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else : ?>
                <tr><td colspan="8" class="text-center" style="padding: 30px; color: #94a3b8;">Data tidak ditemukan.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>