<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
require_once 'includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kelas = $_POST['kelas'] ?? '';
    $judul = $_POST['judul'] ?? '';
    $konten = $_POST['konten'] ?? '';
    $tingkat = $_POST['tingkat'] ?? 'mudah';
    if ($kelas && $judul && $konten && $tingkat) {
        $pdfPath = null;
        if (!empty($_FILES['pdf_materi']['name'])) {
            $uploadDir = __DIR__ . '/uploads';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $tmp = $_FILES['pdf_materi']['tmp_name'];
            $name = basename($_FILES['pdf_materi']['name']);
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if ($ext === 'pdf' && $_FILES['pdf_materi']['size'] <= 10 * 1024 * 1024) {
                $safeName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $name);
                $finalName = time() . '_' . $safeName;
                $destPath = $uploadDir . '/' . $finalName;
                if (move_uploaded_file($tmp, $destPath)) {
                    $pdfPath = 'uploads/' . $finalName;
                }
            }
        }

        if ($pdfPath) {
            $stmt = $conn->prepare('INSERT INTO materi (kelas, judul, konten, tingkat, pdf_path) VALUES (?, ?, ?, ?, ?)');
            if ($stmt) {
                $stmt->bind_param('sssss', $kelas, $judul, $konten, $tingkat, $pdfPath);
                $stmt->execute();
            } else {
                // Jika kolom pdf_path belum ada, fallback simpan tanpa PDF
                $stmt = $conn->prepare('INSERT INTO materi (kelas, judul, konten, tingkat) VALUES (?, ?, ?, ?)');
                if ($stmt) {
                    $stmt->bind_param('ssss', $kelas, $judul, $konten, $tingkat);
                    $stmt->execute();
                }
            }
        } else {
            $stmt = $conn->prepare('INSERT INTO materi (kelas, judul, konten, tingkat) VALUES (?, ?, ?, ?)');
            if ($stmt) {
                $stmt->bind_param('ssss', $kelas, $judul, $konten, $tingkat);
                $stmt->execute();
            }
        }
    }
    header('Location: admin_materi.php');
    exit();
}
?> 