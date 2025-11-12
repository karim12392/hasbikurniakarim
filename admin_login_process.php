<?php
session_start();
require_once 'includes/db.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ? AND role = 'admin'");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_username'] = $row['username'];
            header('Location: admin_dashboard.php');
            exit();
        }
    }
    $error = 'Username atau password admin salah!';
    $_SESSION['admin_login_error'] = $error;
    header('Location: admin_login.php');
    exit();
}
?> 