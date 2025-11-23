<?php
require_once '../config/database.php';
$db = (new Database())->getConnection();

$id = $_GET['id'] ?? 0;
$stmt = $db->prepare("DELETE FROM banners WHERE id=?");
$stmt->execute([$id]);

header("Location: banners.php");
exit;
