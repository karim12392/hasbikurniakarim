<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Pembelajaran Informatika</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .register-container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
            text-align: center;
        }
        .register-header {
            margin-bottom: 30px;
        }
        .register-header::before {
            content: "👤";
            font-size: 4rem;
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
        .register-title {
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
        .register-subtitle {
            font-size: 1.1rem;
            color: #666;
            margin: 0;
            font-style: italic;
        }
        .form-group {
            margin-bottom: 25px;
            text-align: left;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .form-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
            transform: translateY(-2px);
        }
        .password-container {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
            color: #666;
            padding: 4px;
            border-radius: 3px;
            transition: none;
        }
        .password-toggle:hover {
            color: #333;
        }
        .register-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.2em;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(40,167,69,0.3);
            margin-bottom: 20px;
        }
        .register-btn:hover {
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(40,167,69,0.4);
        }
        .register-btn:active {
            transform: translateY(-1px);
        }
        .login-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: inline-block;
            padding: 10px 20px;
            border-radius: 8px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .login-link:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102,126,234,0.3);
            text-decoration: none;
        }
        .login-link:active {
            transform: translateY(0);
        }
        @media (max-width: 1024px) {
            .register-container { max-width: 500px; }
            .register-title { font-size: 2.3rem; }
            .register-subtitle { font-size: 1.2rem; }
            .form-group input { font-size: 1.1rem; padding: 16px; }
            .register-btn { font-size: 1.3rem; padding: 18px; }
        }
        
        @media (max-width: 768px) {
            .register-container { max-width: 450px; padding: 35px 30px; }
            .register-title { font-size: 2.1rem; }
            .register-subtitle { font-size: 1.1rem; }
            .form-group input { font-size: 1rem; padding: 14px; }
            .register-btn { font-size: 1.2rem; padding: 16px; }
            .login-link { font-size: 0.95rem; padding: 8px 16px; }
        }
        
        @media (max-width: 480px) {
            .register-container {
                margin: 20px;
                padding: 30px 25px;
                max-width: 100%;
            }
            .register-title {
                font-size: 2rem;
            }
            .register-subtitle { font-size: 1rem; }
            .form-group input { font-size: 0.95rem; padding: 12px; }
            .register-btn { font-size: 1.1rem; padding: 14px; }
            .login-link { font-size: 0.9rem; padding: 6px 12px; }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h1 class="register-title">Registrasi</h1>
            <p class="register-subtitle">Buat Akun Baru untuk Memulai Pembelajaran</p>
        </div>
        
        <form action="register_process.php" method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username Anda" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Masukkan email Anda" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-container">
                    <input type="password" id="password" name="password" placeholder="Masukkan password Anda" required>
                    <button type="button" class="password-toggle" onclick="togglePassword()">👁️</button>
                </div>
            </div>
            
            <button type="submit" class="register-btn">Daftar Sekarang</button>
        </form>
        
        <a href="login.php" class="login-link">Sudah punya akun? Login di sini</a>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.querySelector('.password-toggle');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleBtn.textContent = '👁️';
            }
        }
    </script>
</body>
</html> 