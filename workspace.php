<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$project_id = $_GET['id'];

$stmt = $db->prepare("SELECT * FROM projects WHERE project_id = :id");
$stmt->execute([':id' => $project_id]);
$project = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$project) {
    die("Proyek tidak ditemukan.");
}

// Ambil data bab (chapters) dan hitung total kata
$stmtChap = $db->prepare("SELECT * FROM chapters WHERE project_id = :id ORDER BY chapter_number ASC");
$stmtChap->execute([':id' => $project_id]);
$chapters = $stmtChap->fetchAll(PDO::FETCH_ASSOC);

$total_words = 0;
foreach ($chapters as $chap) {
    $total_words += $chap['word_count'];
}
$progress_percent = ($project['target_word_count'] > 0) 
    ? min(100, round(($total_words / $project['target_word_count']) * 100, 1)) 
    : 0;

// Ambil data karakter
$stmtChar = $db->prepare("SELECT * FROM characters WHERE project_id = :id ORDER BY created_at DESC");
$stmtChar->execute([':id' => $project_id]);
$characters = $stmtChar->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($project['title']) ?> | Workspace</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=League+Spartan:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --navy-blue: #1E293B; --warm-amber: #F59E0B; --light-bg: #FAF7F2; --text-dark: #0F172A; }
        body { font-family: 'League Spartan', sans-serif; background-color: var(--light-bg); color: var(--text-dark); margin: 0; }
        header { background-color: var(--navy-blue); color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-family: 'DM Serif Display', serif; font-size: 1.8rem; margin: 0; text-decoration: none; color: white; }
        .logo span { color: var(--warm-amber); }
        .container { max-width: 1200px; margin: 2rem auto; padding: 0 1rem 3rem 1rem; }
        
        .project-header { background: white; padding: 2rem; border-radius: 8px; border-left: 5px solid var(--navy-blue); margin-bottom: 2.5rem; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .project-header h1 { font-family: 'DM Serif Display', serif; margin: 0 0 0.5rem 0; color: var(--navy-blue); }
        
        .progress-wrapper { margin: 1rem 0; max-width: 500px; }
        .progress-label { display: flex; justify-content: space-between; font-size: 0.9rem; font-weight: 600; margin-bottom: 0.4rem; }
        .progress-bar-bg { background-color: #e2e8f0; height: 10px; border-radius: 999px; overflow: hidden; }
        .progress-bar-fill { background-color: var(--warm-amber); height: 100%; transition: width 0.3s ease; }

        .section-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; margin-top: 2rem; }
        .btn { background-color: var(--warm-amber); color: var(--navy-blue); padding: 10px 20px; text-decoration: none; font-weight: 700; border-radius: 5px; display: inline-block; }
        .btn:hover { background-color: #d97706; color: white; }
        
        .chapter-list { display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2.5rem; }
        .chapter-item { background: white; padding: 1.25rem 1.5rem; border-radius: 8px; border: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; gap: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.03); }
        .chapter-info h3 { margin: 0 0 0.35rem 0; font-family: 'DM Serif Display', serif; color: var(--navy-blue); }
        .chapter-excerpt { margin: 0; font-size: 0.9rem; color: #64748b; }
        .word-badge { background-color: #fef3c7; color: #92400e; font-size: 0.8rem; font-weight: 700; padding: 4px 10px; border-radius: 999px; white-space: nowrap; }

        .char-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; }
        .char-card { background: white; padding: 1.5rem; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .badge { background: var(--navy-blue); color: white; font-size: 0.75rem; padding: 4px 8px; border-radius: 4px; display: inline-block; margin-bottom: 0.5rem; }
        
        .card-actions { display: flex; gap: 0.5rem; margin-top: 1rem; padding-top: 0.75rem; border-top: 1px solid #f1f5f9; }
        .btn-sm { padding: 6px 12px; font-size: 0.8rem; font-weight: 600; border-radius: 4px; text-decoration: none; }
        .btn-edit { background-color: #e2e8f0; color: var(--navy-blue); }
        .btn-edit:hover { background-color: #cbd5e1; }
        .btn-delete { background-color: #fee2e2; color: #b91c1c; }
        .btn-delete:hover { background-color: #fecaca; }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">Story<span>Factory</span></a>
        <a href="index.php" style="color: white; text-decoration: none;">&larr; Kembali ke Dashboard</a>
    </header>

    <div class="container">
        <div class="project-header">
            <h1><?= htmlspecialchars($project['title']) ?></h1>
            <p style="color: #64748b; margin-bottom: 0.5rem;"><?= htmlspecialchars($project['synopsis']) ?></p>
            
            <div class="progress-wrapper">
                <div class="progress-label">
                    <span style="color: var(--navy-blue);">Progres Penulisan: <?= number_format($total_words) ?> / <?= number_format($project['target_word_count']) ?> Kata</span>
                    <span style="color: var(--warm-amber);"><?= $progress_percent ?>%</span>
                </div>
                <div class="progress-bar-bg">
                    <div class="progress-bar-fill" style="width: <?= $progress_percent ?>%;"></div>
                </div>
            </div>

            <div class="card-actions">
                <a href="edit_project.php?id=<?= $project_id ?>" class="btn-sm btn-edit">Edit Proyek</a>
                <a href="delete_project.php?id=<?= $project_id ?>" class="btn-sm btn-delete" onclick="return confirm('Yakin ingin menghapus proyek ini beserta seluruh bab dan karakternya?')">Hapus Proyek</a>
            </div>
        </div>

        <!-- Bagian Daftar Bab -->
        <div class="section-bar">
            <h2 style="font-family: 'DM Serif Display', serif; margin: 0;">Daftar Bab (Chapters)</h2>
            <a href="create_chapter.php?project_id=<?= $project_id ?>" class="btn">+ Tulis Bab Baru</a>
        </div>

        <div class="chapter-list">
            <?php if (count($chapters) > 0): ?>
                <?php foreach ($chapters as $chap): ?>
                    <div class="chapter-item">
                        <div class="chapter-info">
                            <h3>Bab <?= htmlspecialchars($chap['chapter_number']) ?>: <?= htmlspecialchars($chap['title']) ?></h3>
                            <p class="chapter-excerpt">
                                <?= htmlspecialchars(mb_strimwidth($chap['content'], 0, 140, '...')) ?>
                            </p>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <span class="word-badge"><?= number_format($chap['word_count']) ?> Kata</span>
                            <a href="edit_chapter.php?id=<?= $chap['chapter_id'] ?>" class="btn-sm btn-edit">Baca / Edit</a>
                            <a href="delete_chapter.php?id=<?= $chap['chapter_id'] ?>" class="btn-sm btn-delete" onclick="return confirm('Yakin ingin menghapus bab ini?')">Hapus</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color: #64748b;">Belum ada bab yang ditulis. Klik "+ Tulis Bab Baru" untuk mulai menulis naskahmu.</p>
            <?php endif; ?>
        </div>

        <!-- Bagian Character Codex -->
        <div class="section-bar">
            <h2 style="font-family: 'DM Serif Display', serif; margin: 0;">Character Codex</h2>
            <a href="create_character.php?project_id=<?= $project_id ?>" class="btn">+ Tambah Karakter</a>
        </div>

        <div class="char-grid">
            <?php if (count($characters) > 0): ?>
                <?php foreach ($characters as $char): ?>
                    <div class="char-card">
                        <span class="badge"><?= htmlspecialchars($char['role']) ?></span>
                        <h3 style="margin: 0.5rem 0; font-family: 'DM Serif Display', serif;"><?= htmlspecialchars($char['name']) ?></h3>
                        <p style="font-size: 0.9rem; color: #475569;"><strong>Sifat:</strong> <?= htmlspecialchars($char['traits']) ?></p>
                        <p style="font-size: 0.85rem; color: #64748b;"><?= htmlspecialchars($char['backstory']) ?></p>
                        <div class="card-actions">
                            <a href="edit_character.php?id=<?= $char['character_id'] ?>" class="btn-sm btn-edit">Edit</a>
                            <a href="delete_character.php?id=<?= $char['character_id'] ?>" class="btn-sm btn-delete" onclick="return confirm('Yakin ingin menghapus karakter ini?')">Hapus</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color: #64748b;">Belum ada karakter di novel ini. Klik "+ Tambah Karakter" untuk mulai mencatat.</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>