<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$courseId = filter_var($_GET['course'] ?? '', FILTER_VALIDATE_INT);
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 8;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($courseId !== false && $courseId > 0) {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Resource r
             INNER JOIN Course c ON r.CourseID = c.CourseID';

// count the rows first, with the same FROM and WHERE
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT r.ResourceID, r.Title, r.Type, c.CourseName, r.ThumbnailFile'
     . $fromSql . $whereSql
     . ' ORDER BY r.ResourceID DESC'
     . ' LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();

$courses = $pdo->query('SELECT CourseID, CourseName FROM Course ORDER BY CourseName')->fetchAll();

$pageTitle = 'Home';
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
	<section class="hero" id="home">
		<div class="hero-text">
			<h2>Find your next step in learning.</h2>
			<p>Notes, video lessons and past papers, put in the right order. Free for every student.</p>
			<a class="start" href="#materials">Start learning</a>
		</div>
		<div class="hero-logo">
			<img src="Images&amp;Videos/logo.png" alt="Path-Finder logo">
		</div>
	</section>

	<section class="about" id="about">
		<h2 class="section-title">Why Path-Finder?</h2>
		<p class="section-text">Most students have plenty of material. What they lack is a clear next step. Path-Finder groups notes, videos and practice papers into short paths, so you always know what to open next.</p>
	</section>

	<section class="media" id="media">
		<h2 class="section-title">Watch and listen</h2>
		<p class="section-text">Prefer videos or audio? Try a short lesson, then put on some focus music while you practise.</p>
		<div class="media-grid">
			<figure class="lesson">
				<video controls preload="metadata" width="640" height="360">
					<source src="Images&amp;Videos/plotting-parabola.mp4" type="video/mp4">
				</video>
				<figcaption>Video lesson from the Mathematics course: plotting y = x² one point at a time.</figcaption>
			</figure>
			<figure class="lesson">
				<h3>Study focus music</h3>
				<audio controls preload="metadata">
					<source src="Images&amp;Videos/study-focus.mp3" type="audio/mpeg">
				</audio>
				<figcaption>Calm background music for a study session (24 seconds, sample).</figcaption>
			</figure>
		</div>
	</section>

	<section class="courses" id="materials">
		<h2 class="section-title">Materials you can download</h2>

		<form class="search-form" method="get" action="index.php#materials">
			<input type="search" name="q" placeholder="Search resources"
				value="<?= htmlspecialchars($search) ?>">
			<select name="course">
				<option value="">All courses</option>
				<?php foreach ($courses as $c): ?>
				<option value="<?= (int) $c['CourseID'] ?>"
					<?= (int) $c['CourseID'] === $courseId ? 'selected' : '' ?>>
					<?= htmlspecialchars($c['CourseName']) ?>
				</option>
				<?php endforeach; ?>
			</select>
			<button type="submit" class="start">Search</button>
			<a href="index.php#materials">Reset</a>
		</form>

		<?php if (!$resources): ?>
		<p class="section-text">No records found.</p>
		<?php endif; ?>

		<div class="course-list">
			<?php foreach ($resources as $row): ?>
			<article class="course">
				<?php if (!empty($row['ThumbnailFile'])): ?>
				<img src="uploads/<?= rawurlencode($row['ThumbnailFile']) ?>"
					alt="<?= htmlspecialchars($row['Title']) ?>">
				<?php else: ?>
				<img src="Images&amp;Videos/logo.png" alt="">
				<?php endif; ?>
				<h3><?= htmlspecialchars($row['Title']) ?></h3>
				<div class="meta">
					<span><?= htmlspecialchars($row['Type']) ?></span>
					<span><?= htmlspecialchars($row['CourseName']) ?></span>
				</div>
				<?php if (isset($_SESSION['user_id'])): ?>
				<div class="actions">
					<a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">Edit</a>
					<a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">Delete</a>
				</div>
				<?php endif; ?>
			</article>
			<?php endforeach; ?>
		</div>

		<div class="pagination">
			<?php
			// keep the search and filter in every page link
			for ($i = 1; $i <= $totalPages; $i++) {
				$linkParams = ['page' => $i];
				if ($search !== '') {
					$linkParams['q'] = $search;
				}
				if ($courseId !== false && $courseId > 0) {
					$linkParams['course'] = $courseId;
				}
				$url = 'index.php?' . http_build_query($linkParams) . '#materials';
				echo '<a href="' . htmlspecialchars($url) . '"'
					. ($i === $page ? ' class="current"' : '') . '>' . $i . '</a> ';
			}
			?>
		</div>
	</section>

	<section class="stats">
		<div><strong>12,500+</strong><p>Study materials</p></div>
		<div><strong>850+</strong><p>Video lessons</p></div>
		<div><strong>40+</strong><p>Subjects</p></div>
		<div><strong>Free</strong><p>For every student</p></div>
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