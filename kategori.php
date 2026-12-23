<?php
require_once '../config/koneksi.php';
/** @var mysqli $conn */

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$pesan = "";

// Tambah kategori
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $nama_kategori = trim($_POST['nama_kategori']);
    if ($nama_kategori !== "") {
        $stmt = $conn->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)");
        $stmt->bind_param("s", $nama_kategori);
        $stmt->execute();
        $stmt->close();
        $pesan = "Kategori berhasil ditambahkan.";
    }
}

// Hapus kategori
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM kategori WHERE id_kategori = ?");
    $stmt->bind_param("i", $id_hapus);
    $stmt->execute();
    $stmt->close();
    header("Location: kategori.php");
    exit;
}

$result_kat = $conn->query("SELECT * FROM kategori ORDER BY id_kategori DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Perpustakaan</title>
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
        <section class="form-card" style="max-width: 600px;">
            <h2>Kelola Kategori Buku</h2>

            <?php if ($pesan): ?>
                <p class="alert alert-success"><?= htmlspecialchars($pesan) ?></p>
            <?php endif; ?>

            <form action="" method="POST" style="display: flex; gap: 0.5rem; margin-bottom: 1.5rem;">
                <input type="text" name="nama_kategori" placeholder="Nama kategori baru..." required style="flex: 1; padding: 0.5rem;">
                <button type="submit" name="tambah" class="btn">Tambah</button>
            </form>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($kat = $result_kat->fetch_assoc()): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($kat['nama_kategori']) ?></td>
                                <td>
                                    <a href="kategori.php?hapus=<?= $kat['id_kategori'] ?>"
                                       class="btn btn-small btn-danger"
                                       onclick="return confirm('Hapus kategori ini? Buku di kategori ini juga akan terhapus.')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Mifzal Adzam (2511102441218) - Pemrograman Web Dasar</p>
    </footer>
</body>
</html>
