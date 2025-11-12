<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SISPEPA</title>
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
        .nav a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
            font-weight: bold;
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

        /* Responsive */
        @media (max-width: 1024px) {
            .content { padding: 40px 20px; }
            .content h1 { font-size: 32px; }
            .content p { font-size: 1rem; }
        }
        
        @media (max-width: 768px) {
            .header { padding: 12px 16px; }
            .logo { font-size: 20px; }
            .logo img { width: 32px; }
            .nav a { margin-left: 12px; font-size: 14px; }
            .content h1 { font-size: 28px; }
            .content { padding: 32px 14px; }
            .content p { font-size: 0.95rem; }
        }

        @media (max-width: 480px) {
            .header { padding: 10px 12px; }
            .logo { font-size: 18px; }
            .logo img { width: 28px; }
            .nav { display: flex; gap: 10px; flex-wrap: wrap; }
            .nav a { margin-left: 0; font-size: 13px; }
            .content h1 { font-size: 24px; }
            .content { padding: 20px 10px; }
            .content p { font-size: 0.9rem; }
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo">
            <img src="icon.png" alt="Logo">
            SISPEPA
        </div>
        <div class="nav">
            <a href="#">Dashboard</a>
            <a href="#">Profil</a>
            <a href="#">Berita</a>
            <a href="#">Menu</a>
        </div>
    </div>

    <div class="content">
        <h1>Dashboard</h1>
        <p>
            Pendidikan adalah pembelajaran pengetahuan, keterampilan, dan kebiasaan sekelompok orang yang 
            diturunkan dari satu generasi ke generasi berikutnya melalui pengajaran, pelatihan, atau penelitian. 
            Pendidikan sering terjadi di bawah bimbingan orang lain, tetapi juga memungkinkan secara otodidak.
        </p>
        <p>
            Etimologi kata pendidikan berasal dari bahasa Latin "educare" yang berarti "menuntun keluar". 
            Jadi pendidikan berarti menuntun ke luar. Pengalaman yang memiliki efek formatif pada cara 
            berpikir, merasa, atau bertindak juga dapat disebut pendidikan.
        </p>
        <p>
            Pendidikan umumnya dibagi menjadi beberapa tahap: prasekolah, sekolah dasar, sekolah menengah, 
            dan kemudian perguruan tinggi, universitas atau magang.
        </p>
    </div>

    <div class="footer">
        Space_Educatio.id
    </div>

</body>
</html> 