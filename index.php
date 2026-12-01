<?php 
session_start();
require_once 'koneksi.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id']; 
$sql = "SELECT * FROM projects WHERE user_id = :user_id ORDER BY created_at DESC";
$stmt = $db->prepare($sql);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StoryFactory | Dashboard</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=League+Spartan:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --navy-blue: #1E293B;
            --warm-amber: #F59E0B;
            --light-bg: #FAF7F2;
            --text-dark: #0F172A;
        }

        body {
            font-family: 'League Spartan', sans-serif;
            background-color: var(--light-bg);
            color: var(--text-dark);
            margin: 0;
            padding: 0;
        }

        header {
            background-color: var(--navy-blue);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'DM Serif Display', serif;
            font-size: 2rem;
            margin: 0;
        }

        .logo span {
            color: var(--warm-amber);
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .welcome-card {
            background-color: white;
            border-left: 5px solid var(--warm-amber);
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }

        .btn {
            background-color: var(--warm-amber);
            color: var(--navy-blue);
            padding: 10px 20px;
            text-decoration: none;
            font-weight: 700;
            border-radius: 5px;
            display: inline-block;
        }

        .btn:hover {
            background-color: #d97706;
            color: white;
        }
        .project-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .project-card {
            background-color: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
        }

        .project-card h3 {
            font-family: 'DM Serif Display', serif;
            margin-top: 0;
            margin-bottom: 0.5rem;
            color: var(--navy-blue);
        }

        .project-card p {
            color: #64748b;
            font-size: 0.9rem;
            flex-grow: 1;
        }

        .meta-data {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--warm-amber);
            margin-bottom: 1rem;
        }

        .btn-outline {
            background-color: transparent;
            color: var(--navy-blue);
            border: 2px solid var(--navy-blue);
            padding: 8px 15px;
            text-align: center;
            text-decoration: none;
            font-weight: 700;
            border-radius: 5px;
            display: block;
        }

        .btn-outline:hover {
            background-color: var(--navy-blue);
            color: white;
        }
    </style>
</head>
<body>

    <header>
        <h1 class="logo">Story<span>Factory</span></h1>
       <nav>
            <span style="margin-right: 1rem; color: #cbd5e1;">Halo, <?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="logout.php" style="color: var(--warm-amber); text-decoration: none; font-weight: 700;">Logout</a>
        </nav>
    </header>

    <div class="container">
        <div class="welcome-card">
            <h2 style="font-family: 'DM Serif Display', serif;">Welcome, Creator!</h2>
            <p>Let's forge some stories. Kelola proyek novel, karakter, dan lore dunia Anda di sini.</p>
            <br>
            <a href="create_project.php" class="btn">+ Buat Proyek Baru</a>
        </div>
        
        
        <h3 style="font-family: 'DM Serif Display', serif; font-size: 1.8rem; margin-bottom: 0;">Proyek Aktif</h3>
        
        <div class="project-grid">
            <?php if (count($projects) > 0): ?>
                <?php foreach ($projects as $row): ?>
                    <div class="project-card">
                        <h3><?= htmlspecialchars($row['title']) ?></h3>
                        <div class="meta-data">
                            Target: <?= number_format($row['target_word_count']) ?> Kata
                        </div>
                        <p>
                            <?= htmlspecialchars(empty($row['synopsis']) ? 'Belum ada sinopsis.' : $row['synopsis']) ?>
                        </p>
                       
                        <a href="workspace.php?id=<?= $row['project_id'] ?>" class="btn-outline">Open Workspace</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color: #64748b;">Anda belum memiliki proyek novel. Klik tombol di atas untuk mulai membuat!</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>