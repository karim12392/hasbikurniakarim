<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pembelajaran Informatika</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .admin-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 600px;
            width: 90%;
        }
        .admin-header {
            margin-bottom: 30px;
        }
        .admin-title {
            font-size: 2.5rem;
            font-weight: 900;
            color: #333;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .admin-subtitle {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 0;
        }
        .admin-welcome {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            font-size: 1.1rem;
        }
        .admin-welcome b {
            color: #ffd700;
            font-weight: 700;
        }
        .admin-menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .admin-btn {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: #000;
            text-decoration: none;
            padding: 20px;
            border-radius: 15px;
            font-weight: 700;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(0,123,255,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 80px;
        }
        .admin-btn:hover {
            background: linear-gradient(135deg, #0056b3 0%, #007bff 100%);
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0,123,255,0.4);
            color: #000;
            text-decoration: none;
        }
        .admin-btn:active {
            transform: translateY(-2px);
        }
        .logout-admin {
            position: fixed;
            left: 24px;
            bottom: 24px;
            background: linear-gradient(135deg, #ff9100 0%, #ff6f00 100%);
            color: #000;
            padding: 14px 32px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1.1em;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(255,145,0,0.3);
            transition: all 0.3s ease;
            z-index: 100;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .logout-admin:hover {
            background: linear-gradient(135deg, #ff6f00 0%, #ff9100 100%);
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 6px 20px rgba(255,145,0,0.4);
            color: #000;
            text-decoration: none;
        }
        .logout-admin:active {
            transform: translateY(-1px) scale(1.02);
        }
        @media (max-width: 1024px) {
            .admin-container { max-width: 550px; padding: 35px; }
            .admin-title { font-size: 2.3rem; }
            .admin-subtitle { font-size: 1.1rem; }
            .admin-btn { font-size: 1rem; padding: 18px; }
        }
        
        @media (max-width: 768px) {
            .admin-container {
                padding: 30px 20px;
                margin: 20px;
                max-width: 100%;
            }
            .admin-title {
                font-size: 2rem;
            }
            .admin-subtitle { font-size: 1rem; }
            .admin-menu {
                grid-template-columns: 1fr;
            }
            .admin-btn { font-size: 0.95rem; padding: 16px; }
            .logout-admin { left: 16px; bottom: 16px; padding: 12px 20px; font-size: 1em; }
        }
        
        @media (max-width: 480px) {
            .admin-container { padding: 25px 15px; margin: 15px; }
            .admin-title { font-size: 1.8rem; }
            .admin-subtitle { font-size: 0.95rem; }
            .admin-welcome { font-size: 1rem; padding: 15px; }
            .admin-btn { font-size: 0.9rem; padding: 14px; min-height: 70px; }
            .logout-admin { left: 12px; bottom: 12px; padding: 10px 16px; font-size: 0.9em; }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1 class="admin-title">Dashboard Admin</h1>
            <p class="admin-subtitle">Panel Kontrol Administrator</p>
        </div>
        
        <div class="admin-welcome">
            Selamat datang, <b><?php echo htmlspecialchars($_SESSION['admin_username']); ?></b>!
        </div>
        
        <div class="admin-menu">
            <a href="admin_users.php" class="admin-btn">Kelola Akun User</a>
            <a href="admin_materi.php" class="admin-btn">Upload Materi</a>
        </div>
    </div>
    
    <a href="admin_logout.php" class="logout-admin">Logout</a>
</body>
</html> 