<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
require_once 'includes/db.php';

$id = $_GET['id'] ?? '';
if ($id) {
    // Cek apakah user yang akan dihapus adalah admin yang sedang login
    if ($id == $_SESSION['admin_id']) {
        $_SESSION['admin_error'] = 'Tidak dapat menghapus akun admin yang sedang login!';
    } else {
        // Cek apakah user ada
        $stmt = $conn->prepare('SELECT id FROM users WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Hapus user
            $stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
            $stmt->bind_param('i', $id);
            
            if ($stmt->execute()) {
                $_SESSION['admin_success'] = 'User berhasil dihapus!';
            } else {
                $_SESSION['admin_error'] = 'Gagal menghapus user!';
            }
        } else {
            $_SESSION['admin_error'] = 'User tidak ditemukan!';
        }
    }
} else {
    $_SESSION['admin_error'] = 'ID user tidak valid!';
}

header('Location: admin_users.php');
exit();
?> 