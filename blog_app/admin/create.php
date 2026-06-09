<?php
require_once __DIR__ . '/../config.php';
session_start(); if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$pdo = db();
$categories = $pdo->query('SELECT * FROM categories')->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'];
  $short = $_POST['short_description'];
  $content = $_POST['content'];
  $category = $_POST['category'] ?: null;
  $imagePath = '';
  if (!empty($_FILES['image']['tmp_name'])) {
	$target = __DIR__ . '/../uploads/' . basename($_FILES['image']['name']);
	move_uploaded_file($_FILES['image']['tmp_name'], $target);
	$imagePath = '../uploads/' . basename($_FILES['image']['name']);
  }
  $stmt = $pdo->prepare('INSERT INTO posts (title, short_description, content, image, category_id) VALUES (:t,:s,:c,:i,:cat)');
  $stmt->execute([':t'=>$title,':s'=>$short,':c'=>$content,':i'=>$imagePath,':cat'=>$category]);
  header('Location: index.php'); exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create Post</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<div class="container py-4">
  <h1>Create Post</h1>
  <form method="post" enctype="multipart/form-data">
	<div class="mb-3"><input name="title" class="form-control" placeholder="Title" required></div>
	<div class="mb-3"><input name="short_description" class="form-control" placeholder="Short Description"></div>
	<div class="mb-3"><textarea name="content" class="form-control" placeholder="Content"></textarea></div>
	<div class="mb-3">
	  <select name="category" class="form-select">
		<option value="">Select category</option>
		<?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
	  </select>
	</div>
	<div class="mb-3"><input type="file" name="image" class="form-control"></div>
	<button class="btn btn-primary">Save</button>
  </form>
</div>
</body>
</html>