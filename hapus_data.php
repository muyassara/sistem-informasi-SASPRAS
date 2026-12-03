<?php
include 'koneksi.php';

header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Ambil path file lampiran fisik (foto/dokumen) agar ikut terhapus dari folder uploads
    $queryLampiran = mysqli_query($conn, "SELECT file_path FROM lampiran_data WHERE data_id = '$id'");
    while ($file = mysqli_fetch_assoc($queryLampiran)) {
        if (!empty($file['file_path']) && file_exists($file['file_path'])) {
            unlink($file['file_path']); // Hapus file fisik dari harddisk
        }
    }

    // 2. Hapus data utama dari tabel MySQL (lampiran_data otomatis terhapus karena ON DELETE CASCADE)
    $queryHapus = mysqli_query($conn, "DELETE FROM data_pertanian WHERE id = '$id'");

    if ($queryHapus) {
        echo json_encode(['status' => 'success', 'message' => 'Data dan file lampiran berhasil dihapus permanen.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data: ' . mysqli_error($conn)]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'ID data tidak ditemukan.']);
}
?>