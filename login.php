<?php
session_start();
require_once 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Email atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Masuk | StoryFactory</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=League+Spartan:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --navy-blue: #1E293B; --warm-amber: #F59E0B; --light-bg: #FAF7F2; --text-dark: #0F172A; }
        body { font-family: 'League Spartan', sans-serif; background-color: var(--light-bg); color: var(--text-dark); margin: 0; }
        header { background-color: var(--navy-blue); color: white; padding: 1rem 2rem; }
        .logo { font-family: 'DM Serif Display', serif; font-size: 2rem; margin: 0; text-decoration: none; color: white; }
        .logo span { color: var(--warm-amber); }
        .container { max-width: 450px; margin: 3rem auto; padding: 0 1rem; }
        .form-card { background-color: white; border-top: 5px solid var(--navy-blue); padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 1.25rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.5rem; }
        input[type="email"], input[type="password"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-family: inherit; box-sizing: border-box; }
        .btn { background-color: var(--warm-amber); color: var(--navy-blue); padding: 12px 20px; font-weight: 700; border-radius: 5px; border: none; cursor: pointer; width: 100%; font-size: 1rem; }
        .btn:hover { background-color: #d97706; color: white; }
        .alert-error { background-color: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 4px; margin-bottom: 1rem; font-size: 0.9rem; }
        .alert-success { background-color: #dcfce7; color: #15803d; padding: 10px; border-radius: 4px; margin-bottom: 1rem; font-size: 0.9rem; }
        .auth-link { text-align: center; margin-top: 1.25rem; font-size: 0.9rem; color: #64748b; }
        .auth-link a { color: var(--navy-blue); font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>

    <header>
        <a href="login.php" class="logo">Story<span>Factory</span></a>
    </header>

    <div class="container">
        <div class="form-card">
            <h2 style="font-family: 'DM Serif Display', serif; margin-top:0;">Masuk ke StoryFactory</h2>

            <?php if (isset($_GET['status']) && $_GET['status'] == 'registered'): ?>
                <div class="alert-success">Pendaftaran berhasil! Silakan masuk menggunakan akunmu.</div>
            <?php endif; ?>

            <?php if (isset($_GET['status']) && $_GET['status'] == 'logged_out'): ?>
                <div class="alert-success">Kamu berhasil keluar dari sesi.</div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required placeholder="nama@email.com">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Masukkan password">
                </div>

                <button type="submit" class="btn">Masuk</button>
            </form>

            <div class="auth-link">
                Belum punya akun? <a href="register.php">Daftar di sini</a>
            </div>
        </div>
    </div>

</body>
</html>