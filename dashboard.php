<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $db->prepare("SELECT * FROM projects WHERE user_id = :user_id ORDER BY created_at DESC");
$stmt->execute([':user_id' => $_SESSION['user_id']]);
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StoryFactory | Writer Dashboard</title>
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
            text-decoration: none;
            color: white;
        }
        .logo span { color: var(--warm-amber); }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .btn {
            background-color: var(--warm-amber);
            color: var(--navy-blue);
            padding: 10px 20px;
            text-decoration: none;
            font-weight: 700;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            display: inline-block;
        }
        .btn:hover { background-color: #d97706; color: white; }
        .btn-logout {
            background-color: transparent;
            color: white;
            border: 1px solid rgba(255,255,255,0.4);
            padding: 6px 14px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.85rem;
            margin-left: 1rem;
        }
        .btn-logout:hover { background-color: #ef4444; border-color: #ef4444; }
        .project-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        .project-card {
            background-color: white;
            border-top: 5px solid var(--navy-blue);
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .project-card h2 {
            font-family: 'DM Serif Display', serif;
            margin-top: 0;
            color: var(--navy-blue);
        }
        .synopsis { color: #64748B; font-size: 0.9rem; margin-bottom: 1.5rem; line-height: 1.5; }
        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #eee;
            padding-top: 1rem;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">Story<span>Factory</span></a>
        <div style="display: flex; align-items: center;">
            <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </header>

    <div class="container">
        <div class="header-bar">
            <h1 style="font-family: 'DM Serif Display', serif; margin: 0;">Your Novel Projects</h1>
            <a href="create_project.php" class="btn">+ Create New Project</a>
        </div>

        <div class="project-grid">
            <?php if (count($projects) > 0): ?>
                <?php foreach ($projects as $project): ?>
                    <div class="project-card">
                        <div>
                            <h2><?= htmlspecialchars($project['title']) ?></h2>
                            <p class="synopsis"><?= htmlspecialchars($project['synopsis']) ?></p>
                        </div>
                        <div class="card-footer">
                            <span>Target: <strong><?= number_format($project['target_word_count']) ?></strong> words</span>
                            <a href="workspace.php?id=<?= $project['project_id'] ?>" class="btn" style="padding: 6px 12px; font-size: 0.8rem;">Open Workspace &rarr;</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No novel projects yet. Click "+ Create New Project" to begin your first story!</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>