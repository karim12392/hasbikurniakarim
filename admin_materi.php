<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
require_once 'includes/db.php';
$materi = $conn->query("SELECT * FROM materi ORDER BY kelas, created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Materi - Admin</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 100%;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .page-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
            position: relative;
        }
        .page-header::before {
            content: "📚";
            font-size: 3rem;
            display: block;
            margin-bottom: 15px;
            animation: bounce 2s infinite;
        }
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }
        .page-title {
            font-size: 2.5rem;
            font-weight: 900;
            color: #333;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .page-subtitle {
            font-size: 1.1rem;
            color: #666;
            margin: 0;
            font-style: italic;
        }
        .nav-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 25px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .nav-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .nav-right {
            display: flex;
            align-items: center;
        }
        .nav-links a {
            color: #007bff;
            text-decoration: none;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 10px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .nav-links a:hover {
            background: #007bff;
            color: white;
            text-decoration: none;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,123,255,0.3);
        }
        .back-link {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: white !important;
            box-shadow: 0 3px 10px rgba(108,117,125,0.3);
        }
        .back-link:hover {
            background: linear-gradient(135deg, #495057 0%, #6c757d 100%) !important;
            box-shadow: 0 5px 15px rgba(108,117,125,0.4) !important;
        }
        .add-link {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white !important;
            box-shadow: 0 3px 10px rgba(40,167,69,0.3);
        }
        .add-link:hover {
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%) !important;
            box-shadow: 0 5px 15px rgba(40,167,69,0.4) !important;
        }
        .page-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
            position: relative;
        }
        .page-header::before {
            content: "📚";
            font-size: 3rem;
            display: block;
            margin-bottom: 15px;
            animation: bounce 2s infinite;
        }
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }
        .page-title {
            font-size: 2.5rem;
            font-weight: 900;
            color: #333;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .page-subtitle {
            font-size: 1.1rem;
            color: #666;
            margin: 0;
            font-style: italic;
        }
        .stats-container {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            color: white;
        }
        .stat-item {
            text-align: center;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: 900;
            display: block;
        }
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin: 0;
            width: 100%;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
            min-width: 800px;
        }
        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 20px 15px;
            text-align: center;
        }
        td {
            padding: 18px 15px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.9rem;
            vertical-align: middle;
        }
        tr:hover {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            transform: scale(1.01);
            transition: all 0.2s ease;
        }
        .judul-cell {
            font-weight: 600;
            color: #007bff;
            max-width: 200px;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .konten-preview {
            max-width: 250px;
            max-height: 80px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            line-height: 1.4;
            font-size: 0.85rem;
            color: #555;
            text-align: justify;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .id-cell {
            font-weight: 700;
            color: #333;
            text-align: center;
            font-size: 0.9rem;
        }
        .kelas-badge {
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            display: inline-block;
            text-align: center;
            min-width: 80px;
        }
        .tingkat-badge {
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-block;
            text-align: center;
            min-width: 80px;
        }
        .tingkat-mudah {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        .tingkat-sedang {
            background: linear-gradient(135deg, #ffc107 0%, #ff8c00 100%);
            color: white;
        }
        .tingkat-sulit {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
        }
        .action-links {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .action-links a {
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            min-width: 60px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .edit-link {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
        }
        .edit-link:hover {
            background: linear-gradient(135deg, #0056b3 0%, #007bff 100%);
            transform: translateY(-2px);
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0,123,255,0.3);
        }
        .delete-link {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
        }
        .delete-link:hover {
            background: linear-gradient(135deg, #c82333 0%, #dc3545 100%);
            transform: translateY(-2px);
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(220,53,69,0.3);
        }
        .action-links a:active {
            transform: translateY(0);
        }
        @media (max-width: 1200px) {
            .container {
                padding: 30px;
                margin: 10px;
            }
            .page-title {
                font-size: 2.2rem;
            }
            .konten-preview {
                max-width: 250px;
            }
        }
        
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }
            .container {
                padding: 20px;
                margin: 5px;
            }
            .page-title {
                font-size: 2rem;
            }
            .nav-links {
                flex-direction: column;
                gap: 10px;
            }
            .table-container {
                overflow-x: auto;
            }
            .action-links {
                flex-direction: column;
                gap: 5px;
            }
            .konten-preview {
                max-width: 200px;
            }
            th, td {
                padding: 15px 10px;
                font-size: 0.8rem;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 5px;
            }
            .container {
                padding: 15px;
                margin: 0;
            }
            .page-title {
                font-size: 1.8rem;
            }
            .page-subtitle {
                font-size: 1rem;
            }
            .nav-links {
                padding: 20px;
            }
            .nav-links a {
                padding: 10px 16px;
                font-size: 0.9rem;
            }
            th, td {
                padding: 12px 8px;
                font-size: 0.75rem;
            }
            .konten-preview {
                max-width: 150px;
            }
            .kelas-badge, .tingkat-badge {
                padding: 6px 12px;
                font-size: 0.7rem;
                min-width: 60px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Kelola Materi</h1>
            <p class="page-subtitle">Panel Manajemen Konten Pembelajaran</p>
        </div>
        
        <div class="nav-links">
            <div class="nav-left">
                <a href="admin_dashboard.php" class="back-link">← Kembali ke Dashboard Admin</a>
            </div>
            <div class="nav-right">
                <a href="admin_materi_add.php" class="add-link">+ Tambah Materi Baru</a>
            </div>
        </div>
        
        <div class="table-container">
    <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kelas</th>
                        <th>Judul</th>
                        <th>Konten</th>
                        <th>PDF</th>
                        <th>Tingkat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
        <?php 
        $no = 1;
        while($m = $materi->fetch_assoc()): 
        ?>
        <tr>
                        <td class="id-cell"><?= $no++ ?></td>
                        <td><span class="kelas-badge">Kelas <?= $m['kelas'] ?></span></td>
                        <td class="judul-cell"><?= htmlspecialchars($m['judul']) ?></td>
                        <td>
                            <div class="konten-preview">
                                <?= nl2br(htmlspecialchars($m['konten'])) ?>
                            </div>
                        </td>
                        <td style="text-align:center;">
                            <?php if (!empty($m['pdf_path'])): ?>
                                <a href="<?= htmlspecialchars($m['pdf_path']) ?>" target="_blank" class="btn-secondary" style="padding:8px 12px; border-radius:8px; text-decoration:none;">Download PDF</a>
                            <?php else: ?>
                                <span style="color:#999; font-size:0.85rem;">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="tingkat-badge tingkat-<?= $m['tingkat'] ?>">
                                <?= ucfirst($m['tingkat']) ?>
                            </span>
                        </td>
                        <td class="action-links">
                            <a href="admin_materi_edit.php?id=<?= $m['id'] ?>" class="edit-link" title="Edit Materi">Edit</a>
                            <a href="admin_materi_delete.php?id=<?= $m['id'] ?>" 
                               onclick="return confirm('Yakin hapus materi ini?')" 
                               class="delete-link" title="Hapus Materi">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
                </tbody>
    </table>
        </div>
    </div>
</body>
</html> 