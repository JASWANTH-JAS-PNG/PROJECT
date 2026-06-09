<?php
require_once __DIR__ . '/../config.php';
session_start(); if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$pdo = db();
$id = $_GET['id'] ?? null; if (!$id) { header('Location: index.php'); exit; }
$post = $pdo->prepare('SELECT * FROM posts WHERE id = :id'); $post->execute([':id'=>$id]); $post = $post->fetch();
$categories = $pdo->query('SELECT * FROM categories')->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'];
  $short = $_POST['short_description'];
  $content = $_POST['content'];
  $category = $_POST['category'] ?: null;
  $imagePath = $post['image'];
  if (!empty($_FILES['image']['tmp_name'])) {
	$target = __DIR__ . '/../uploads/' . basename($_FILES['image']['name']);
	move_uploaded_file($_FILES['image']['tmp_name'], $target);
	$imagePath = '../uploads/' . basename($_FILES['image']['name']);
  }
  $stmt = $pdo->prepare('UPDATE posts SET title=:t, short_description=:s, content=:c, image=:i, category_id=:cat WHERE id=:id');
  $stmt->execute([':t'=>$title,':s'=>$short,':c'=>$content,':i'=>$imagePath,':cat'=>$category,':id'=>$id]);
  header('Location: index.php'); exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Edit Post</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<div class="container py-4">
  <h1>Edit Post</h1>
  <form method="post" enctype="multipart/form-data">
	<div class="mb-3"><input name="title" class="form-control" value="<?= e($post['title']) ?>" required></div>
	<div class="mb-3"><input name="short_description" class="form-control" value="<?= e($post['short_description']) ?>"></div>
	<div class="mb-3"><textarea name="content" class="form-control"><?= e($post['content']) ?></textarea></div>
	<div class="mb-3">
	  <select name="category" class="form-select">
		<option value="">Select category</option>
		<?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $post['category_id']==$c['id']? 'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
	  </select>
	</div>
	<div class="mb-3"><input type="file" name="image" class="form-control"></div>
	<?php if ($post['image']): ?><img src="<?= e($post['image']) ?>" style="height:120px;object-fit:cover" class="mb-3"><?php endif; ?>
	<button class="btn btn-primary">Update</button>
  </form>
</div>
</body>
</html>