<?php
require_once '../config/koneksi.php';
/** @var mysqli $conn */

// Proteksi halaman: wajib login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil parameter pencarian dan filter kategori
$search   = isset($_GET['search']) ? trim($_GET['search']) : '';
$kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';

// Ambil semua data kategori untuk dropdown filter
$result_kat = $conn->query("SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");

// Query data buku dengan relasi kategori (Prepared Statement)
$sql = "SELECT b.id_buku, b.judul, b.penulis, b.tahun_terbit, b.stok, b.sampul, k.nama_kategori
        FROM buku b
        JOIN kategori k ON b.id_kategori = k.id_kategori
        WHERE 1=1";

$params = [];
$types  = "";

if ($search !== '') {
    $sql .= " AND (b.judul LIKE ? OR b.penulis LIKE ?)";
    $like_search = "%" . $search . "%";
    $params[] = $like_search;
    $params[] = $like_search;
    $types .= "ss";
}

if ($kategori !== '') {
    $sql .= " AND b.id_kategori = ?";
    $params[] = (int)$kategori;
    $types .= "i";
}

$sql .= " ORDER BY b.id_buku DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result_buku = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Perpustakaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Perpustakaan Sederhana</h1>
        <nav>
            <a href="dashboard.php">Dashboard</a>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="tambah_buku.php">Tambah Buku</a>
            <a href="kategori.php">Kategori</a>
        <?php endif; ?>
            <a href="peminjaman.php">Peminjaman</a>
            <a href="../auth/logout.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
        </nav>
    </header>

    <main>
        <section class="dashboard-header">
            <h2>Selamat datang, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>!</h2>
            <p>Role: <strong><?= htmlspecialchars($_SESSION['role']) ?></strong></p>
        </section>

        <section class="toolbar">
            <form method="GET" action="" class="search-form">
                <input type="text" name="search" placeholder="Cari judul atau penulis..." value="<?= htmlspecialchars($search) ?>">
                <select name="kategori">
                    <option value="">-- Semua Kategori --</option>
                    <?php while ($kat = $result_kat->fetch_assoc()): ?>
                        <option value="<?= $kat['id_kategori'] ?>" <?= ($kategori == $kat['id_kategori']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($kat['nama_kategori']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" class="btn">Cari</button>
                <a href="dashboard.php" class="btn btn-secondary">Reset</a>
            </form>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="tambah_buku.php" class="btn">+ Tambah Buku</a>
        <?php endif; ?>

        </section>

        <section class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Sampul</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <th>Aksi</th>
                    <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result_buku->num_rows > 0): ?>
                        <?php $no = 1; while ($buku = $result_buku->fetch_assoc()): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <img src="../assets/uploads/<?= htmlspecialchars($buku['sampul']) ?>"
                                         alt="<?= htmlspecialchars($buku['judul']) ?>"
                                         class="thumb-img">
                                </td>
                                <td><?= htmlspecialchars($buku['judul']) ?></td>
                                <td><?= htmlspecialchars($buku['penulis']) ?></td>
                                <td><?= htmlspecialchars($buku['nama_kategori']) ?></td>
                                <td><?= htmlspecialchars($buku['tahun_terbit']) ?></td>
                                <td><?= htmlspecialchars($buku['stok']) ?></td>
                                <td>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                <td>
                                    <a href="edit_buku.php?id=<?= $buku['id_buku'] ?>" class="btn btn-small">Edit</a>
                                    <a href="hapus_buku.php?id=<?= $buku['id_buku'] ?>"
                                        class="btn btn-small btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                                </td>
                            <?php endif; ?>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align: center;">Belum ada data buku.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Mifzal Adzam (2511102441218) - Pemrograman Web Dasar</p>
    </footer>
</body>
</html>
