<?php
require_once 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$character_id = $_GET['id'];


$stmt = $db->prepare("SELECT project_id FROM characters WHERE character_id = :id");
$stmt->execute([':id' => $character_id]);
$char = $stmt->fetch(PDO::FETCH_ASSOC);

if ($char) {
    $project_id = $char['project_id'];
    
    $delStmt = $db->prepare("DELETE FROM characters WHERE character_id = :id");
    $delStmt->execute([':id' => $character_id]);
    
    header("Location: workspace.php?id=" . $project_id);
    exit;
}

header("Location: index.php");
exit;