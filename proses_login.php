<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, strtolower(trim($_POST['username'] ?? '')));
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo "<script>alert('Username dan password wajib diisi.'); window.location.href='login.html';</script>";
        exit;
    }

    // Ambil data akun langsung dari tabel database MySQL
    $query = mysqli_query($conn, "SELECT * FROM users WHERE LOWER(TRIM(username)) = '$username' LIMIT 1");

    if ($query && mysqli_num_rows($query) === 1) {
        $user = mysqli_fetch_assoc($query);
        $statusAkun = strtolower(trim($user['status'] ?? 'pending'));

        // 1. CEK STATUS PENDING DARI DATABASE
        if ($statusAkun === 'pending') {
            echo "<script>
                alert('Pendaftaran Anda sedang diproses dan menunggu persetujuan (ACC) dari Administrator kantor.');
                window.location.href = 'login.html';
            </script>";
            exit;
        }

        // 2. CEK STATUS DITOLAK
        if ($statusAkun === 'ditolak') {
            $alasan = !empty($user['reject_reason']) ? "\\nAlasan: " . addslashes($user['reject_reason']) : "";
            echo "<script>
                alert('Pendaftaran akun Anda ditolak oleh Administrator.' + '$alasan');
                window.location.href = 'login.html';
            </script>";
            exit;
        }

        // 3. CEK STATUS NONAKTIF
        if ($statusAkun !== 'aktif') {
            echo "<script>
                alert('Akun Anda saat ini dinonaktifkan. Silakan hubungi Administrator.');
                window.location.href = 'login.html';
            </script>";
            exit;
        }

        // 4. VERIFIKASI KATA SANDI
        if (password_verify($password, $user['password']) || $password === $user['password']) {
            $sessionData = [
                'id'       => (string)$user['id'],
                'nama'     => $user['nama'],
                'username' => $user['username'],
                'role'     => $user['role']
            ];

            $_SESSION['loginSession'] = $sessionData;
            $sessionJson = json_encode($sessionData);

            echo "<!DOCTYPE html>
            <html>
            <head><meta charset='UTF-8'></head>
            <body>
            <script>
                // Simpan format JSON bersih langsung ke sesi browser
                localStorage.setItem('loginSession', " . json_encode($sessionJson) . ");
                sessionStorage.setItem('loginSession', " . json_encode($sessionJson) . ");
                window.location.href = 'dash.html';
            </script>
            </body>
            </html>";
            exit;
        } else {
            echo "<script>alert('Password yang Anda masukkan salah!'); window.location.href='login.html';</script>";
            exit;
        }
    }

    echo "<script>alert('Username tidak ditemukan di database sistem!'); window.location.href='login.html';</script>";
    exit;
} else {
    header("Location: login.html");
    exit;
}
?>