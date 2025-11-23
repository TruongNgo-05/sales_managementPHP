<?php
session_start();
require_once '../config/database.php';
$db = (new Database())->getConnection();

$id = $_GET['id'] ?? 0;
$stmt = $db->prepare("DELETE FROM categories WHERE id=?");
$stmt->execute([$id]);

header("Location: categories.php");
exit;
