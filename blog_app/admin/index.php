<?php
require_once __DIR__ . '/../config.php';
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$pdo = db();
$posts = $pdo->query('SELECT p.*, c.name as category_name FROM posts p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC')->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin - Posts</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h1>Manage Posts</h1>
  <a href="create.php" class="btn btn-success mb-3">Add Post</a>
  <a href="logout.php" class="btn btn-secondary mb-3">Logout</a>
  <table class="table">
	<thead><tr><th>ID</th><th>Title</th><th>Category</th><th>Date</th><th>Actions</th></tr></thead>
	<tbody>
	  <?php foreach ($posts as $p): ?>
	  <tr>
		<td><?= $p['id'] ?></td>
		<td><?= e($p['title']) ?></td>
		<td><?= e($p['category_name']) ?></td>
		<td><?= e($p['created_at']) ?></td>
		<td>
		  <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
		  <a href="delete.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
		</td>
	  </tr>
	  <?php endforeach; ?>
	</tbody>
  </table>
</div>
</body>
</html>