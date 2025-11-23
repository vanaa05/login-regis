<?php
require "config/koneksi.php";
session_start();

// Jika sudah login
if (isset($_SESSION["role"])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if (isset($_POST["login"])) {

    $roleInput = $_POST["role"];   // warga / admin
    $nik       = $_POST["nik"];
    $password  = $_POST["password"];

    // Mapping role form ke role di tabel user
    $dbRole = ($roleInput === "warga") ? "user" : "admin";

    // Cek ke tabel user
    $query = "
        SELECT * FROM user
        WHERE NIK='$nik'
        AND pass='$password'
        AND role='$dbRole'
        LIMIT 1
    ";

    $result = mysqli_query($koneksi, $query);

    if ($dataUser = mysqli_fetch_assoc($result)) {

        // Ambil nama di penduduk
        $qPenduduk = mysqli_query($koneksi, "SELECT nama FROM penduduk WHERE NIK='$nik' LIMIT 1");
        $dataPenduduk = mysqli_fetch_assoc($qPenduduk);

        $_SESSION["nik"]  = $dataUser["NIK"];
        $_SESSION["nama"] = $dataPenduduk["nama"] ?? "Pengguna";
        $_SESSION["role"] = $roleInput;

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "NIK atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | PopuLink</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="brand">
        <img src="assets/img/populink_logo2.png" alt="PopuLink Logo">
        <span>PopuLink</span>
    </div>

    <div class="auth-card">
        <!-- Panel Form -->
        <div class="auth-panel auth-panel--form">
            <h2>Masuk ke PopuLink</h2>
            <p class="subtitle">Kelola aktivitas dan komunitas warga dalam satu platform.</p>

            <div class="role-tabs">
                <button id="wargaTab" class="active" type="button" onclick="setRole('warga')">Warga</button>
                <button id="adminTab" type="button" onclick="setRole('admin')">Admin</button>
            </div>

            <?php if($error): ?>
                <div class="error"><?= $error ?></div>
            <?php endif; ?>

            <form method="post">
                <input type="hidden" name="role" id="role" value="warga">

                <label>NIK</label>
                <input type="text" name="nik" placeholder="Masukkan NIK Anda" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>

                <button type="submit" name="login" id="submitBtn" class="btn-primary">
                    Login sebagai Warga
                </button>
            </form>

            <p class="helper">
                Belum punya akun? <a href="register.php">Daftar sekarang</a>
            </p>
        </div>

        <!-- Panel Accent -->
        <div class="auth-panel auth-panel--accent">
            <div class="accent-inner">
                <div class="accent-title">Halo, Warga!</div>
                <div class="accent-text">
                    Belum tergabung di PopuLink? Buat akunmu dan mulai terhubung
                    dengan komunitas warga di lingkunganmu.
                </div>
                <a href="register.php" class="accent-btn">Buat Akun Baru</a>
            </div>
        </div>
    </div>
</div>

<script>
    function setRole(role) {
        document.getElementById('role').value = role;
        document.getElementById('wargaTab').classList.remove('active');
        document.getElementById('adminTab').classList.remove('active');
        document.getElementById(role + 'Tab').classList.add('active');

        document.getElementById('submitBtn').innerText =
            "Login sebagai " + role.charAt(0).toUpperCase() + role.slice(1);
    }
</script>
</body>
</html>