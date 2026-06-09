<?php
require_once __DIR__ . '/../../config.php';
$pdo = db();
$category = $_GET['category'] ?? '';
$date = $_GET['date'] ?? '';
$search = $_GET['search'] ?? '';

$sql = 'SELECT p.*, c.name as category_name FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1';
$params = [];
if ($category !== '') { $sql .= ' AND p.category_id = :cat'; $params[':cat'] = $category; }
if ($date !== '') { $sql .= ' AND DATE(p.created_at) = :date'; $params[':date'] = $date; }
if ($search !== '') { $sql .= ' AND (p.title LIKE :s OR p.short_description LIKE :s OR p.content LIKE :s)'; $params[':s'] = "%$search%"; }
$sql .= ' ORDER BY p.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();

foreach ($posts as $post): ?>
  <div class="col-md-4 mb-3 post-item" data-category="<?= $post['category_id'] ?>" data-date="<?= substr($post['created_at'],0,10) ?>">
	<div class="card">
	  <?php if ($post['image']): ?>
		<img src="<?= e($post['image']) ?>" class="card-img-top" style="height:180px;object-fit:cover">
	  <?php endif; ?>
	  <div class="card-body">
		<h5 class="card-title"><?= e($post['title']) ?></h5>
		<p class="card-text"><?= e($post['short_description']) ?></p>
		<p class="text-muted small"><?= e($post['category_name']) ?> - <?= e($post['created_at']) ?></p>
		<a href="../post.php?id=<?= $post['id'] ?>" class="btn btn-primary">Read</a>
	  </div>
	</div>
  </div>
<?php endforeach; ?>
