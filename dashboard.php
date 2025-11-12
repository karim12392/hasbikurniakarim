<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pembelajaran Informatika</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }
        .header {
            background-color: #00a79d;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            display: flex;
            align-items: center;
        }
        .logo img {
            width: 40px;
            margin-right: 10px;
        }
        .nav {
            display: flex;
            align-items: center;
            width: 100%;
        }
        .nav-dashboard {
            font-weight: bold;
            color: white;
            text-decoration: none;
            margin-right: 24px;
        }
        .nav-right {
            display: flex;
            gap: 20px;
            margin-left: auto;
        }
        .nav-right a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .nav-right a:hover {
            text-decoration: underline;
        }
        .content {
            text-align: center;
            padding: 50px 20px;
            background-color: white;
        }
        .content h1 {
            font-size: 36px;
            margin-bottom: 20px;
        }
        .footer {
            background-color: #00a79d;
            color: white;
            text-align: center;
            padding: 15px;
            position: relative;
        }
        .logout-fixed {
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
        .logout-fixed:hover {
            background: linear-gradient(135deg, #ff6f00 0%, #ff9100 100%);
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 6px 20px rgba(255,145,0,0.4);
        }
        .logout-fixed:active {
            transform: translateY(-1px) scale(1.02);
        }
        /* Responsive */
        @media (max-width: 1024px) {
            .content { padding: 40px 20px; }
            .content h1 { font-size: 2.4rem; }
            .content p { font-size: 1rem; }
        }
        
        @media (max-width: 992px) {
            .content { padding: 32px 16px; }
            .content h1 { font-size: 2.2rem; }
            .header { padding: 12px 20px; }
            .logo { font-size: 20px; }
        }
        
        @media (max-width: 768px) {
            .nav { gap: 12px; }
            .nav-right { gap: 12px; }
            .content { flex-direction: column !important; min-height: unset !important; }
            .content h1 { font-size: 2rem !important; }
            .content > div[style*="flex:0 0 380px"] { flex: 0 0 auto !important; margin-bottom: 20px !important; }
            .content img { width: 70% !important; max-width: 360px !important; }
            .logout-fixed { left: 16px; bottom: 16px; padding: 12px 20px; font-size: 1em; }
            .header { padding: 10px 15px; }
            .logo { font-size: 18px; }
            .nav-dashboard { font-size: 0.9rem; }
            .nav-right a { font-size: 0.9rem; }
        }
        
        @media (max-width: 480px) {
            .content { padding: 20px 10px; }
            .content h1 { font-size: 1.8rem !important; }
            .content p { font-size: 0.95rem; }
            .content img { width: 100% !important; }
            .header { padding: 8px 12px; }
            .logo { font-size: 16px; }
            .nav-dashboard { font-size: 0.85rem; }
            .nav-right a { font-size: 0.85rem; }
            .logout-fixed { left: 12px; bottom: 12px; padding: 10px 16px; font-size: 0.9em; }
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="nav">
            <a href="#" class="nav-dashboard">Dashboard</a>
            <div class="nav-right">
                <a href="kelas1.php">Kelas 7</a>
                <a href="kelas2.php">Kelas 8</a>
                <a href="kelas3.php">Kelas 9</a>
            </div>
        </div>
    </div>

    <div class="content" style="background:#e6f7fa; display:flex; align-items:center; justify-content:center; min-height:400px; padding:40px 0;">
        <div style="flex:0 0 380px; display:flex; justify-content:center; align-items:center;">
            <img src="assets/foto-login1.png" alt="Ilustrasi Dashboard" style="width:320px; max-width:100%; object-fit:cover; border-radius:10px;">
        </div>
        <div style="flex:1; max-width:700px; margin-left:40px;">
            <h1 style="text-align:center; font-size:2.8rem; font-family:'Montserrat',Arial,sans-serif; font-weight:900; margin-bottom:28px; letter-spacing:1px;">Dashboard</h1>
            <p style="font-size:1.1rem; line-height:1.7; text-align:justify; margin:0;">
                Pendidikan adalah pembelajaran pengetahuan, keterampilan, dan kebiasaan sekelompok orang yang diturunkan dari satu generasi ke generasi berikutnya melalui pengajaran, pelatihan, atau penelitian. Pendidikan sering terjadi di bawah bimbingan orang lain, tetapi juga memungkinkan secara otodidak.<br><br>
                Etimologi kata pendidikan itu sendiri berasal dari bahasa Latin yaitu ducere, berarti “menuntun, mengarahkan, atau memimpin” dan awalan e, berarti “keluar”. Jadi, pendidikan berarti kegiatan “menuntun ke luar”. Setiap pengalaman yang memiliki efek formatif pada cara orang berpikir, merasa, atau tindakan dapat dianggap pendidikan.<br><br>
                Pendidikan umumnya dibagi menjadi tahap seperti prasekolah, sekolah dasar, sekolah menengah pertama, sekolah menengah atas, dan kemudian perguruan tinggi, universitas atau magang.
            </p>
        </div>
    </div>

    <div class="footer">
        
    </div>
    <a href="logout.php" class="logout-fixed">Logout</a>

</body>
</html> 