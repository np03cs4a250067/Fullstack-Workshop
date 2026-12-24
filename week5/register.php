<?php
require 'session_config.php'; // the page header reads $_SESSION
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}

$pageTitle = 'Register';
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
				<?php if (isset($_SESSION['user_id'])): ?>
				<li><a href="add.php">Add resource</a></li>
				<?php endif; ?>
			</ul>
			<div class="identification">
				<?php if (isset($_SESSION['user_id'])): ?>
				<span class="welcome">Hi, <?= htmlspecialchars($_SESSION['username']) ?></span>
				<a class="logging" href="logout.php">Logout</a>
				<?php else: ?>
				<a class="logging" href="login.php">Log in</a>
				<a class="Signing" href="register.php">Sign up</a>
				<?php endif; ?>
			</div>
		</nav>
	</header>
	<section class="form-page">
		<h2 class="form-title">Register</h2>

		<?php if ($error): ?>
		<p class="error"><?= htmlspecialchars($error) ?></p>
		<?php endif; ?>

		<form method="post">
			<input type="text" name="username" placeholder="Username">
			<input type="password" name="password" placeholder="Password">
			<div class="form-actions">
				<button type="submit" class="start">Register</button>
				<a href="login.php">I already have an account</a>
			</div>
		</form>
	</section>
	<footer>
		<p>© 2026 Path-Finder. Free for every student.</p>
		<ul class="footer-links">
			<li><a href="index.php#about">About</a></li>
			<li><a href="index.php#materials">Materials</a></li>
			<?php if (isset($_SESSION['user_id'])): ?>
			<li><a href="add.php">Add resource</a></li>
			<?php endif; ?>
		</ul>
	</footer>
</body>
</html>