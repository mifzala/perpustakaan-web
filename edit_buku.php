<?php
require_once '../config/koneksi.php';
/** @var mysqli $conn */

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id_buku = (int)$_GET['id'];

// Ambil data buku yang akan diedit
$stmt = $conn->prepare("SELECT * FROM buku WHERE id_buku = ?");
$stmt->bind_param("i", $id_buku);
$stmt->execute();
$result = $stmt->get_result();
$buku = $result->fetch_assoc();
$stmt->close();

if (!$buku) {
    header("Location: dashboard.php");
    exit;
}

// Ambil daftar kategori
$result_kat = $conn->query("SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kategori  = (int)$_POST['id_kategori'];
    $judul        = trim($_POST['judul']);
    $penulis      = trim($_POST['penulis']);
    $tahun_terbit = (int)$_POST['tahun_terbit'];
    $stok         = (int)$_POST['stok'];
    $nama_sampul  = $buku['sampul'];

    if (empty($judul) || empty($penulis) || empty($tahun_terbit)) {
        $error = "Judul, penulis, dan tahun terbit wajib diisi!";
    } else {
        // Jika upload gambar sampul baru
        if (isset($_FILES['sampul']) && $_FILES['sampul']['error'] === UPLOAD_ERR_OK) {
            $file_name = $_FILES['sampul']['name'];
            $file_size = $_FILES['sampul']['size'];
            $file_tmp  = $_FILES['sampul']['tmp_name'];

            $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];
            $ekstensi       = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (!in_array($ekstensi, $ekstensi_valid)) {
                $error = "Format gambar tidak valid! Gunakan JPG, JPEG, PNG, atau WEBP.";
            } elseif ($file_size > 2 * 1024 * 1024) {
                $error = "Ukuran gambar maksimal 2MB.";
            } else {
                $nama_baru = uniqid('buku_') . '.' . $ekstensi;
                $tujuan    = '../assets/uploads/' . $nama_baru;

                if (move_uploaded_file($file_tmp, $tujuan)) {
                    // Hapus sampul lama jika bukan default.jpg
                    if ($buku['sampul'] !== 'default.jpg' && file_exists('../assets/uploads/' . $buku['sampul'])) {
                        unlink('../assets/uploads/' . $buku['sampul']);
                    }
                    $nama_sampul = $nama_baru;
                } else {
                    $error = "Gagal mengunggah gambar sampul baru.";
                }
            }
        }

        if ($error === "") {
            $stmt_upd = $conn->prepare("UPDATE buku SET id_kategori=?, judul=?, penulis=?, tahun_terbit=?, stok=?, sampul=? WHERE id_buku=?");
            $stmt_upd->bind_param("issiisi", $id_kategori, $judul, $penulis, $tahun_terbit, $stok, $nama_sampul, $id_buku);

            if ($stmt_upd->execute()) {
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Gagal memperbarui data buku.";
            }
            $stmt_upd->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Perpustakaan</title>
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
            <h2>Edit Buku</h2>

            <?php if ($error): ?>
                <p class="alert alert-error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="judul">Judul Buku</label>
                    <input type="text" id="judul" name="judul" value="<?= htmlspecialchars($buku['judul']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="penulis">Penulis</label>
                    <input type="text" id="penulis" name="penulis" value="<?= htmlspecialchars($buku['penulis']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="id_kategori">Kategori</label>
                    <select id="id_kategori" name="id_kategori" required>
                        <?php while ($kat = $result_kat->fetch_assoc()): ?>
                            <option value="<?= $kat['id_kategori'] ?>" <?= ($kat['id_kategori'] == $buku['id_kategori']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($kat['nama_kategori']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit</label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit" min="1900" max="2099" value="<?= htmlspecialchars($buku['tahun_terbit']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input type="number" id="stok" name="stok" min="0" value="<?= htmlspecialchars($buku['stok']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="sampul">Ganti Sampul (kosongkan jika tidak diubah)</label>
                    <input type="file" id="sampul" name="sampul" accept="image/*">
                    <p style="font-size: 0.85rem; margin-top: 0.4rem;">Sampul saat ini: <?= htmlspecialchars($buku['sampul']) ?></p>
                </div>

                <button type="submit" class="btn">Update Buku</button>
                <a href="dashboard.php" class="btn btn-secondary">Batal</a>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Mifzal Adzam (2511102441218) - Pemrograman Web Dasar</p>
    </footer>
</body>
</html>
