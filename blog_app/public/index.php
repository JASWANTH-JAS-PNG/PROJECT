<?php
require_once __DIR__ . '/../config.php';
$pdo = db();

// Fetch categories
$stmt = $pdo->query('SELECT * FROM categories');
$categories = $stmt->fetchAll();

// Fetch posts
$stmt = $pdo->query('SELECT p.*, c.name as category_name FROM posts p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC');
$posts = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Blog Listing</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container py-4">
  <h1>Blog Listing</h1>

  <div class="row mb-3">
	<div class="col-md-4">
	  <select id="filter-category" class="form-select">
		<option value="">All Categories</option>
		<?php foreach ($categories as $cat): ?>
		  <option value="<?= $cat['id'] ?>"><?= e($cat['name']) ?></option>
		<?php endforeach; ?>
	  </select>
	</div>
	<div class="col-md-4">
	  <input type="date" id="filter-date" class="form-control">
	</div>
	<div class="col-md-4">
	  <input type="text" id="search" class="form-control" placeholder="Search...">
	</div>
  </div>

  <div id="posts" class="row">
	<?php foreach ($posts as $post): ?>
	  <div class="col-md-4 mb-3 post-item" data-category="<?= $post['category_id'] ?>" data-date="<?= substr($post['created_at'],0,10) ?>">
		<div class="card">
		  <?php if ($post['image']): ?>
			<img src="<?= e($post['image']) ?>" class="card-img-top" style="height:180px;object-fit:cover">
		  <?php endif; ?>
		  <div class="card-body">
			<h5 class="card-title"><?= e($post['title']) ?></h5>
			<p class="card-text"><?= e($post['short_description']) ?></p>
			<p class="text-muted small"><?= e($post['category_name']) ?> - <?= e($post['created_at']) ?></p>
			<a href="post.php?id=<?= $post['id'] ?>" class="btn btn-primary">Read</a>
		  </div>
		</div>
	  </div>
	<?php endforeach; ?>
  </div>
</div>

<script>
function fetchFiltered() {
  const category = $('#filter-category').val();
  const date = $('#filter-date').val();
  const search = $('#search').val();
  $.ajax({
	url: 'api/filter.php',
	method: 'GET',
	data: { category, date, search },
	success: function(html) {
	  $('#posts').html(html);
	}
  });
}

$('#filter-category, #filter-date').on('change', fetchFiltered);
$('#search').on('input', function(){
  clearTimeout($.data(this, 'timer'));
  const wait = setTimeout(fetchFiltered, 300);
  $(this).data('timer', wait);
});
</script>
</body>
</html>