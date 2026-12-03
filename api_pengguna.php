<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
include 'koneksi.php';

$action = $_GET['action'] ?? ($_POST['action'] ?? '');

// 1. GET ALL USERS (Menggunakan SELECT * agar tidak error jika kolom tertentu belum ada)
if ($action === 'get_users') {
    $result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
    $users = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            // Deteksi kolom tanggal fleksibel
            $createdAt = $row['created_at'] ?? ($row['createdAt'] ?? date('Y-m-d H:i:s'));

            $users[] = [
                'id'           => $row['id'],
                'nama'         => $row['nama'] ?? '-',
                'email'        => $row['email'] ?? '-',
                'username'     => $row['username'] ?? '-',
                'role'         => $row['role'] ?? 'Viewer',
                'status'       => strtolower(trim($row['status'] ?? 'pending')),
                'nip'          => $row['nip'] ?? '-',
                'jabatan'      => $row['jabatan'] ?? '-',
                'rejectReason' => $row['reject_reason'] ?? '',
                'createdAt'    => $createdAt
            ];
        }
    }
    echo json_encode(['status' => 'success', 'data' => $users]);
    exit;
}

// 2. APPROVE USER
if ($action === 'approve') {
    $id = mysqli_real_escape_string($conn, $_POST['id'] ?? '');
    $role = mysqli_real_escape_string($conn, $_POST['role'] ?? 'Operator');

    $update = mysqli_query($conn, "UPDATE users SET status = 'aktif', role = '$role' WHERE id = '$id'");
    if ($update) {
        echo json_encode(['status' => 'success', 'message' => "Pendaftaran disetujui. Akun sekarang aktif sebagai $role."]);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    exit;
}

// 3. REJECT USER
if ($action === 'reject') {
    $id = mysqli_real_escape_string($conn, $_POST['id'] ?? '');
    $reason = mysqli_real_escape_string($conn, $_POST['reason'] ?? '');

    // Coba update reject_reason jika kolomnya ada
    $update = mysqli_query($conn, "UPDATE users SET status = 'ditolak', reject_reason = '$reason' WHERE id = '$id'");
    if (!$update) {
        // Fallback jika kolom reject_reason belum ada di tabel users
        $update = mysqli_query($conn, "UPDATE users SET status = 'ditolak' WHERE id = '$id'");
    }

    if ($update) {
        echo json_encode(['status' => 'success', 'message' => 'Pendaftaran telah ditolak.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    exit;
}

// 4. TOGGLE STATUS (AKTIF / NONAKTIF)
if ($action === 'toggle_status') {
    $id = mysqli_real_escape_string($conn, $_POST['id'] ?? '');
    $status = mysqli_real_escape_string($conn, $_POST['status'] ?? '');

    $update = mysqli_query($conn, "UPDATE users SET status = '$status' WHERE id = '$id'");
    if ($update) {
        echo json_encode(['status' => 'success', 'message' => "Status akun berhasil diubah menjadi $status."]);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    exit;
}

// 5. DELETE USER
if ($action === 'delete') {
    $id = mysqli_real_escape_string($conn, $_POST['id'] ?? '');
    $delete = mysqli_query($conn, "DELETE FROM users WHERE id = '$id'");
    if ($delete) {
        echo json_encode(['status' => 'success', 'message' => 'Pengguna berhasil dihapus dari database.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    exit;
}

// 6. SAVE (ADD / EDIT)
if ($action === 'save') {
    $id       = mysqli_real_escape_string($conn, $_POST['id'] ?? '');
    $nama     = mysqli_real_escape_string($conn, trim($_POST['nama'] ?? ''));
    $username = mysqli_real_escape_string($conn, strtolower(trim($_POST['username'] ?? '')));
    $role     = mysqli_real_escape_string($conn, $_POST['role'] ?? 'Operator');
    $status   = mysqli_real_escape_string($conn, $_POST['status'] ?? 'aktif');
    $password = $_POST['password'] ?? '';

    if (empty($nama) || empty($username)) {
        echo json_encode(['status' => 'error', 'message' => 'Nama dan Username wajib diisi.']);
        exit;
    }

    $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username' AND id != '$id'");
    if (mysqli_num_rows($check) > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Username tersebut sudah digunakan.']);
        exit;
    }

    if (empty($id)) {
        if (empty($password)) {
            echo json_encode(['status' => 'error', 'message' => 'Password wajib diisi untuk pengguna baru.']);
            exit;
        }
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (nama, username, password, role, status) VALUES ('$nama', '$username', '$hashed', '$role', '$status')";
    } else {
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET nama='$nama', username='$username', password='$hashed', role='$role', status='$status' WHERE id='$id'";
        } else {
            $sql = "UPDATE users SET nama='$nama', username='$username', role='$role', status='$status' WHERE id='$id'";
        }
    }

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Data pengguna berhasil disimpan.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    exit;
}

// 7. RESET PASSWORD
if ($action === 'reset_password') {
    $id = mysqli_real_escape_string($conn, $_POST['id'] ?? '');
    $password = $_POST['password'] ?? '';

    if (strlen($password) < 6) {
        echo json_encode(['status' => 'error', 'message' => 'Password minimal 6 karakter.']);
        exit;
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $update = mysqli_query($conn, "UPDATE users SET password = '$hashed' WHERE id = '$id'");
    if ($update) {
        echo json_encode(['status' => 'success', 'message' => 'Password berhasil direset.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Aksi tidak valid.']);