<?php
require "config/koneksi.php";
session_start();

$success = "";
$error = "";

if (isset($_POST["register"])) {
    // Ambil data dari form
    $role     = $_POST["role"]; // 'warga' atau 'admin'
    $nama     = $_POST["nama"];
    $nik      = $_POST["nik"];
    $password = $_POST["password"];

    // Mapping role tampilan -> role di tabel user (admin / user)
    $dbRole = ($role === "warga") ? "user" : "admin";

    // 1. Cek apakah NIK sudah punya akun di tabel user
    $check = mysqli_query($koneksi, "SELECT * FROM `user` WHERE NIK='$nik'");

    if (mysqli_num_rows($check) > 0) {
        $error = "NIK sudah terdaftar!";
    } else {
        // 2. Insert ke tabel penduduk (data utama warga)
        //    Kolom lain (nama_panggilan, alamat, dll) bisa NULL / diisi nanti
        $queryPenduduk = "
            INSERT INTO penduduk (NIK, nama, pass)
            VALUES ('$nik', '$nama', '$password')
        ";

        // 3. Insert ke tabel user (data login)
        //    Email dikosongkan dulu (NULL) jika belum diminta di form
        $queryUser = "
            INSERT INTO `user` (NIK, email, pass, role)
            VALUES ('$nik', NULL, '$password', '$dbRole')
        ";

        // Jalankan kedua query
        $okPenduduk = mysqli_query($koneksi, $queryPenduduk);
        $okUser     = mysqli_query($koneksi, $queryUser);

        if ($okPenduduk && $okUser) {
            $success = "Akun berhasil dibuat! Silakan login.";
        } else {
            // Kalau salah satu gagal, tampilkan error dari MySQL
            $error = "Terjadi kesalahan: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | PopuLink</title>
    <link rel="stylesheet" href="css/register.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="brand">
        <img src="assets/img/populink_logo2.png" alt="PopuLink Logo">
        <span>PopuLink</span>
    </div>

    <div class="auth-card">
        <!-- Panel Accent -->
        <div class="auth-panel auth-panel--accent">
            <div class="accent-inner">
                <div class="accent-title">Welcome!</div>
                <div class="accent-text">
                    Sudah punya akun PopuLink? Masuk kembali untuk mengelola
                    kegiatan dan komunitas warga.
                </div>
                <a href="login.php" class="accent-btn">Masuk</a>
            </div>
        </div>

        <!-- Panel Form -->
        <div class="auth-panel auth-panel--form">
            <h2>Buat Akun PopuLink</h2>
            <p class="subtitle">Daftar sebagai warga atau admin untuk mulai mengelola komunitas.</p>

            <div class="role-tabs">
                <button id="wargaTab" class="active" type="button" onclick="setRole('warga')">Warga</button>
                <button id="adminTab" type="button" onclick="setRole('admin')">Admin</button>
            </div>

            <?php if($success): ?>
                <div class="success"><?= $success ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="error"><?= $error ?></div>
            <?php endif; ?>

            <form method="post">
                <input type="hidden" name="role" id="role" value="warga">

                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>

                <label>NIK</label>
                <input type="text" name="nik" placeholder="Masukkan NIK Anda" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>

                <button type="submit" name="register" class="btn-primary">Daftar Sekarang</button>
            </form>

            <p class="helper">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </p>
        </div>
    </div>
</div>

<script>
    function setRole(role) {
        document.getElementById('role').value = role;
        document.getElementById('wargaTab').classList.remove('active');
        document.getElementById('adminTab').classList.remove('active');
        document.getElementById(role + 'Tab').classList.add('active');
    }
</script>
</body>
</html>