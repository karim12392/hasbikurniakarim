<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
require_once 'includes/db.php';

$users = $conn->query("SELECT id, username, email, role FROM users ORDER BY id ASC");

// Ambil pesan sukses/error
$success = $_SESSION['admin_success'] ?? '';
$error = $_SESSION['admin_error'] ?? '';
unset($_SESSION['admin_success'], $_SESSION['admin_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun User - Admin</title>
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
            max-width: 1200px;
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
        }
        .page-title {
            font-size: 2.5rem;
            font-weight: 900;
            color: #333;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .page-subtitle {
            font-size: 1.1rem;
            color: #666;
            margin: 0;
        }
        .nav-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
        }
        .nav-links a {
            color: #007bff;
            text-decoration: none;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .nav-links a:hover {
            background: #007bff;
            color: white;
            text-decoration: none;
            transform: translateY(-2px);
        }
        .back-link {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: white !important;
        }
        .back-link:hover {
            background: linear-gradient(135deg, #495057 0%, #6c757d 100%) !important;
        }
        .add-link {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white !important;
        }
        .add-link:hover {
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%) !important;
        }
        .success-message {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 4px solid #28a745;
            font-weight: 600;
        }
        .error-message {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 4px solid #dc3545;
            font-weight: 600;
        }
        .table-container {
            background: white;
            border-radius: 15px;
            /* Allow scrolling so konten tidak terpotong */
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            min-width: 820px; /* Pastikan semua kolom terlihat pada layar sempit */
            border-collapse: collapse;
            margin: 0;
        }
        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 700;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 18px 15px;
            text-align: left;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.95rem;
        }
        tr:hover {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            /* Hindari scale agar tidak terpotong di container */
            transition: background 0.2s ease;
        }
        .role-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .role-admin {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
        }
        .role-user {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        .action-links {
            display: flex;
            gap: 8px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .action-links a {
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            min-width: 60px;
            width: auto;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            border: 2px solid transparent;
            display: inline-block;
            white-space: nowrap;
            overflow: visible;
        }
        .edit-link {
            background: #007bff !important;
            color: white !important;
            border-color: #0056b3 !important;
        }
        .edit-link:hover {
            background: #0056b3 !important;
            transform: translateY(-2px);
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0,123,255,0.4);
            color: white !important;
        }
        .delete-link {
            background: #dc3545 !important;
            color: white !important;
            border-color: #c82333 !important;
        }
        .delete-link:hover {
            background: #c82333 !important;
            transform: translateY(-2px);
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(220,53,69,0.4);
            color: white !important;
        }
        .action-links a:active {
            transform: translateY(0);
        }
        @media (max-width: 768px) {
            .container {
                padding: 20px;
                margin: 10px;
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
            th, td { padding: 12px 10px; font-size: 0.95rem; }
            .nav-links a { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Kelola Akun User</h1>
            <p class="page-subtitle">Panel Manajemen Pengguna Sistem</p>
        </div>
        
        <div class="nav-links">
            <a href="admin_dashboard.php" class="back-link">← Kembali ke Dashboard Admin</a>
        </div>
        
        <?php if ($success): ?>
            <div class="success-message">✅ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error-message">❌ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($u = $users->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?= $u['id'] ?></strong></td>
                        <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td>
                            <span class="role-badge <?= $u['role'] == 'admin' ? 'role-admin' : 'role-user' ?>">
                                <?= ucfirst($u['role']) ?>
                            </span>
                        </td>
                        <td class="action-links">
                            <a href="admin_user_edit.php?id=<?= $u['id'] ?>" class="edit-link" style="background: #007bff !important; color: white !important; padding: 8px 12px !important; border-radius: 6px !important; text-decoration: none !important; font-weight: 700 !important; display: inline-block !important; margin: 2px !important; font-size: 0.8rem !important; min-width: 50px !important; white-space: nowrap !important;">Edit</a>
                            <a href="admin_user_delete.php?id=<?= $u['id'] ?>" 
                               onclick="return confirm('Yakin hapus user <?= htmlspecialchars($u['username']) ?>?')" 
                               class="delete-link" style="background: #dc3545 !important; color: white !important; padding: 8px 12px !important; border-radius: 6px !important; text-decoration: none !important; font-weight: 700 !important; display: inline-block !important; margin: 2px !important; font-size: 0.8rem !important; min-width: 50px !important; white-space: nowrap !important;">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html> 