<?php
// Membuat tabel jika belum ada, dan akun admin awal jika tabel users masih kosong.
function init_schema($conn) {
    mysqli_report(MYSQLI_REPORT_OFF);
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(150) NOT NULL,
        email VARCHAR(150) NULL,
        username VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(30) NOT NULL DEFAULT 'Viewer',
        status VARCHAR(20) NOT NULL DEFAULT 'pending',
        nip VARCHAR(50) NULL,
        jabatan VARCHAR(100) NULL,
        reject_reason TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS data_pertanian (
        id VARCHAR(50) PRIMARY KEY,
        category VARCHAR(30) NOT NULL,
        nama_data VARCHAR(255),
        subkategori VARCHAR(150),
        jenis VARCHAR(150),
        tahun VARCHAR(10),
        kabupaten VARCHAR(100),
        kecamatan VARCHAR(100),
        desa VARCHAR(100),
        luas_lahan DECIMAL(14,2) DEFAULT 0,
        kondisi VARCHAR(100),
        status VARCHAR(50) DEFAULT 'Aktif',
        keterangan TEXT,
        detail_tambahan LONGTEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS lampiran_data (
        id INT AUTO_INCREMENT PRIMARY KEY,
        data_id VARCHAR(50) NOT NULL,
        tipe_file VARCHAR(20) NOT NULL,
        nama_file VARCHAR(255),
        file_path VARCHAR(500),
        FOREIGN KEY (data_id) REFERENCES data_pertanian(id) ON DELETE CASCADE
    )");

    $adminPass = getenv("ADMIN_PASSWORD");
    if ($adminPass) {
        $r = mysqli_query($conn, "SELECT COUNT(*) c FROM users");
        if ($r && (int)mysqli_fetch_assoc($r)['c'] === 0) {
            $hash = mysqli_real_escape_string($conn, password_hash($adminPass, PASSWORD_DEFAULT));
            mysqli_query($conn, "INSERT INTO users (nama, email, username, password, role, status)
                VALUES ('Administrator', 'admin@localhost', 'admin', '$hash', 'Administrator', 'aktif')");
        }
    }
}
