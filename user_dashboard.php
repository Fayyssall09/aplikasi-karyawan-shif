<?php
session_start();
include 'koneksi.php';

// Atur zona waktu agar sama dengan Admin
date_default_timezone_set('Asia/Jakarta');

if ($_SESSION['role'] !== 'karyawan') { 
    header("Location: index.php"); 
    exit; 
}

$nik_login = $_SESSION['nik'];
$hari_ini   = date('Y-m-d');

// --- TAMBAHAN: Ambil data karyawan untuk menampilkan JABATAN ---
$query_user = mysqli_query($conn, "SELECT * FROM karyawan WHERE nik = '$nik_login'");
$user = mysqli_fetch_assoc($query_user);

// Ambil jadwal hari ini
$query_jadwal = mysqli_query($conn, "SELECT * FROM jadwal WHERE nik = '$nik_login' AND tanggal = '$hari_ini'");
$data = mysqli_fetch_assoc($query_jadwal);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Saya</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { text-align: center; }
        .card { background: white; border: none; padding: 30px; width: 350px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .header-user { margin-bottom: 20px; }
        /* Style Label Jabatan */
        .jabatan-tag { background: #e9ecef; color: #495057; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; text-transform: uppercase; display: inline-block; margin-bottom: 10px; }
        .header-user h2 { margin: 0; color: #333; }
        .header-user p { color: #777; margin: 5px 0; }
        .jadwal-box { border: 2px solid #007bff; border-radius: 10px; padding: 20px; margin-top: 15px; background: #f8fbff; }
        .jam { font-size: 28px; font-weight: bold; color: #28a745; margin: 10px 0; }
        .status { font-weight: bold; color: #555; text-transform: uppercase; letter-spacing: 1px; }
        .no-jadwal { color: #e74c3c; font-style: italic; font-weight: bold; }
        .logout-btn { margin-top: 20px; display: inline-block; color: #888; text-decoration: none; font-size: 14px; }
        .logout-btn:hover { color: #e74c3c; }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="header-user">
            <div class="jabatan-tag"><?php echo $user['jabatan']; ?></div>
            <h2>Halo, <?php echo $_SESSION['nama']; ?>!</h2>
            <p>NIK: <?php echo $nik_login; ?></p>
        </div>
        
        <hr style="border: 0; border-top: 1px solid #eee;">

        <h3>Jadwal Kerja Hari Ini</h3>
        <p style="color: #666;"><?php echo date('l, d F Y'); ?></p>
        
        <div class="jadwal-box">
            <?php if ($data): ?>
                <div class="status"><?php echo $data['keterangan']; ?></div>
                <div class="jam">
                    <?php echo substr($data['jam_mulai'], 0, 5); ?> - <?php echo substr($data['jam_selesai'], 0, 5); ?>
                </div>
                <p style="margin: 0; color: #131315; font-size: 14px;">● Anda dijadwalkan masuk</p>
            <?php else: ?>
                <p class="no-jadwal">Maaf, Anda tidak memiliki jadwal kerja untuk hari ini.</p>
            <?php endif; ?>
        </div>

        <a href="logout.php" class="logout-btn">Keluar dari Sistem</a>
    </div>
</div>

</body>
</html>