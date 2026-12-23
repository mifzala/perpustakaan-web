<?php
require_once '../config/koneksi.php';
/** @var mysqli $conn */

// Proteksi halaman: wajib login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id_buku = (int)$_GET['id'];

    // Ambil nama file sampul sebelum data dihapus
    $stmt_cek = $conn->prepare("SELECT sampul FROM buku WHERE id_buku = ?");
    $stmt_cek->bind_param("i", $id_buku);
    $stmt_cek->execute();
    $result = $stmt_cek->get_result();

    if ($buku = $result->fetch_assoc()) {
        // Hapus file gambar jika bukan default.jpg
        if ($buku['sampul'] !== 'default.jpg') {
            $file_path = '../assets/uploads/' . $buku['sampul'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }

        // Hapus data dari database (Prepared Statement)
        $stmt_del = $conn->prepare("DELETE FROM buku WHERE id_buku = ?");
        $stmt_del->bind_param("i", $id_buku);
        $stmt_del->execute();
        $stmt_del->close();
    }
    $stmt_cek->close();
}

header("Location: dashboard.php");
exit;
?>
