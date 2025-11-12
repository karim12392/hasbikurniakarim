<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Pembelajaran Informatika</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .forgot-card {
            background: #ffffff;
            width: 100%;
            max-width: 460px;
            padding: 36px 32px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .forgot-card::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            right: -60px;
            top: -60px;
            background: radial-gradient( rgba(102,126,234,0.18), rgba(118,75,162,0));
            border-radius: 50%;
        }
        .school-logo {
            width: 110px;
            height: auto;
            margin-bottom: 14px;
            border-radius: 12px;
        }
        .title {
            font-size: 1.9rem;
            font-weight: 800;
            color: #333;
            margin: 6px 0 8px;
            letter-spacing: 0.5px;
        }
        .subtitle {
            color: #666;
            margin: 0 0 22px;
            font-size: 0.98rem;
        }
        form {
            text-align: left;
            margin-top: 6px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 0.95rem;
        }
        .input {
            width: 100%;
            padding: 14px 14px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            box-sizing: border-box;
            transition: all 0.25s ease;
            margin-bottom: 14px;
        }
        .input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.12);
            transform: translateY(-2px);
        }
        .submit-btn {
            width: 100%;
            padding: 14px 0;
            border: 0;
            border-radius: 10px;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: #fff;
            font-weight: 800;
            font-size: 1.05rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(32, 201, 151, 0.35);
            transition: all 0.25s ease;
            margin-top: 6px;
        }
        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 22px rgba(32, 201, 151, 0.4);
        }
        .back-link {
            display: inline-block;
            margin-top: 16px;
            color: #667eea;
            text-decoration: none;
            font-weight: 700;
            padding: 10px 18px;
            border-radius: 10px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px solid #667eea;
            transition: all 0.25s ease;
        }
        .back-link:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(102,126,234,0.3);
        }
        .tip {
            margin-top: 18px;
            font-size: 0.9rem;
            color: #555;
            background: #f8f9ff;
            border: 1px dashed rgba(102,126,234,0.4);
            padding: 12px;
            border-radius: 10px;
        }
        .illustration {
            font-size: 42px;
            margin-top: 6px;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .forgot-card { max-width: 500px; }
            .title { font-size: 1.8rem; }
            .subtitle { font-size: 1rem; }
            .input { font-size: 1.1rem; padding: 16px; }
            .submit-btn { font-size: 1.15rem; padding: 16px; }
        }
        
        @media (max-width: 768px) {
            .forgot-card { max-width: 450px; padding: 30px 26px; }
            .title { font-size: 1.7rem; }
            .subtitle { font-size: 0.96rem; }
            .input { font-size: 1rem; padding: 14px; }
            .submit-btn { font-size: 1.1rem; padding: 14px; }
            .back-link { font-size: 0.95rem; padding: 8px 16px; }
        }
        
        @media (max-width: 480px) {
            .forgot-card { padding: 28px 22px; max-width: 100%; }
            .title { font-size: 1.6rem; }
            .subtitle { font-size: 0.94rem; }
            .input { font-size: 0.95rem; padding: 12px; }
            .submit-btn { font-size: 1rem; padding: 12px; }
            .back-link { font-size: 0.9rem; padding: 6px 12px; }
        }
    </style>
    <script>
        // Optional: simple UX improvement to disable button briefly after submit
        function handleSubmit(event) {
            const button = document.getElementById('submitBtn');
            button.disabled = true;
            button.textContent = 'Mengirim...';
        }
    </script>
    </head>
<body>
    <div class="forgot-card">
        <img src="assets/foto-login1.png" alt="Logo Sekolah" class="school-logo" />
        <div class="illustration">🔒📧</div>
        <h1 class="title">Lupa Password</h1>
        <p class="subtitle">Masukkan email Anda. Kami akan mengirimkan link untuk mengatur ulang password.</p>

        <form action="forgot_password_process.php" method="post" onsubmit="handleSubmit(event)">
            <label for="email">Email</label>
            <input class="input" type="email" id="email" name="email" placeholder="nama@contoh.com" required>
            <button id="submitBtn" type="submit" class="submit-btn">Kirim Link Reset</button>
        </form>

        <a class="back-link" href="login.php">Kembali ke Login</a>

        <div class="tip">Tips: Pastikan Anda mengecek folder Spam jika email tidak ditemukan dalam 1-2 menit.</div>
    </div>
</body>
</html> 