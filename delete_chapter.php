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

$stmt = $db->prepare("SELECT project_id FROM chapters WHERE chapter_id = :id");
$stmt->execute([':id' => $chapter_id]);
$chapter = $stmt->fetch(PDO::FETCH_ASSOC);

if ($chapter) {
    $project_id = $chapter['project_id'];
    
    $delStmt = $db->prepare("DELETE FROM chapters WHERE chapter_id = :id");
    $delStmt->execute([':id' => $chapter_id]);
    
    header("Location: workspace.php?id=" . $project_id);
    exit;
}

header("Location: index.php");
exit;