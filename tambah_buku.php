<?php
require_once '../config/koneksi.php';
/** @var mysqli $conn */

// Proteksi halaman: wajib login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit;
}


// Ambil data kategori untuk dropdown
$result_kat = $conn->query("SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kategori  = (int)$_POST['id_kategori'];
    $judul        = trim($_POST['judul']);
    $penulis      = trim($_POST['penulis']);
    $tahun_terbit = (int)$_POST['tahun_terbit'];
    $stok         = (int)$_POST['stok'];
    $nama_sampul  = "default.jpg";

    if (empty($judul) || empty($penulis) || empty($tahun_terbit)) {
        $error = "Judul, penulis, dan tahun terbit wajib diisi!";
    } else {
        // Cek apakah user mengunggah gambar sampul
        if (isset($_FILES['sampul']) && $_FILES['sampul']['error'] === UPLOAD_ERR_OK) {
            $file_name = $_FILES['sampul']['name'];
            $file_size = $_FILES['sampul']['size'];
            $file_tmp  = $_FILES['sampul']['tmp_name'];

            $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];
            $ekstensi       = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (!in_array($ekstensi, $ekstensi_valid)) {
                $error = "Format gambar tidak valid! Gunakan JPG, JPEG, PNG, atau WEBP.";
            } elseif ($file_size > 2 * 1024 * 1024) { // Maksimal 2MB
                $error = "Ukuran gambar terlalu besar! Maksimal 2MB.";
            } else {
                // Buat nama file unik supaya tidak bentrok
                $nama_sampul = uniqid('buku_') . '.' . $ekstensi;
                $tujuan      = '../assets/uploads/' . $nama_sampul;

                if (!move_uploaded_file($file_tmp, $tujuan)) {
                    $error = "Gagal mengunggah gambar sampul.";
                }
            }
        }

        // Jika tidak ada error, simpan ke database (Prepared Statement)
        if ($error === "") {
            $stmt = $conn->prepare("INSERT INTO buku (id_kategori, judul, penulis, tahun_terbit, stok, sampul) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issiis", $id_kategori, $judul, $penulis, $tahun_terbit, $stok, $nama_sampul);

            if ($stmt->execute()) {
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Gagal menyimpan data buku.";
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - Perpustakaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Perpustakaan Sederhana</h1>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="tambah_buku.php">Tambah Buku</a>
            <a href="kategori.php">Kategori</a>
            <a href="peminjaman.php">Peminjaman</a>
            <a href="../auth/logout.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
        </nav>
    </header>

    <main>
        <section class="form-card">
            <h2>Tambah Buku Baru</h2>

            <?php if ($error): ?>
                <p class="alert alert-error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="judul">Judul Buku</label>
                    <input type="text" id="judul" name="judul" required>
                </div>

                <div class="form-group">
                    <label for="penulis">Penulis</label>
                    <input type="text" id="penulis" name="penulis" required>
                </div>

                <div class="form-group">
                    <label for="id_kategori">Kategori</label>
                    <select id="id_kategori" name="id_kategori" required>
                        <?php while ($kat = $result_kat->fetch_assoc()): ?>
                            <option value="<?= $kat['id_kategori'] ?>">
                                <?= htmlspecialchars($kat['nama_kategori']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit</label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit" min="1900" max="2099" value="2026" required>
                </div>

                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input type="number" id="stok" name="stok" min="0" value="1" required>
                </div>

                <div class="form-group">
                    <label for="sampul">Sampul Buku (JPG/PNG/WEBP, maks 2MB)</label>
                    <input type="file" id="sampul" name="sampul" accept="image/*">
                </div>

                <button type="submit" class="btn">Simpan Buku</button>
                <a href="dashboard.php" class="btn btn-secondary">Batal</a>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Mifzal Adzam (2511102441218) - Pemrograman Web Dasar</p>
    </footer>
</body>
</html>
