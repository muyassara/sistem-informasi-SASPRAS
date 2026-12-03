<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');
include 'koneksi.php';

if (!$conn) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Koneksi database gagal: ' . mysqli_connect_error()
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama            = mysqli_real_escape_string($conn, trim($_POST['nama'] ?? ''));
    $email           = mysqli_real_escape_string($conn, strtolower(trim($_POST['email'] ?? '')));
    $username        = mysqli_real_escape_string($conn, strtolower(trim($_POST['username'] ?? '')));
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    if (empty($nama) || empty($email) || empty($username) || empty($password)) {
        echo json_encode(['status' => 'error', 'message' => 'Semua kolom wajib diisi.']);
        exit;
    }

    if (strlen($username) < 3) {
        echo json_encode(['status' => 'error', 'message' => 'Username minimal 3 karakter.']);
        exit;
    }

    if (strlen($password) < 6) {
        echo json_encode(['status' => 'error', 'message' => 'Password minimal 6 karakter.']);
        exit;
    }

    if ($password !== $confirmPassword) {
        echo json_encode(['status' => 'error', 'message' => 'Konfirmasi password tidak cocok.']);
        exit;
    }

    // Cek apakah username atau email sudah pernah terdaftar
    $check = mysqli_query($conn, "SELECT id FROM users WHERE LOWER(username) = '$username' OR LOWER(email) = '$email' LIMIT 1");
    if ($check && mysqli_num_rows($check) > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Username atau Email sudah terdaftar. Gunakan yang lain.']);
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // INSERT data pendaftar baru dengan status pending
    $sql = "INSERT INTO users (nama, email, username, password, role, status) 
            VALUES ('$nama', '$email', '$username', '$hashedPassword', 'Viewer', 'pending')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Pendaftaran berhasil diajukan!'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal simpan ke database: ' . mysqli_error($conn)
        ]);
    }
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Metode request tidak sah.']);
exit;