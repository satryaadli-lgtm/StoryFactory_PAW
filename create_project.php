<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $synopsis = $_POST['synopsis'];
    $target_word_count = $_POST['target_word_count'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO projects (user_id, title, synopsis, target_word_count) 
            VALUES (:user_id, :title, :synopsis, :target_word_count)";
    
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':user_id' => $user_id,
        ':title' => $title,
        ':synopsis' => $synopsis,
        ':target_word_count' => $target_word_count
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create New Project | StoryFactory</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=League+Spartan:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --navy-blue: #1E293B; --warm-amber: #F59E0B; --light-bg: #FAF7F2; --text-dark: #0F172A; }
        * { box-sizing: border-box; }
        body { font-family: 'League Spartan', sans-serif; background-color: var(--light-bg); color: var(--text-dark); margin: 0; }
        header { background-color: var(--navy-blue); color: white; padding: 1rem 2rem; }
        .logo { font-family: 'DM Serif Display', serif; font-size: 2rem; margin: 0; text-decoration: none; color: white; }
        .logo span { color: var(--warm-amber); }
        .container { max-width: 600px; margin: 2.5rem auto; padding: 0 1rem; }
        .form-card { background-color: white; border-top: 5px solid var(--navy-blue); padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.5rem; }
        input[type="text"], input[type="number"], textarea { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 5px; font-family: inherit; font-size: 0.95rem; }
        .btn { background-color: var(--warm-amber); color: var(--navy-blue); padding: 12px 20px; text-decoration: none; font-weight: 700; border-radius: 5px; border: none; cursor: pointer; width: 100%; font-size: 1rem; display: block; text-align: center; transition: background-color 0.2s, color 0.2s; }
        .btn:hover { background-color: #d97706; color: white; }
        .btn-cancel { background-color: transparent; color: var(--text-dark); border: 1px solid #cbd5e1; margin-top: 10px; }
        .btn-cancel:hover { background-color: #f1f5f9; color: var(--navy-blue); }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">Story<span>Factory</span></a>
    </header>

    <div class="container">
        <div class="form-card">
            <h2 style="font-family: 'DM Serif Display', serif; margin-top: 0;">Create Novel Project</h2>
            
            <form action="" method="POST">
                <div class="form-group">
                    <label for="title">Novel Title / Project</label>
                    <input type="text" id="title" name="title" required placeholder="Example: The Silmarillion">
                </div>
                
                <div class="form-group">
                    <label for="synopsis">Brief synopsis</label>
                    <textarea id="synopsis" name="synopsis" rows="4" placeholder="Tell me a little bit about this novel...."></textarea>
                </div>
                
                <div class="form-group">
                    <label for="target_word_count">Word Count</label>
                    <input type="number" id="target_word_count" name="target_word_count" value="50000" required>
                </div>
                
                <button type="submit" class="btn">Save Project</button>
                <a href="index.php" class="btn btn-cancel">Batal</a>
            </form>
        </div>
    </div>

</body>
</html>