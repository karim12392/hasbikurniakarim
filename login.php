<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pembelajaran Informatika</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        .login-card.centered {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .login-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        .login-card .school-logo {
            width: 120px;
            height: auto;
            margin-bottom: 20px;
            border-radius: 10px;
        }
        .login-card .school-title {
            text-align: center;
            margin-bottom: 25px;
        }
        .login-card .school-title div:first-child {
            font-size: 1.4rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .login-card .school-name {
            font-size: 1rem;
            color: #666;
            font-weight: 500;
        }
        .login-card .login-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: #333;
            margin-bottom: 25px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .login-card form {
            width: 100%;
            max-width: 320px;
            margin: 0 auto;
        }
        .login-card input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            margin-bottom: 15px;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }
        .login-card input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
            transform: translateY(-2px);
        }
        .forgot-link {
            display: block;
            text-align: right;
            font-size: 0.9rem;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }
        .forgot-link:hover {
            color: #5a67d8;
            text-decoration: underline;
        }
        .password-container {
            position: relative;
            width: 100%;
            margin-bottom: 15px;
        }
        .password-container input {
            width: 100%;
            padding-right: 45px;
            margin-bottom: 0;
        }
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
            color: #666;
            padding: 5px;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .password-toggle:hover {
            color: #333;
            background: rgba(0,0,0,0.05);
        }
        .login-btn {
            background: linear-gradient(135deg, #ff9100 0%, #ff6f00 100%);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 16px 0;
            width: 100%;
            font-size: 1.1rem;
            font-weight: 700;
            margin-top: 10px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(255, 145, 0, 0.3);
            transition: all 0.3s ease;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .login-btn:hover {
            background: linear-gradient(135deg, #ff6f00 0%, #ff9100 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 145, 0, 0.4);
        }
        .login-btn:active {
            transform: translateY(-1px);
        }
        .register-link {
            color: white !important;
            text-decoration: none !important;
            font-weight: 700 !important;
            font-size: 1rem !important;
            transition: all 0.3s ease !important;
            display: inline-block !important;
            padding: 12px 24px !important;
            border-radius: 10px !important;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            box-shadow: 0 4px 12px rgba(102,126,234,0.3) !important;
            margin-top: 10px !important;
            border: 2px solid #667eea !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            position: relative !important;
            z-index: 10 !important;
            min-width: 150px !important;
            text-align: center !important;
            /* Override any external CSS */
            background-color: #667eea !important;
            background-image: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        }
        .register-link:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #667eea 100%);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(102,126,234,0.4);
            text-decoration: none;
            border-color: #5a67d8;
        }
        .error {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #dc3545;
            font-weight: 600;
            font-size: 0.9rem;
        }
        @media (max-width: 480px) {
            .login-card {
                padding: 30px 25px;
                margin: 20px;
            }
            .login-card .login-title {
                font-size: 1.5rem;
            }
        }
        
        /* Animation for register section */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .register-section {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body class="login-bg">
    <div class="login-card centered">
            <img src="assets/foto-login1.png" alt="Logo Sekolah" class="school-logo">
            <div class="school-title">
                <div>Pembelajaran informatika</div>
                <div class="school-name">Sekolah Smp Plus Multazam</div>
            </div>
            <div class="login-title">Login User</div>
            <?php if ($error): ?>
                <div class="error"> <?= htmlspecialchars($error) ?> </div>
            <?php endif; ?>
            <form action="login_process.php" method="post">
                <input type="text" name="username" placeholder="Masukkan Username Anda" required>
                <div class="password-container">
                    <input type="password" name="password" id="password" placeholder="Masukkan Password Anda" required>
                    <button type="button" class="password-toggle" onclick="togglePassword()">👁️</button>
                </div>
                <a href="forgot_password.php" class="forgot-link">Lupa Password?</a>
                <button type="submit" class="login-btn">Login</button>
            </form>
            <div class="register-section" style="margin-top: 20px; text-align: center; padding: 20px; background: rgba(255,255,255,0.98); border-radius: 12px; border: 3px solid rgba(102,126,234,0.6); box-shadow: 0 8px 25px rgba(0,0,0,0.2);">
                <p style="color: #333; font-size: 1rem; margin-bottom: 18px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">📝 Belum punya akun?</p>
                <a href="register.php" class="register-link" style="display: inline-block !important; visibility: visible !important; opacity: 1 !important; font-size: 1.1rem !important; padding: 15px 30px !important;">🚀 Daftar Sekarang</a>
            </div>
    </div>
    
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.querySelector('.password-toggle');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleButton.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleButton.textContent = '👁️';
            }
        }
    </script>
</body>
</html> 