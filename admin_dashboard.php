<?php
session_start();
include 'koneksi.php';
if ($_SESSION['role'] !== 'admin') { header("Location: index.php"); exit; }

// --- LOGIKA HAPUS (SUDAH DIPERBAIKI) ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    // 1. Ambil NIK karyawan dulu sebelum dihapus untuk menghapus jadwalnya
    $get_karyawan = mysqli_query($conn, "SELECT nik FROM karyawan WHERE id = '$id'");
    $data_karyawan = mysqli_fetch_assoc($get_karyawan);
    $nik = $data_karyawan['nik'];

    // 2. Hapus dulu semua jadwal yang berhubungan dengan NIK ini (Agar tidak bentrok Foreign Key)
    mysqli_query($conn, "DELETE FROM jadwal WHERE nik = '$nik'");

    // 3. Baru hapus data karyawannya
    mysqli_query($conn, "DELETE FROM karyawan WHERE id = '$id'");
    
    echo "<script>alert('Data karyawan dan jadwal terkait berhasil dihapus!'); window.location='admin_dashboard.php';</script>";
}

// --- LOGIKA APPROVE ---
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    mysqli_query($conn, "UPDATE karyawan SET status_akun = 'Active' WHERE id = '$id'");
    header("Location: admin_dashboard.php");
}

// --- LOGIKA PENCARIAN ---
$keyword = "";
if (isset($_POST['cari'])) {
    $keyword = mysqli_real_escape_string($conn, $_POST['keyword']);
    $query_karyawan = "SELECT * FROM karyawan WHERE nama_lengkap LIKE '%$keyword%' OR jabatan LIKE '%$keyword%' ORDER BY id DESC";
} else {
    $query_karyawan = "SELECT * FROM karyawan ORDER BY id DESC";
}
$q = mysqli_query($conn, $query_karyawan);
$total_karyawan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM karyawan"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - PT Digital Inovasi Nusantara</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f8fafc; color: #334155; }
        .sidebar { width: 240px; background: #1e293b; color: white; height: 100vh; padding: 25px; position: fixed; box-sizing: border-box; }
        .sidebar h3 { font-size: 16px; margin-bottom: 30px; color: #38bdf8; text-transform: uppercase; letter-spacing: 1px; }
        .sidebar a { display: block; color: #94a3b8; text-decoration: none; padding: 12px; margin-bottom: 8px; border-radius: 8px; transition: 0.3s; }
        .sidebar a:hover { background: #334155; color: white; }
        .sidebar i { margin-right: 10px; width: 20px; text-align: center; }

        .content { margin-left: 240px; padding: 30px; width: calc(100% - 240px); box-sizing: border-box; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); overflow-x: auto; }
        
        h2 { margin: 0 0 20px 0; font-size: 24px; color: #1e293b; }
        .stats { background: #eff6ff; color: #1d4ed8; padding: 10px 15px; border-radius: 8px; display: inline-block; margin-bottom: 20px; font-weight: 600; border: 1px solid #dbeafe; }
        
        .search-container { margin-bottom: 25px; display: flex; gap: 10px; align-items: center; }
        .search-container input { padding: 8px 12px; width: 250px; border: 1px solid #e2e8f0; border-radius: 6px; outline: none; }
        .search-container button { padding: 8px 15px; background: #1e293b; color: white; border: none; border-radius: 6px; cursor: pointer; }
        .btn-reset { text-decoration: none; color: #64748b; font-size: 13px; }
        .btn-reset:hover { color: #1e293b; }

        /* Tabel Responsif */
        table { width: 100%; border-collapse: collapse; min-width: 1000px; }
        th { background: #f8fafc; color: #64748b; font-weight: 600; text-transform: uppercase; font-size: 11px; padding: 12px 10px; border-bottom: 2px solid #f1f5f9; text-align: left; }
        td { padding: 12px 10px; border-bottom: 1px solid #f1f5f9; font-size: 13px; vertical-align: middle; }
        
        /* Badge Status */
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 10px; font-weight: 600; }
        .badge-active { background: #dcfce7; color: #15803d; }
        .badge-pending { background: #fef3c7; color: #b45309; }

        /* Icon Actions Clean */
        .btn-group { display: flex; gap: 15px; justify-content: center; }
        .action-link { font-size: 16px; text-decoration: none; transition: 0.2s; background: none; border: none; cursor: pointer; padding: 0; }
        .ic-approve { color: #10b981; }
        .ic-edit { color: #f59e0b; }
        .ic-hapus { color: #ef4444; }
        .action-link:hover { transform: scale(1.2); }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3>PT Digital Inovasi Nusantara</h3>
        <a href="admin_dashboard.php"><i class="fa-solid fa-user-group"></i> Karyawan</a>
        <a href="admin_jadwal.php"><i class="fa-solid fa-calendar-days"></i> Jadwal</a>
        <a href="logout.php" style="color: #f87171; margin-top: 20px;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <div class="content">
        <div class="card">
            <h2>Data Master Karyawan</h2>
            
            <div class="stats">
                <i class="fa-solid fa-users"></i> Total Karyawan: <?php echo $total_karyawan; ?>
            </div>

            <div class="search-container">
                <form method="POST" style="display: flex; gap: 10px; align-items: center;">
                    <input type="text" name="keyword" placeholder="Cari nama/jabatan..." value="<?php echo $keyword; ?>">
                    <button type="submit" name="cari"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
                    <?php if($keyword !== ""): ?>
                        <a href="admin_dashboard.php" class="btn-reset">Reset Pencarian</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Bergabung</th>
                        <th>Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(mysqli_num_rows($q) > 0): ?>
                    <?php while($r = mysqli_fetch_assoc($q)): ?>
                    <tr>
                        <td><code><?php echo $r['nik']; ?></code></td>
                        <td><strong><?php echo $r['nama_lengkap']; ?></strong></td>
                        <td><?php echo $r['jabatan']; ?></td>
                        <td><?php echo $r['email']; ?></td>
                        <td><?php echo $r['alamat']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($r['tgl_bergabung'])); ?></td>
                        <td>
                            <span class="badge <?php echo ($r['status_akun'] == 'Active') ? 'badge-active' : 'badge-pending'; ?>">
                                <?php echo $r['status_akun']; ?>
                            </span>
                        </td>
                        <td>
                            <div class="btn-group">
                                <?php if($r['status_akun'] == 'Pending'): ?>
                                    <a href="?approve=<?php echo $r['id']; ?>" class="action-link ic-approve" title="Approve"><i class="fa-solid fa-circle-check"></i></a>
                                <?php endif; ?>
                                <a href="edit_karyawan.php?id=<?php echo $r['id']; ?>" class="action-link ic-edit" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="?hapus=<?php echo $r['id']; ?>" class="action-link ic-hapus" title="Hapus" onclick="return confirm('Yakin hapus?')"><i class="fa-solid fa-trash-can"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8" style="text-align:center; padding: 40px; color: #94a3b8;">Data tidak ditemukan.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>