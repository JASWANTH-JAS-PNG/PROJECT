<?php
require_once __DIR__ . '/../config.php';
session_start();
if (isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$username = $_POST['username'];
	$password = $_POST['password'];
	$stmt = db()->prepare('SELECT * FROM admins WHERE username = :u');
	$stmt->execute([':u'=>$username]);
	$admin = $stmt->fetch();
	if ($admin) {
	    // Password stored may be a hash or legacy plaintext from seed. Handle both.
	    if (password_verify($password, $admin['password_hash'])) {
	        $_SESSION['admin_id'] = $admin['id'];
	        header('Location: index.php'); exit;
	    } elseif ($admin['password_hash'] === $password) {
	        // Legacy plaintext: re-hash and update then login
	        $newHash = password_hash($password, PASSWORD_DEFAULT);
	        $u = db()->prepare('UPDATE admins SET password_hash = :h WHERE id = :id');
	        $u->execute([':h'=>$newHash, ':id'=>$admin['id']]);
	        $_SESSION['admin_id'] = $admin['id'];
	        header('Location: index.php'); exit;
	    } else {
	        $error = 'Invalid credentials';
	    }
	} else {
	    $error = 'Invalid credentials';
	}
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h1>Admin Login</h1>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
	<div class="mb-3"><input name="username" class="form-control" placeholder="Username"></div>
	<div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password"></div>
	<button class="btn btn-primary">Login</button>
  </form>
</div>
</body>
</html>