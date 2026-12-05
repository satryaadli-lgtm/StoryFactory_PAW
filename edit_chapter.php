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

$chapter_id = $_GET['id'];

$stmt = $db->prepare("SELECT * FROM chapters WHERE chapter_id = :id");
$stmt->execute([':id' => $chapter_id]);
$chapter = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$chapter) {
    die("Bab tidak ditemukan.");
}

$project_id = $chapter['project_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $chapter_number = (int) $_POST['chapter_number'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $word_count = str_word_count(trim($content));

    $sql = "UPDATE chapters 
            SET chapter_number = :chapter_number, title = :title, content = :content, word_count = :word_count 
            WHERE chapter_id = :id";
    
    $updateStmt = $db->prepare($sql);
    $updateStmt->execute([
        ':chapter_number' => $chapter_number,
        ':title' => $title,
        ':content' => $content,
        ':word_count' => $word_count,
        ':id' => $chapter_id
    ]);

    header("Location: workspace.php?id=" . $project_id);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Bab | StoryFactory</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=League+Spartan:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --navy-blue: #1E293B; --warm-amber: #F59E0B; --light-bg: #FAF7F2; --text-dark: #0F172A; }
        body { font-family: 'League Spartan', sans-serif; background-color: var(--light-bg); color: var(--text-dark); margin: 0; }
        header { background-color: var(--navy-blue); color: white; padding: 1rem 2rem; }
        .logo { font-family: 'DM Serif Display', serif; font-size: 2rem; margin: 0; text-decoration: none; color: white; }
        .logo span { color: var(--warm-amber); }
        .container { max-width: 800px; margin: 2rem auto; padding: 0 1rem; }
        .form-card { background-color: white; border-top: 5px solid var(--navy-blue); padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .form-row { display: grid; grid-template-columns: 140px 1fr; gap: 1rem; }
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.5rem; }
        input[type="text"], input[type="number"], textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-family: inherit; box-sizing: border-box; font-size: 1rem; }
        textarea { line-height: 1.6; resize: vertical; }
        .btn { background-color: var(--warm-amber); color: var(--navy-blue); padding: 12px 20px; text-decoration: none; font-weight: 700; border-radius: 5px; border: none; cursor: pointer; width: 100%; font-size: 1rem; display: block; box-sizing: border-box; text-align: center; }
        .btn:hover { background-color: #d97706; color: white; }
        .btn-cancel { background-color: transparent; color: var(--text-dark); border: 1px solid #ccc; margin-top: 10px; }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">Story<span>Factory</span></a>
    </header>

    <div class="container">
        <div class="form-card">
            <h2 style="font-family: 'DM Serif Display', serif; margin-top:0;">Edit Chapter Manuscript</h2>
            
            <form action="" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="chapter_number">Chapter-</label>
                        <input type="number" id="chapter_number" name="chapter_number" value="<?= htmlspecialchars($chapter['chapter_number']) ?>" min="1" required>
                    </div>
                    <div class="form-group">
                        <label for="title">Chapter Title</label>
                        <input type="text" id="title" name="title" value="<?= htmlspecialchars($chapter['title']) ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="content">Content of the Story Script(<?= number_format($chapter['word_count']) ?> Kata)</label>
                    <textarea id="content" name="content" rows="14" required><?= htmlspecialchars($chapter['content']) ?></textarea>
                </div>
                
                <button type="submit" class="btn">Save Change</button>
                <a href="workspace.php?id=<?= $project_id ?>" class="btn btn-cancel">Cancelled</a>
            </form>
        </div>
    </div>

</body>
</html>