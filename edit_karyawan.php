<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] !== 'admin') { 
    header("Location: index.php"); 
    exit; 
}

if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM karyawan WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) { 
    echo "<script>alert('Data tidak ditemukan!'); window.location='admin_dashboard.php';</script>";
    exit; 
}

if (isset($_POST['update'])) {
    $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $alamat  = mysqli_real_escape_string($conn, $_POST['alamat']);
    $hp      = mysqli_real_escape_string($conn, $_POST['hp']);
    $status  = $_POST['status'];

    // --- VALIDASI EMAIL BACKEND ---
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Format email salah! Gunakan format lengkap (contoh: nama@gmail.com)'); window.history.back();</script>";
        exit;
    }

    // --- VALIDASI NOMOR HP BACKEND (TAMBAHAN AGAR AMAN) ---
    if (!ctype_digit($hp)) {
        echo "<script>alert('Nomor HP harus berupa angka saja!'); window.history.back();</script>";
        exit;
    }

    $update = mysqli_query($conn, "UPDATE karyawan SET 
                nama_lengkap = '$nama', 
                email = '$email', 
                jabatan = '$jabatan', 
                alamat = '$alamat', 
                no_hp = '$hp', 
                status_akun = '$status' 
                WHERE id = '$id'");

    if ($update) {
        echo "<script>alert('Data Berhasil Diperbarui!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Karyawan - PT Digital Inovasi Nusantara</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .edit-box { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); width: 100%; max-width: 450px; }
        h2 { text-align: center; color: #2c3e50; margin-bottom: 20px; }
        label { font-size: 13px; font-weight: bold; color: #555; display: block; margin-top: 12px; }
        input, select, textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        textarea { height: 70px; resize: none; }
        .btn-group { margin-top: 25px; display: flex; gap: 12px; }
        .btn-save { flex: 1; background: #27ae60; color: white; border: none; padding: 12px; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 14px; transition: 0.3s; }
        .btn-save:hover { background: #219150; }
        .btn-cancel { flex: 1; background: #e74c3c; color: white; text-decoration: none; text-align: center; padding: 12px; border-radius: 6px; font-weight: bold; font-size: 14px; transition: 0.3s; display: flex; align-items: center; justify-content: center; }
        .btn-cancel:hover { background: #c0392b; }
    </style>
</head>
<body>

<div class="edit-box">
    <h2>Edit Data Karyawan</h2>
    <form method="POST">
        <label>NIK (Tidak bisa diubah)</label>
        <input type="text" value="<?php echo $data['nik']; ?>" disabled style="background: #f8f8f8; cursor: not-allowed;">

        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="<?php echo $data['nama_lengkap']; ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo $data['email']; ?>" 
               pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
               title="Harap masukkan email lengkap (Contoh: nama@gmail.com)" required>

        <label>Jabatan</label>
        <select name="jabatan" required>
            <option value="Manager" <?php if($data['jabatan'] == 'Manager') echo 'selected'; ?>>Manager</option>
            <option value="Supervisor" <?php if($data['jabatan'] == 'Supervisor') echo 'selected'; ?>>Supervisor</option>
            <option value="Staff" <?php if($data['jabatan'] == 'Staff') echo 'selected'; ?>>Staff</option>
            <option value="Junior" <?php if($data['jabatan'] == 'Junior') echo 'selected'; ?>>Junior</option>
            <option value="Support" <?php if($data['jabatan'] == 'Support') echo 'selected'; ?>>Support</option>
        </select>

        <label>Alamat</label>
        <textarea name="alamat" required><?php echo $data['alamat']; ?></textarea>

        <label>Nomor HP</label>
        <input type="text" name="hp" value="<?php echo $data['no_hp']; ?>" 
               oninput="this.value = this.value.replace(/[^0-9]/g, '');" 
               pattern="[0-9]{10,14}" 
               title="Nomor HP harus berupa angka (10-14 digit)" required>

        <label>Status Akun</label>
        <select name="status">
            <option value="Pending" <?php if($data['status_akun'] == 'Pending') echo 'selected'; ?>>Pending</option>
            <option value="Active" <?php if($data['status_akun'] == 'Active') echo 'selected'; ?>>Active</option>
        </select>

        <div class="btn-group">
            <button type="submit" name="update" class="btn-save">SIMPAN</button>
            <a href="admin_dashboard.php" class="btn-cancel">BATAL</a>
        </div>
    </form>
</div>

</body>
</html>