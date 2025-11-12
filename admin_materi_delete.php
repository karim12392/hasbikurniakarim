<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
require_once 'includes/db.php';
$id = $_GET['id'] ?? '';
if ($id) {
    $stmt = $conn->prepare('DELETE FROM materi WHERE id=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: admin_materi.php');
exit();
?> 