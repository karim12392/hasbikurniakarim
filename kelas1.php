<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

include 'includes/db.php';

// Ambil materi untuk kelas 1 dan kelompokkan berdasarkan tingkat
$query = "SELECT * FROM materi WHERE kelas = 1 ORDER BY FIELD(tingkat, 'mudah', 'sedang', 'sulit'), id";
$result = mysqli_query($conn, $query);

// Kelompokkan materi berdasarkan tingkat
$materi_mudah = [];
$materi_sedang = [];
$materi_sulit = [];

while ($row = mysqli_fetch_assoc($result)) {
    switch ($row['tingkat']) {
        case 'mudah':
            $materi_mudah[] = $row;
            break;
        case 'sedang':
            $materi_sedang[] = $row;
            break;
        case 'sulit':
            $materi_sulit[] = $row;
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelas 1 - Pembelajaran Informatika</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 16px;
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 0;
            padding: 30px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            position: relative;
            overflow: hidden;
            max-width: 1000px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .page-header::before {
            content: "📚";
            font-size: 2rem;
            display: block;
            margin-bottom: 10px;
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
            font-size: 1.8rem;
            font-weight: 700;
            color: #1a365d;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: linear-gradient(135deg, #3a86ff 0%, #2b7a78 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .page-subtitle {
            font-size: 1rem;
            color: #4a5568;
            font-weight: 400;
            margin: 0;
        }
        
        .materi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
            margin-top: 18px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .materi-card {
            background: white;
            border-radius: 15px;
            padding: 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }
        
        .materi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #3a86ff 0%, #2b7a78 100%);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .materi-card:hover::before {
            transform: scaleX(1);
        }
        
        .materi-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            border-color: #3a86ff;
        }
        
        .materi-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1a365d;
            margin-bottom: 12px;
            line-height: 1.3;
            text-align: center;
            letter-spacing: 0.3px;
            text-transform: capitalize;
        }
        
        .materi-desc {
            color: #4a5568;
            font-size: 0.9rem;
            line-height: 1.5;
            margin: 0;
            text-align: justify;
            font-weight: 400;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        .back-btn {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #3a86ff 0%, #2b7a78 100%);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            margin: 16px;
            font-weight: 600;
            font-size: 1em;
            transition: all 0.3s ease;
            box-shadow: 0 3px 12px rgba(58,134,255,0.3);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .back-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(58,134,255,0.4);
        }
        
        .back-btn:active {
            transform: translateY(-1px);
        }
        
        .empty-state {
            text-align: center;
            padding: 30px;
            color: #666;
        }
        
        .empty-state .materi-title {
            color: #999;
            font-size: 1rem;
        }
        
        .materi-img {
            width: 100%;
            max-height: 150px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 12px;
            background: #f8fafc;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }
        
        .tingkat-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 10px;
            text-align: center;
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
        
        .materi-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        
        .materi-id {
            font-size: 0.75rem;
            color: #666;
            font-weight: 500;
        }
        
        .tingkat-section {
            margin-bottom: 0;
            padding: 15px 0;
        }
        
        .tingkat-section:nth-child(even) {
            background: rgba(255,255,255,0.05);
        }
        
        .tingkat-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 18px;
            padding: 12px 18px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .tingkat-icon {
            font-size: 1rem;
        }
        
        .materi-count {
            font-size: 0.8rem;
            font-weight: 500;
            opacity: 0.8;
            margin-left: auto;
        }
        
        .tingkat-mudah-title {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(40,167,69,0.3);
        }
        
        .tingkat-sedang-title {
            background: linear-gradient(135deg, #ffc107 0%, #ff8c00 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(255,193,7,0.3);
        }
        
        .tingkat-sulit-title {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(220,53,69,0.3);
        }
        
        .materi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
            margin-top: 18px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .container {
                max-width: 95%;
                padding: 0 15px;
            }
            
            .materi-grid {
                grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
                gap: 18px;
            }
            
            .page-title {
                font-size: 1.6rem;
            }
            
            .materi-title {
                font-size: 1rem;
            }
            
            .tingkat-title {
                font-size: 1.2rem;
                padding: 12px 18px;
            }
        }
        
        @media (max-width: 768px) {
            .container {
                max-width: 100%;
                padding: 0 12px;
            }
            
            .materi-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .page-subtitle {
                font-size: 0.9rem;
            }
            
            .materi-card {
                padding: 14px;
            }
            
            .materi-title {
                font-size: 1rem;
            }
            
            .materi-desc {
                font-size: 0.9rem;
            }
            
            .back-btn {
                margin: 12px;
                padding: 10px 18px;
                font-size: 0.95em;
            }
            
            .materi-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 6px;
            }
            
            .tingkat-badge {
                margin-bottom: 6px;
            }
            
            .tingkat-title {
                font-size: 1.1rem;
                padding: 10px 15px;
                flex-direction: column;
                text-align: center;
                gap: 6px;
            }
            
            .materi-count {
                margin-left: 0;
            }
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 0 8px;
            }
            
            .page-header {
                padding: 16px 12px;
            }
            
            .page-title {
                font-size: 1.4rem;
            }
            
            .materi-card {
                padding: 12px;
            }
            
            .materi-title {
                font-size: 0.95rem;
            }
            
            .materi-desc {
                font-size: 0.85rem;
            }
            
            .back-btn {
                margin: 8px;
                padding: 8px 14px;
                font-size: 0.9em;
            }
            
            .materi-img {
                max-height: 120px;
            }
            
            .tingkat-badge {
                font-size: 0.65rem;
                padding: 4px 8px;
            }
            
            .materi-id {
                font-size: 0.7rem;
            }
            
            .tingkat-title {
                font-size: 1rem;
                padding: 8px 12px;
            }
        }
    </style>
