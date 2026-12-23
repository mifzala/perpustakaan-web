<?php
require_once '../config/koneksi.php';
/** @var mysqli $conn */

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$pesan = "";

// Catat peminjaman baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pinjam'])) {
    $id_user        = $_SESSION['id_user'];
    $id_buku        = (int)$_POST['id_buku'];
    $tanggal_pinjam = date('Y-m-d');

    $stmt = $conn->prepare("INSERT INTO peminjaman (id_user, id_buku, tanggal_pinjam, status) VALUES (?, ?, ?, 'Dipinjam')");
    $stmt->bind_param("iis", $id_user, $id_buku, $tanggal_pinjam);
    if ($stmt->execute()) {
        $pesan = "Peminjaman berhasil dicatat.";
    }
    $stmt->close();
}

// Tandai buku sudah dikembalikan
if (isset($_GET['kembali'])) {
    $id_pinjam       = (int)$_GET['kembali'];
    $tanggal_kembali = date('Y-m-d');

    $stmt = $conn->prepare("UPDATE peminjaman SET status = 'Dikembalikan', tanggal_kembali = ? WHERE id_pinjam = ?");
    $stmt->bind_param("si", $tanggal_kembali, $id_pinjam);
    $stmt->execute();
    $stmt->close();
    header("Location: peminjaman.php");
    exit;
}

// Ambil daftar buku untuk form pinjam
$result_buku = $conn->query("SELECT id_buku, judul FROM buku ORDER BY judul ASC");

// Ambil riwayat peminjaman (relasi 3 tabel)
$sql_pinjam = "SELECT p.id_pinjam, u.nama_lengkap, b.judul, p.tanggal_pinjam, p.tanggal_kembali, p.status
               FROM peminjaman p
               JOIN users u ON p.id_user = u.id_user
               JOIN buku b ON p.id_buku = b.id_buku
               ORDER BY p.id_pinjam DESC";
$result_pinjam = $conn->query($sql_pinjam);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman - Perpustakaan</title>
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
        <section class="form-card" style="max-width: 850px;">
            <h2>Peminjaman & Pengembalian Buku</h2>

            <?php if ($pesan): ?>
                <p class="alert alert-success"><?= htmlspecialchars($pesan) ?></p>
            <?php endif; ?>

            <form action="" method="POST" style="display: flex; gap: 0.5rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
                <select name="id_buku" required style="flex: 1; padding: 0.5rem;">
                    <option value="">-- Pilih Buku yang Dipinjam --</option>
                    <?php while ($b = $result_buku->fetch_assoc()): ?>
                        <option value="<?= $b['id_buku'] ?>"><?= htmlspecialchars($b['judul']) ?></option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" name="pinjam" class="btn">Catat Pinjam</button>
            </form>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result_pinjam->num_rows > 0): ?>
                            <?php $no = 1; while ($p = $result_pinjam->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($p['nama_lengkap']) ?></td>
                                    <td><?= htmlspecialchars($p['judul']) ?></td>
                                    <td><?= htmlspecialchars($p['tanggal_pinjam']) ?></td>
                                    <td><?= $p['tanggal_kembali'] ? htmlspecialchars($p['tanggal_kembali']) : '-' ?></td>
                                    <td><?= htmlspecialchars($p['status']) ?></td>
                                    <td>
                                        <?php if ($p['status'] === 'Dipinjam'): ?>
                                            <a href="peminjaman.php?kembali=<?= $p['id_pinjam'] ?>" class="btn btn-small">Kembalikan</a>
                                        <?php else: ?>
                                            <span>Selesai</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">Belum ada data peminjaman.</td>
                            </tr>
                        <?php endif; ?>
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
