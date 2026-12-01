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

$project_id = $_GET['id'];

$stmt = $db->prepare("DELETE FROM projects WHERE project_id = :id");
$stmt->execute([':id' => $project_id]);

header("Location: index.php?status=deleted");
exit;