<?php
session_start();
include 'koneksi.php';

date_default_timezone_set('Asia/Jakarta');

if ($_SESSION['role'] !== 'admin') { 
    header("Location: index.php"); 
    exit; 
}

// Logika Simpan Jadwal
if(isset($_POST['simpan'])) {
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    $tgl = $_POST['tgl'];
    $m   = $_POST['m'];
    $s   = $_POST['s'];
    $k   = $_POST['k']; // Keterangan otomatis dari dropdown (Shift/Lembur)

    $query = "INSERT INTO jadwal (nik, tanggal, jam_mulai, jam_selesai, keterangan) VALUES ('$nik','$tgl','$m','$s','$k')";
    
    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Jadwal Berhasil Tersimpan!'); window.location='admin_jadwal.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Atur Jadwal - PT Digital Inovasi Nusantara</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f8fafc; color: #334155; }
        .sidebar { width: 240px; background: #1e293b; color: white; height: 100vh; padding: 25px; position: fixed; box-sizing: border-box; }
        .sidebar h3 { font-size: 16px; margin-bottom: 30px; color: #38bdf8; text-transform: uppercase; letter-spacing: 1px; }
        .sidebar a { display: block; color: #94a3b8; text-decoration: none; padding: 12px; margin-bottom: 8px; border-radius: 8px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #334155; color: white; }
        .sidebar i { margin-right: 10px; width: 20px; text-align: center; }

        .content { margin-left: 240px; padding: 30px; width: calc(100% - 240px); box-sizing: border-box; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); margin-bottom: 25px; }
        
        h2 { margin: 0 0 20px 0; font-size: 22px; color: #1e293b; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; }
        
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        .form-group { display: flex; flex-direction: column; margin-bottom: 15px; }
        .form-group label { font-size: 13px; font-weight: 600; margin-bottom: 5px; color: #64748b; }
        .form-group input, .form-group select { padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; outline: none; font-size: 14px; background: #fff; }
        
        .btn-submit { background: #1e293b; color: white; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; margin-top: 10px; transition: 0.3s; width: 100%; }
        .btn-submit:hover { background: #334155; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #f8fafc; color: #64748b; font-weight: 600; text-transform: uppercase; font-size: 11px; padding: 15px 10px; border-bottom: 2px solid #f1f5f9; text-align: left; }
        td { padding: 15px 10px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
        
        .badge-jabatan { background: #f1f5f9; color: #475569; padding: 3px 8px; border-radius: 5px; font-size: 11px; font-weight: 600; }
        .badge-info { background: #e0f2fe; color: #0369a1; padding: 3px 8px; border-radius: 5px; font-size: 11px; font-weight: 600; }
        .badge-lembur { background: #fef2f2; color: #b91c1c; padding: 3px 8px; border-radius: 5px; font-size: 11px; font-weight: 600; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3>PT Digital Inovasi Nusantara</h3>
        <a href="admin_dashboard.php"><i class="fa-solid fa-user-group"></i> Karyawan</a>
        <a href="admin_jadwal.php" class="active"><i class="fa-solid fa-calendar-days"></i> Jadwal</a>
        <a href="logout.php" style="color: #f87171; margin-top: 20px;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <div class="content">
        <div class="card">
            <h2><i class="fa-solid fa-calendar-plus"></i> Input Jadwal Kerja</h2>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Pilih Karyawan</label>
                        <select name="nik" required>
                            <option value="">-- Pilih Nama --</option>
                            <?php
                            $res = mysqli_query($conn, "SELECT nik, nama_lengkap FROM karyawan WHERE status_akun='Active'");
                            while($row = mysqli_fetch_assoc($res)) {
                                echo "<option value='{$row['nik']}'>{$row['nik']} - {$row['nama_lengkap']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tgl" required>
                    </div>
                    <div class="form-group">
                        <label>Opsi Jadwal</label>
                        <select id="shiftSelect" name="k" onchange="isiJamOtomatis()" required>
                            <option value="">-- Pilih Opsi --</option>
                            <option value="Shift Pagi">Shift Pagi (08:00 - 16:00)</option>
                            <option value="Shift Sore">Shift Sore (16:00 - 00:00)</option>
                            <option value="Shift Malam">Shift Malam (00:00 - 08:00)</option>
                            <option value="Lembur">Lembur (Input Jam Manual)</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Jam Mulai</label>
                        <input type="time" name="m" id="jamMulai" required>
                    </div>
                    <div class="form-group">
                        <label>Jam Selesai</label>
                        <input type="time" name="s" id="jamSelesai" required>
                    </div>
                    <div class="form-group" style="justify-content: flex-end;">
                        <button type="submit" name="simpan" class="btn-submit">SIMPAN JADWAL</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card">
            <h2><i class="fa-solid fa-table-list"></i> Monitoring Jadwal</h2>
            <table>
                <thead>
                    <tr>
                        <th>NIK</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th> <th>Tanggal</th>
                        <th>Jam Kerja</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT jadwal.*, karyawan.nama_lengkap, karyawan.jabatan 
                        FROM jadwal 
                        JOIN karyawan ON jadwal.nik = karyawan.nik 
                        ORDER BY jadwal.tanggal DESC, jadwal.id_jadwal DESC";
                $query = mysqli_query($conn, $sql);
                
                if(mysqli_num_rows($query) > 0) {
                    while($r = mysqli_fetch_assoc($query)) {
                        $isLembur = ($r['keterangan'] == 'Lembur') ? 'badge-lembur' : 'badge-info';
                        echo "<tr>
                            <td><code>{$r['nik']}</code></td>
                            <td><strong>{$r['nama_lengkap']}</strong></td>
                            <td><span class='badge-jabatan'>{$r['jabatan']}</span></td>
                            <td>".date('d/m/Y', strtotime($r['tanggal']))."</td>
                            <td>".substr($r['jam_mulai'],0,5)." - ".substr($r['jam_selesai'],0,5)."</td>
                            <td><span class='badge {$isLembur}'>{$r['keterangan']}</span></td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center; color: #94a3b8; padding:30px;'>Belum ada data jadwal.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function isiJamOtomatis() {
        var shift = document.getElementById("shiftSelect").value;
        var mulai = document.getElementById("jamMulai");
        var selesai = document.getElementById("jamSelesai");

        if (shift === "Shift Pagi") { mulai.value = "08:00"; selesai.value = "16:00"; } 
        else if (shift === "Shift Sore") { mulai.value = "16:00"; selesai.value = "00:00"; } 
        else if (shift === "Shift Malam") { mulai.value = "00:00"; selesai.value = "08:00"; }
        else if (shift === "Lembur") { mulai.value = ""; selesai.value = ""; }
    }
    </script>
</body>
</html>