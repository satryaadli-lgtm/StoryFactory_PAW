<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require_once 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$character_id = $_GET['id'];

$stmt = $db->prepare("SELECT * FROM characters WHERE character_id = :id");
$stmt->execute([':id' => $character_id]);
$char = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$char) {
    die("Karakter tidak ditemukan.");
}

$project_id = $char['project_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $traits = $_POST['traits'];
    $backstory = $_POST['backstory'];

    $sql = "UPDATE characters 
            SET name = :name, role = :role, traits = :traits, backstory = :backstory 
            WHERE character_id = :id";
    
    $updateStmt = $db->prepare($sql);
    $updateStmt->execute([
        ':name' => $name,
        ':role' => $role,
        ':traits' => $traits,
        ':backstory' => $backstory,
        ':id' => $character_id
    ]);

    header("Location: workspace.php?id=" . $project_id);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Karakter | StoryFactory</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=League+Spartan:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --navy-blue: #1E293B; --warm-amber: #F59E0B; --light-bg: #FAF7F2; --text-dark: #0F172A; }
        body { font-family: 'League Spartan', sans-serif; background-color: var(--light-bg); color: var(--text-dark); margin: 0; }
        header { background-color: var(--navy-blue); color: white; padding: 1rem 2rem; }
        .logo { font-family: 'DM Serif Display', serif; font-size: 2rem; margin: 0; text-decoration: none; color: white; }
        .logo span { color: var(--warm-amber); }
        .container { max-width: 600px; margin: 2rem auto; padding: 0 1rem; }
        .form-card { background-color: white; border-top: 5px solid var(--navy-blue); padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.5rem; }
        input[type="text"], select, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-family: inherit; box-sizing: border-box; }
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
            <h2 style="font-family: 'DM Serif Display', serif; margin-top:0;">Edit Karakter</h2>
            
            <form action="" method="POST">
                <div class="form-group">
                    <label for="name">Nama Karakter</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($char['name']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="role">Peran (Role)</label>
                    <select id="role" name="role">
                        <option value="Protagonis" <?= $char['role'] == 'Protagonis' ? 'selected' : '' ?>>Protagonis</option>
                        <option value="Antagonis" <?= $char['role'] == 'Antagonis' ? 'selected' : '' ?>>Antagonis</option>
                        <option value="Pendukung" <?= $char['role'] == 'Pendukung' ? 'selected' : '' ?>>Pendukung</option>
                        <option value="Mentor" <?= $char['role'] == 'Mentor' ? 'selected' : '' ?>>Mentor</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="traits">Sifat / Kepribadian</label>
                    <input type="text" id="traits" name="traits" value="<?= htmlspecialchars($char['traits']) ?>">
                </div>

                <div class="form-group">
                    <label for="backstory">Latar Belakang (Backstory)</label>
                    <textarea id="backstory" name="backstory" rows="4"><?= htmlspecialchars($char['backstory']) ?></textarea>
                </div>
                
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="workspace.php?id=<?= $project_id ?>" class="btn btn-cancel">Batal</a>
            </form>
        </div>
    </div>

</body>
</html>