<?php
require_once __DIR__ . '/../config.php';
session_start(); if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$id = $_GET['id'] ?? null; if ($id) {
  $stmt = db()->prepare('DELETE FROM posts WHERE id = :id'); $stmt->execute([':id'=>$id]);
}
header('Location: index.php'); exit;