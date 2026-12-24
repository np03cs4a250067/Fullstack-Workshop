<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT ResourceID, Title, ThumbnailFile FROM Resource WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Resource WHERE ResourceID = :id');
        $del->execute(['id' => $id]);
        if (!empty($resource['ThumbnailFile'])) {
            $path = __DIR__ . '/uploads/' . basename($resource['ThumbnailFile']);
            if (is_file($path)) {
                unlink($path);
            }
        }
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted. It may still be in use.';
    }
}

$pageTitle = 'Delete resource';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= htmlspecialchars($pageTitle) ?> - PathFinder</title>
	<link rel="stylesheet" type="text/css" href="wark.css">
	<link rel="icon" href="Images&amp;Videos/logo.png" type="image/png" sizes="16x16">
</head>
<body>
	<header>
		<nav class="nav-bar">
			<a href="index.php"><img src="Images&amp;Videos/logo.png" alt="Path-Finder logo"></a>
			<div class="h1-div">
				<a href="index.php"><h1>Path-Finder</h1></a>
			</div>
			<ul class="navigation-list">
				<li><a href="index.php#home">Home</a></li>
				<li><a href="index.php#about">About</a></li>
				<li><a href="index.php#media">Watch &amp; Listen</a></li>
				<li><a href="index.php#materials">Materials</a></li>
				<li><a href="add.php">Add resource</a></li>
			</ul>
			<div class="identification">
				<span class="welcome">Hi, <?= htmlspecialchars($_SESSION['username']) ?></span>
				<a class="logging" href="logout.php">Logout</a>
			</div>
		</nav>
	</header>
	<section class="form-page">
		<h2 class="form-title">Delete resource</h2>

		<?php if ($error): ?>
		<p class="error"><?= htmlspecialchars($error) ?></p>
		<?php endif; ?>

		<p>Are you sure you want to delete
			<strong><?= htmlspecialchars($resource['Title']) ?></strong>?</p>

		<form method="post">
			<div class="form-actions">
				<button type="submit" class="start">Yes, delete</button>
				<a href="index.php">Cancel</a>
			</div>
		</form>
	</section>
	<footer>
		<p>© 2026 Path-Finder. Free for every student.</p>
		<ul class="footer-links">
			<li><a href="index.php#about">About</a></li>
			<li><a href="index.php#materials">Materials</a></li>
			<li><a href="add.php">Add resource</a></li>
		</ul>
	</footer>
</body>
</html>