</head>
<body>
    <a href="dashboard.php" class="back-btn">← Kembali ke Dashboard</a>
    
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Materi Kelas 1</h1>
            <p class="page-subtitle">Pilih materi yang ingin Anda pelajari</p>
        </div>
        
        <?php 
        $no = 1;
        $total_materi = count($materi_mudah) + count($materi_sedang) + count($materi_sulit);
        
        if ($total_materi > 0): ?>
            
            <!-- Materi Tingkat Mudah -->
            <?php if (!empty($materi_mudah)): ?>
            <div class="tingkat-section">
                <h2 class="tingkat-title tingkat-mudah-title">
                    <span class="tingkat-icon">🟢</span>
                    Tingkat Mudah
                    <span class="materi-count">(<?php echo count($materi_mudah); ?> materi)</span>
                </h2>
                <div class="materi-grid">
                    <?php foreach ($materi_mudah as $materi): ?>
                        <div class="materi-card">
                            <?php if (!empty($materi['foto'])): ?>
                                <img src="assets/<?php echo htmlspecialchars($materi['foto']); ?>" alt="Foto Materi" class="materi-img">
                            <?php else: ?>
                                <div class="materi-img" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 14px;">
                                    📚
                                </div>
                            <?php endif; ?>
                            
                            <div class="materi-meta">
                                <span class="materi-id">No: <?php echo $no++; ?></span>
                                <span class="tingkat-badge tingkat-<?php echo $materi['tingkat']; ?>">
                                    <?php echo ucfirst($materi['tingkat']); ?>
                                </span>
                            </div>
                            
                            <div class="materi-title"><?php echo htmlspecialchars($materi['judul']); ?></div>
                            <div class="materi-desc">
                                <?php 
                                    // Tampilkan konten penuh tanpa dipotong
                                    $content = htmlspecialchars($materi['konten']);
                                    // Rapikan spasi berlebih
                                    $content = preg_replace('/\s+/', ' ', trim($content));
                                    echo $content;
                                ?>
                            </div>
                            <?php if (!empty($materi['pdf_path'])): ?>
                                <div style="margin-top:12px; text-align:center;">
                                    <a href="<?php echo htmlspecialchars($materi['pdf_path']); ?>" target="_blank" class="btn-secondary" style="padding:8px 12px; border-radius:8px; text-decoration:none; display:inline-block;">Buka PDF</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Materi Tingkat Sedang -->
            <?php if (!empty($materi_sedang)): ?>
            <div class="tingkat-section">
                <h2 class="tingkat-title tingkat-sedang-title">
                    <span class="tingkat-icon">🟡</span>
                    Tingkat Sedang
                    <span class="materi-count">(<?php echo count($materi_sedang); ?> materi)</span>
                </h2>
                <div class="materi-grid">
                    <?php foreach ($materi_sedang as $materi): ?>
                        <div class="materi-card">
                            <?php if (!empty($materi['foto'])): ?>
                                <img src="assets/<?php echo htmlspecialchars($materi['foto']); ?>" alt="Foto Materi" class="materi-img">
                            <?php else: ?>
                                <div class="materi-img" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 14px;">
                                    📚
                                </div>
                            <?php endif; ?>
                            
                            <div class="materi-meta">
                                <span class="materi-id">No: <?php echo $no++; ?></span>
                                <span class="tingkat-badge tingkat-<?php echo $materi['tingkat']; ?>">
                                    <?php echo ucfirst($materi['tingkat']); ?>
                                </span>
                            </div>
                            
                            <div class="materi-title"><?php echo htmlspecialchars($materi['judul']); ?></div>
                            <div class="materi-desc">
                                <?php 
                                    echo htmlspecialchars(mb_strimwidth($materi['konten'], 0, 100, '...'));
                                ?>
                            </div>
                            <?php if (!empty($materi['pdf_path'])): ?>
                                <div style="margin-top:12px; text-align:center;">
                                    <a href="<?php echo htmlspecialchars($materi['pdf_path']); ?>" target="_blank" class="btn-secondary" style="padding:8px 12px; border-radius:8px; text-decoration:none; display:inline-block;">Buka PDF</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Materi Tingkat Sulit -->
            <?php if (!empty($materi_sulit)): ?>
            <div class="tingkat-section">
                <h2 class="tingkat-title tingkat-sulit-title">
                    <span class="tingkat-icon">🔴</span>
                    Tingkat Sulit
                    <span class="materi-count">(<?php echo count($materi_sulit); ?> materi)</span>
                </h2>
                <div class="materi-grid">
                    <?php foreach ($materi_sulit as $materi): ?>
                        <div class="materi-card">
                            <?php if (!empty($materi['foto'])): ?>
                                <img src="assets/<?php echo htmlspecialchars($materi['foto']); ?>" alt="Foto Materi" class="materi-img">
                            <?php else: ?>
                                <div class="materi-img" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 14px;">
                                    📚
                                </div>
                            <?php endif; ?>
                            
                            <div class="materi-meta">
                                <span class="materi-id">No: <?php echo $no++; ?></span>
                                <span class="tingkat-badge tingkat-<?php echo $materi['tingkat']; ?>">
                                    <?php echo ucfirst($materi['tingkat']); ?>
                                </span>
                            </div>
                            
                            <div class="materi-title"><?php echo htmlspecialchars($materi['judul']); ?></div>
                            <div class="materi-desc">
                                <?php 
                                    echo htmlspecialchars(mb_strimwidth($materi['konten'], 0, 100, '...'));
                                ?>
                            </div>
                            <?php if (!empty($materi['pdf_path'])): ?>
                                <div style="margin-top:12px; text-align:center;">
                                    <a href="<?php echo htmlspecialchars($materi['pdf_path']); ?>" target="_blank" class="btn-secondary" style="padding:8px 12px; border-radius:8px; text-decoration:none; display:inline-block;">Buka PDF</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="materi-grid">
                <div class="materi-card empty-state">
                    <div class="materi-title">Belum ada materi</div>
                    <div class="materi-desc">Materi untuk kelas 1 akan segera ditambahkan.</div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html> 