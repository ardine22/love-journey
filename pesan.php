<?php
require_once 'config.php';

// Membuat koneksi
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Mengambil semua pesan dari database diurutkan dari yang terbaru
$result = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kotak Pesan</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #faf9f7;
            --primary-color: #8a1523;
            --white: #ffffff;
            --text-dark: #333333;
            --text-muted: #666666;
        }
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-color); 
            color: var(--text-dark); 
            margin: 0; 
            padding: 2rem; 
        }
        .container { 
            max-width: 700px; 
            margin: 0 auto; 
        }
        h1 { 
            font-family: 'Playfair Display', serif; 
            color: var(--primary-color); 
            text-align: center; 
            margin-bottom: 2rem; 
        }
        .message-card { 
            background: var(--white); 
            padding: 1.5rem; 
            border-radius: 12px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
            margin-bottom: 1.5rem; 
            border-left: 5px solid var(--primary-color); 
        }
        .message-date { 
            font-size: 0.8rem; 
            color: #999; 
            margin-bottom: 0.5rem; 
            font-weight: 500;
        }
        .message-text { 
            font-size: 1rem; 
            line-height: 1.6; 
            color: var(--text-dark); 
        }
        .empty { 
            text-align: center; 
            color: var(--text-muted); 
            font-style: italic; 
            margin-top: 3rem;
        }
        .back-btn { 
            display: inline-block; 
            margin-bottom: 2rem; 
            color: var(--primary-color); 
            text-decoration: none; 
            font-weight: 500; 
        }
        .back-btn:hover { 
            text-decoration: underline; 
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.html" class="back-btn">&larr; Kembali ke Beranda</a>
        <h1>💌 Pesan dari Bubu</h1>
        
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="message-card">
                    <div class="message-date"><?= date('d F Y - H:i', strtotime($row['created_at'])) ?></div>
                    <div class="message-text"><?= htmlspecialchars($row['message_text']) ?></div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="empty">Belum ada balasan pesan nih...</p>
        <?php endif; ?>
    </div>
</body>
</html>
<?php 
if($result) $result->close();
$conn->close(); 
?>
