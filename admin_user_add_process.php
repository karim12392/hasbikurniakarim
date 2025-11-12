<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';
    
    if ($username && $email && $password && $role) {
        // Cek apakah username sudah digunakan
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $_SESSION['admin_error'] = 'Username sudah digunakan!';
            header('Location: admin_user_add.php');
            exit();
        }
        
        // Cek apakah email sudah digunakan
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $_SESSION['admin_error'] = 'Email sudah digunakan!';
            header('Location: admin_user_add.php');
            exit();
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert user baru
        $stmt = $conn->prepare('INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $username, $email, $hashed_password, $role);
        
        if ($stmt->execute()) {
            $_SESSION['admin_success'] = 'User berhasil ditambahkan!';
        } else {
            $_SESSION['admin_error'] = 'Gagal menambahkan user!';
        }
    } else {
        $_SESSION['admin_error'] = 'Data tidak lengkap!';
    }
}

header('Location: admin_users.php');
exit();
?> 