<?php
require_once __DIR__ . '/../config.php';
$pdo = db();
$id = $_GET['id'] ?? null;
if (!$id) { header('Location: index.php'); exit; }
$stmt = $pdo->prepare('SELECT p.*, c.name as category_name FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = :id');
$stmt->execute([':id'=>$id]);
$post = $stmt->fetch();
if (!$post) { echo 'Post not found'; exit; }
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($post['title']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <a href="index.php">&larr; Back</a>
  <h1><?= e($post['title']) ?></h1>
  <p class="text-muted"><?= e($post['category_name']) ?> - <?= e($post['created_at']) ?></p>
  <?php if ($post['image']): ?><img src="<?= e($post['image']) ?>" class="img-fluid mb-3"><?php endif; ?>
  <div><?= nl2br(e($post['content'])) ?></div>
</div>
</body>
</html>