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
    <title>Upload Materi - Admin</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        .page-container {
            max-width: 860px;
            margin: 0 auto;
            background: #fff;
            padding: 36px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            display: block; /* Hindari bentrok dengan .container global */
        }
        .page-header {
            text-align: center;
            margin-bottom: 24px;
            position: relative;
        }
        .page-header::before {
            content: "📤";
            font-size: 3rem;
            display: block;
            margin-bottom: 10px;
        }
        .title {
            font-size: 2.1rem;
            font-weight: 900;
            margin: 0 0 6px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .subtitle {
            color: #666;
            margin: 0 0 6px;
            font-style: italic;
        }
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 24px 0 10px;
            padding: 18px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 14px;
        }
        .nav a {
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            padding: 10px 18px;
            border-radius: 10px;
            transition: all 0.25s ease;
        }
        .back-link { background: linear-gradient(135deg, #6c757d 0%, #495057 100%); }
        .back-link:hover { background: linear-gradient(135deg, #495057 0%, #6c757d 100%); transform: translateY(-2px); }

        form {
            margin-top: 8px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        label { display: block; font-weight: 700; color: #333; margin: 10px 0 8px; }
        select, input[type="text"], textarea {
            width: 100%;
            padding: 14px 14px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.25s ease;
            background: #fff;
        }
        select:focus, input[type="text"]:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.12);
            transform: translateY(-2px);
        }
        .hint { color: #777; font-size: 0.9rem; margin-top: 4px; }
        .counter { font-size: 0.85rem; color: #888; float: right; }
        .section-title { margin-top: 14px; font-weight: 800; color: #2d3748; display:flex; align-items:center; gap:8px; }
        .section-title .emoji { font-size: 1.1rem; }
        .field-card { background: #f9fafb; border: 1px solid #eef2f7; padding: 14px; border-radius: 12px; margin-top: 10px; }
        .divider { height: 1px; background: #f0f0f0; border: 0; margin: 16px 0; }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 18px;
            flex-wrap: wrap;
        }
        .btn {
            padding: 12px 20px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.12);
            transition: all 0.2s ease;
        }
        .btn-primary { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: #fff; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(32,201,151,0.35); }
        .btn-secondary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; text-decoration: none; display: inline-block; }
        .btn-secondary:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(102,126,234,0.35); }

        @media (max-width: 768px) {
            .container { padding: 24px 18px; margin: 10px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .actions { flex-direction: column; }
            .btn, .btn-secondary { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>
    <div class="page-container">
        <div class="page-header">
            <h1 class="title">Upload Materi</h1>
            <p class="subtitle">Tambahkan materi baru untuk kelas dan tingkat kesulitan pilihan Anda ✨</p>
        </div>

        <div class="nav">
            <a href="admin_materi.php" class="back-link">← Kembali ke Daftar Materi</a>
        </div>

        <form action="admin_materi_add_process.php" method="post" enctype="multipart/form-data">
            <div class="section-title"><span class="emoji">🏷️</span>Informasi Dasar</div>
            <div class="form-row">
                <div>
                    <label for="kelas">Kelas</label>
                    <select id="kelas" name="kelas" required>
                        <option value="1">Kelas 1</option>
                        <option value="2">Kelas 2</option>
                        <option value="3">Kelas 3</option>
                    </select>
                </div>
                <div>
                    <label for="tingkat">Tingkat Kesulitan</label>
                    <select id="tingkat" name="tingkat" required>
                        <option value="mudah">Mudah</option>
                        <option value="sedang">Sedang</option>
                        <option value="sulit">Sulit</option>
                    </select>
                </div>
            </div>

            <label for="judul">Judul <span class="counter" id="judulCounter">0/120</span></label>
            <input type="text" id="judul" name="judul" maxlength="120" placeholder="Contoh: Pengenalan Komputer" required>
            <div class="hint">Gunakan judul singkat dan jelas. <span style="opacity:.9">💡</span></div>

            <div class="section-title"><span class="emoji">📝</span>Konten Materi</div>
            <div class="form-row">
                <div>
                    <div class="field-card">
                        <label for="konten">Konten</label>
                        <textarea id="konten" name="konten" rows="8" placeholder="Tulis materi di sini..." required></textarea>
                        <div class="hint">Konten dapat berisi teks dan poin penting pembelajaran. Otomatis menyesuaikan tinggi saat mengetik.</div>
                    </div>
                </div>
                <div>
                    <div class="field-card">
                        <label for="pdf_materi">File Materi (PDF)</label>
                        <input type="file" id="pdf_materi" name="pdf_materi" accept="application/pdf" />
                        <div class="hint">Opsional. Format wajib PDF, ukuran maks 10 MB. 📎</div>
                    </div>
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Tambah Materi</button>
                <a href="admin_materi.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>

    <script>
        const judul = document.getElementById('judul');
        const judulCounter = document.getElementById('judulCounter');
        function updateCounter() {
            judulCounter.textContent = `${judul.value.length}/120`;
        }
        judul.addEventListener('input', updateCounter);
        updateCounter();

        // Auto-resize textarea
        const konten = document.getElementById('konten');
        function autoResize(e){
            const el = e.target || e; 
            el.style.height = 'auto';
            el.style.height = (el.scrollHeight+2) + 'px';
        }
        konten.addEventListener('input', autoResize);
        autoResize(konten);
    </script>
</body>
</html>