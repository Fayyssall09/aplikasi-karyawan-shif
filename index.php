<?php
session_start();
include 'koneksi.php';

// Logika Login
if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    if ($user == "admin" && $pass == "admin12345") {
        $_SESSION['role'] = 'admin';
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $result = mysqli_query($conn, "SELECT * FROM karyawan WHERE nik = '$user' AND status_akun = 'Active'");
        $data = mysqli_fetch_assoc($result);

        if ($data && password_verify($pass, $data['password'])) {
            $_SESSION['nik'] = $data['nik'];
            $_SESSION['nama'] = $data['nama_lengkap'];
            $_SESSION['role'] = 'karyawan';
            header("Location: user_dashboard.php");
            exit;
        } else {
            echo "<script>alert('Gagal! NIK salah atau belum di-approve Admin.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Manajemen Karyawan</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.1); width: 320px; }
        h2 { text-align: center; margin-bottom: 20px; color: #333; }
        input[type="text"], input[type="password"] { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .show-pass { display: flex; align-items: center; font-size: 0.85rem; color: #666; cursor: pointer; margin-bottom: 15px; }
        .show-pass input { width: auto; margin-right: 8px; }
        button { width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 1rem; transition: 0.3s; }
        button:hover { background: #0056b3; }
        p { text-align: center; font-size: 0.9rem; margin-top: 20px; }
        a { color: #007bff; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Login</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Masukan Ussername" required>
            <input type="password" name="password" id="loginPass" placeholder="Password" required>
            
            <label class="show-pass">
                <input type="checkbox" onclick="toggleLoginPass()"> Lihat Password
            </label>
            
            <button type="submit" name="login">Masuk</button>
        </form>
        <p>Belum punya akun? <a href="register.php">Daftar</a></p>
    </div>

    <script>
    function toggleLoginPass() {
        var x = document.getElementById("loginPass");
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }
    </script>
</body>
</html>