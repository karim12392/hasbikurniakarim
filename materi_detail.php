<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

include 'includes/db.php';

// Cek apakah ada parameter id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = "SELECT * FROM materi WHERE id = '$id'";
$result = mysqli_query($conn, $query);

// Cek apakah query berhasil dan ada data
if (!$result || mysqli_num_rows($result) == 0) {
    echo "<script>alert('Materi tidak ditemukan!'); window.location.href='dashboard.php';</script>";
    exit();
}

$materi = mysqli_fetch_assoc($result);
// Tambahkan pengecekan jika data tidak ditemukan atau konten kosong
if (!$materi || empty($materi['konten'])) {
    echo '<div style="max-width:600px;margin:40px auto;padding:30px;background:#fff;border-radius:10px;text-align:center;box-shadow:0 2px 10px rgba(0,0,0,0.08);">';
    echo '<h2>Materi tidak ditemukan atau belum memiliki konten.</h2>';
    echo '<a href="dashboard.php" style="display:inline-block;margin-top:20px;padding:10px 24px;background:#007bff;color:#fff;border-radius:6px;text-decoration:none;">Kembali ke Dashboard</a>';
    echo '</div>';
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($materi['judul']); ?> - Pembelajaran Informatika</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .materi-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }
        .materi-header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        }
        .materi-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
            line-height: 1.8;
            font-size: 16px;
            color: #333;
        }
        .back-btn {
            display: inline-block;
            padding: 12px 25px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            transition: background 0.3s ease;
        }
        .back-btn:hover {
            background: #0056b3;
            text-decoration: none;
            color: white;
        }
        .materi-title {
            font-size: 28px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 15px;
            line-height: 1.3;
        }
        .materi-meta {
            color: #666;
            font-size: 14px;
            margin-bottom: 20px;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .materi-content h1, .materi-content h2, .materi-content h3 {
            color: #007bff;
            margin-top: 25px;
            margin-bottom: 15px;
        }
        .materi-content p {
            margin-bottom: 15px;
        }
        .materi-content ul, .materi-content ol {
            margin-bottom: 15px;
            padding-left: 20px;
        }
        .materi-content li {
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="materi-container">
        <a href="kelas<?php echo $materi['kelas']; ?>.php" class="back-btn">← Kembali ke Kelas <?php echo $materi['kelas']; ?></a>
        
        <div class="materi-header">
            <div class="materi-title"><?php echo htmlspecialchars($materi['judul']); ?></div>
            <div class="materi-meta">
                <strong>Kelas <?php echo $materi['kelas']; ?></strong> • 
                <?php echo date('d F Y', strtotime($materi['created_at'])); ?>
            </div>
        </div>
        
        <div class="materi-content">
            <?php 
            // Tampilkan konten materi dengan format yang benar
            $konten = $materi['konten'];
            // Ganti line breaks dengan <br> untuk tampilan yang lebih baik
            $konten = nl2br($konten);
            // Escape HTML untuk keamanan
            echo htmlspecialchars_decode($konten); 
            ?>
        </div>
    </div>
</body>
</html> 