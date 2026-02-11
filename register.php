<?php
include 'koneksi.php';

if (isset($_POST['daftar'])) {
    // 1. Tangkap semua input dari form
    $nik      = mysqli_real_escape_string($conn, $_POST['nik']);
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $alamat   = mysqli_real_escape_string($conn, $_POST['alamat']);
    $hp       = mysqli_real_escape_string($conn, $_POST['hp']);
    $jabatan  = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $pass     = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $tgl_join = date('Y-m-d');

    // --- VALIDASI EMAIL BACKEND ---
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Format email salah! Harus lengkap (contoh: nama@gmail.com)'); window.history.back();</script>";
        exit;
    }

    // --- VALIDASI NOMOR HP BACKEND (TAMBAHAN AGAR AMAN) ---
    if (!ctype_digit($hp)) {
        echo "<script>alert('Nomor HP harus berupa angka saja!'); window.history.back();</script>";
        exit;
    }

    // 2. Cek apakah NIK ada di tabel master_nik
    $cek_master = mysqli_query($conn, "SELECT * FROM master_nik WHERE nik = '$nik'");
    
    if (mysqli_num_rows($cek_master) > 0) {
        // 3. Cek apakah NIK sudah pernah didaftarkan
        $cek_karyawan = mysqli_query($conn, "SELECT * FROM karyawan WHERE nik = '$nik'");
        
        if (mysqli_num_rows($cek_karyawan) == 0) {
            // 4. Masukkan data ke tabel karyawan
            $query = "INSERT INTO karyawan (nik, nama_lengkap, email, alamat, tgl_bergabung, jabatan, no_hp, password, status_akun) 
                      VALUES ('$nik', '$nama', '$email', '$alamat', '$tgl_join', '$jabatan', '$hp', '$pass', 'Pending')";
            
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Pendaftaran Berhasil! Silakan hubungi Admin untuk aktivasi.'); window.location='index.php';</script>";
            } else {
                echo "<script>alert('Gagal menyimpan data: " . mysqli_error($conn) . "');</script>";
            }
        } else {
            echo "<script>alert('NIK ini sudah memiliki akun!'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('NIK tidak terdaftar dalam database perusahaan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun - PT Digital Inovasi Nusantara</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 40px 0; }
        .register-container { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.1); width: 100%; max-width: 450px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        label { font-size: 13px; color: #666; font-weight: bold; }
        input, select, textarea { display: block; width: 100%; padding: 10px; margin: 8px 0 15px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        textarea { height: 80px; resize: none; }
        .show-pass { display: flex; align-items: center; font-size: 0.85rem; color: #666; cursor: pointer; margin: -10px 0 15px 0; }
        .show-pass input { width: auto; margin-right: 8px; }
        button { width: 100%; padding: 13px; background-color: #6b6df1; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 16px; transition: 0.3s; }
        button:hover { background-color: #5558d1; }
        .footer-link { text-align: center; margin-top: 20px; font-size: 14px; }
        .footer-link a { color: #007bff; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="register-container">
    <h2>Registrasi Karyawan</h2>
    <form method="POST">
        <label>NIK (Sesuai ID Card)</label>
        <input type="text" name="nik" placeholder="Contoh: 001" required>

        <label>Nama Lengkap</label>
        <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>

        <label>Email Perusahaan/Pribadi</label>
        <input type="email" name="email" placeholder="contoh@mail.com" 
               pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
               title="Harap masukkan email lengkap (Contoh: nama@gmail.com)" required>

        <label>Alamat Domisili</label>
        <textarea name="alamat" placeholder="Masukkan alamat lengkap" required></textarea>

        <label>Jabatan</label>
        <select name="jabatan" required>
            <option value="">-- Pilih Jabatan --</option>
            <option value="Manager">Manager</option>
            <option value="Supervisor">Supervisor</option>
            <option value="Staff">Staff</option>
            <option value="Junior">Junior</option>
            <option value="Support">Support</option>
        </select>

        <label>Nomor HP</label>
        <input type="text" name="hp" placeholder="Contoh: 0812xxx" 
               oninput="this.value = this.value.replace(/[^0-9]/g, '');" 
               pattern="[0-9]{10,14}" 
               title="Nomor HP harus berupa angka (10-14 digit)" required>

        <label>Buat Password</label>
        <input type="password" name="password" id="regPass" placeholder="Minimal 6 karakter" required>
        
        <label class="show-pass">
            <input type="checkbox" onclick="toggleRegPass()"> Tampilkan Password
        </label>

        <button type="submit" name="daftar">DAFTAR SEKARANG</button>
    </form>
    
    <div class="footer-link">
        Sudah punya akun? <a href="index.php">Login di sini</a>
    </div>
</div>

<script>
function toggleRegPass() {
    var x = document.getElementById("regPass");
    x.type = (x.type === "password") ? "text" : "password";
}
</script>

</body>
</html>