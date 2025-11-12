<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';
    
    if ($id && $username && $email && $role) {
        // Cek apakah username sudah digunakan oleh user lain
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? AND id != ?');
        $stmt->bind_param('si', $username, $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $_SESSION['admin_error'] = 'Username sudah digunakan!';
            header('Location: admin_user_edit.php?id=' . $id);
            exit();
        }
        
        // Cek apakah email sudah digunakan oleh user lain
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        $stmt->bind_param('si', $email, $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $_SESSION['admin_error'] = 'Email sudah digunakan!';
            header('Location: admin_user_edit.php?id=' . $id);
            exit();
        }
        
        // Update user
        if (!empty($password)) {
            // Jika password diisi, update dengan password baru
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('UPDATE users SET username=?, email=?, password=?, role=? WHERE id=?');
            $stmt->bind_param('ssssi', $username, $email, $hashed_password, $role, $id);
        } else {
            // Jika password kosong, tidak update password
            $stmt = $conn->prepare('UPDATE users SET username=?, email=?, role=? WHERE id=?');
            $stmt->bind_param('sssi', $username, $email, $role, $id);
        }
        
        if ($stmt->execute()) {
            $_SESSION['admin_success'] = 'User berhasil diupdate!';
        } else {
            $_SESSION['admin_error'] = 'Gagal mengupdate user!';
        }
    } else {
        $_SESSION['admin_error'] = 'Data tidak lengkap!';
    }
}

header('Location: admin_users.php');
exit();
?> 