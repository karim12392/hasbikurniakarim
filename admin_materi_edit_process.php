<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
require_once 'includes/db.php';
$id = $_GET['id'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
    $kelas = $_POST['kelas'] ?? '';
    $judul = $_POST['judul'] ?? '';
    $konten = $_POST['konten'] ?? '';
    $tingkat = $_POST['tingkat'] ?? 'mudah';
    if ($kelas && $judul && $konten && $tingkat) {
        // Cek apakah ada upload PDF baru
        $newPdfPath = null;
        if (!empty($_FILES['pdf_materi']['name'])) {
            $uploadDir = __DIR__ . '/uploads';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $tmp = $_FILES['pdf_materi']['tmp_name'] ?? '';
            $name = basename($_FILES['pdf_materi']['name']);
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if ($ext === 'pdf' && ($_FILES['pdf_materi']['size'] ?? 0) <= 10 * 1024 * 1024) {
                $safeName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $name);
                $finalName = time() . '_' . $safeName;
                $destPath = $uploadDir . '/' . $finalName;
                if (move_uploaded_file($tmp, $destPath)) {
                    $newPdfPath = 'uploads/' . $finalName;
                }
            }
        }

        if ($newPdfPath) {
            // Hapus file lama jika ada
            $cur = $conn->prepare('SELECT pdf_path FROM materi WHERE id=?');
            $cur->bind_param('i', $id);
            $cur->execute();
            $res = $cur->get_result();
            $row = $res->fetch_assoc();
            if (!empty($row['pdf_path'])) {
                $oldAbs = __DIR__ . '/' . $row['pdf_path'];
                if (is_file($oldAbs)) {@unlink($oldAbs);}    
            }
            // Update semua field termasuk pdf_path
            $stmt = $conn->prepare('UPDATE materi SET kelas=?, judul=?, konten=?, tingkat=?, pdf_path=? WHERE id=?');
            $stmt->bind_param('sssssi', $kelas, $judul, $konten, $tingkat, $newPdfPath, $id);
            $stmt->execute();
        } else {
            // Update tanpa mengubah pdf_path
            $stmt = $conn->prepare('UPDATE materi SET kelas=?, judul=?, konten=?, tingkat=? WHERE id=?');
            $stmt->bind_param('ssssi', $kelas, $judul, $konten, $tingkat, $id);
            $stmt->execute();
        }
    }
    header('Location: admin_materi.php');
    exit();
}
?> 