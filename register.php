<?php
require_once '../config/koneksi.php';
/** @var mysqli $conn */

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['id_user'])) {
    header("Location: ../pages/dashboard.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username     = trim($_POST['username']);
    $password     = $_POST['password'];
    $role         = $_POST['role']; // 'admin' atau 'anggota'

    if (empty($nama_lengkap) || empty($username) || empty($password)) {
        $error = "Semua kolom wajib diisi!";
    } else {
        // Cek apakah username sudah dipakai (Prepared Statement)
        $stmt_cek = $conn->prepare("SELECT id_user FROM users WHERE username = ?");
        $stmt_cek->bind_param("s", $username);
        $stmt_cek->execute();
        $stmt_cek->store_result();

        if ($stmt_cek->num_rows > 0) {
            $error = "Username sudah terdaftar, silakan pilih username lain.";
        } else {
            // Enkripsi password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Simpan ke database (Prepared Statement)
            $stmt_insert = $conn->prepare("INSERT INTO users (nama_lengkap, username, password, role) VALUES (?, ?, ?, ?)");
            $stmt_insert->bind_param("ssss", $nama_lengkap, $username, $hashed_password, $role);

            if ($stmt_insert->execute()) {
                $success = "Registrasi berhasil! Silakan <a href='login.php'>login di sini</a>.";
            } else {
                $error = "Terjadi kesalahan saat mendaftar.";
            }
            $stmt_insert->close();
        }
        $stmt_cek->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Perpustakaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Perpustakaan Sederhana</h1>
        <nav>
            <a href="../index.php">Beranda</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>
    </header>

    <main>
        <section class="form-card">
            <h2>Daftar Akun Baru</h2>

            <?php if ($error): ?>
                <p class="alert alert-error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <?php if ($success): ?>
                <p class="alert alert-success"><?= $success ?></p>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" required>
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="role">Daftar Sebagai</label>
                    <select id="role" name="role">
                        <option value="anggota">Anggota</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <button type="submit" class="btn">Daftar</button>
            </form>
            <p style="margin-top: 1rem;">Sudah punya akun? <a href="login.php">Login di sini</a></p>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Mifzal Adzam (2511102441218) - Pemrograman Web Dasar</p>
    </footer>
</body>
</html>
