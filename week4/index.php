<?php
	require_once 'functions.php';
	require_once 'functions.php'; // Test: loading it a second time causes no error

	$featuredCourses = [
		[
			"title" => "Mathematics and AI learning",
			"description" => "12 weeks of notes, videos and quizzes, ending with a full mock paper.",
			"image" => "Images&Videos/maths.png",
			"alt" => "Illustration for the Mathematics and AI learning course",
			"category" => ["Level" => "Intermediate", "Length" => 12, "Subject" => "Mathematics"]
		],
		[
			"title" => "Object-Oriented Programming",
			"description" => "Coding, Diagrams and exam type questions for your next mock paper.",
			"image" => "Images&Videos/oop.png",
			"alt" => "Diagram illustrating object-oriented programming classes",
			"category" => ["Level" => "Intermediate", "Length" => 10, "Subject" => "Computing"]
		],
		[
			"title" => "Python for beginners",
			"description" => "12 lessons with exercises and full solutions.",
			"image" => "Images&Videos/python.jpg",
			"alt" => "Python programming language artwork",
			"category" => ["Level" => "Beginner", "Length" => 6, "Subject" => "Computing"]
		],
		[
			"title" => "Report making",
			"description" => "Plans, objectives and marking notes you can apply to your personality.",
			"image" => "Images&Videos/report.png",
			"alt" => "Report document with headings and a pencil",
			"category" => ["Level" => "Beginner", "Length" => 4, "Subject" => "Study skills"]
		]
	];

	$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
	$courseSummaries = getCourseSummaries($featuredCourses);
	$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Home - PathFinder</title>
	<link rel="stylesheet" type="text/css" href="wark.css">
	<link rel="icon" href="Images&amp;Videos/logo.png" type="image/png" sizes="16x16">
</head>
<body>
	<header>
		<nav class="nav-bar">
			<a href="#home"><img src="Images&amp;Videos/logo.png" alt="Path-Finder logo"></a>
			<div class="h1-div">
				<a href="#home"><h1>Path-Finder</h1></a>
			</div>
			<ul class="navigation-list">
				<li><a href="#home">Home</a></li>
				<li><a href="#about">About</a></li>
				<li><a href="#courses">Courses</a></li>
				<li><a href="#media">Watch &amp; Listen</a></li>
				<li><a href="#materials">Materials</a></li>
			</ul>
			<div class="identification">
				<button class="logging">Log in</button>
				<button class="Signing">Sign up</button>
			</div>
		</nav>
		<section class="hero" id="home">
			<div class="hero-text">
				<h2>Find your next step in learning.</h2>
				<p>Notes, video lessons and past papers, put in the right order. Free for every student.</p>
				<a class="start" href="#courses">Start learning</a>
			</div>
			<div class="hero-logo">
				<img src="Images&amp;Videos/logo.png" alt="Path-Finder logo">
			</div>
		</section>
	</header>

	<section class="about" id="about">
		<h2 class="section-title">Why Path-Finder?</h2>
		<p class="section-text">Most students have plenty of material. What they lack is a clear next step. Path-Finder groups notes, videos and practice papers into short paths, so you always know what to open next.</p>
	</section>

	<section class="courses" id="courses">
		<h2 class="section-title">Popular courses</h2>
		<div class="course-list">
			<?php foreach ($featuredCourses as $course): ?>
			<article class="course">
				<img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
				<h3><?= htmlspecialchars($course["title"]) ?></h3>
				<p><?= htmlspecialchars($course["description"]) ?></p>
				<div class="meta">
					<span><?= htmlspecialchars($course["category"]["Level"]) ?></span>
					<span><?= formatDuration($course["category"]["Length"]) ?></span>
				</div>
				<a href="#courses">View course</a>
			</article>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="courses" id="beginner">
		<h2 class="section-title">Beginner courses</h2>
		<p class="section-text">New to the subject? These courses need no background knowledge.</p>
		<div class="course-list">
			<?php foreach ($beginnerCourses as $course): ?>
			<article class="course">
				<img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
				<h3><?= htmlspecialchars($course["title"]) ?></h3>
				<p><?= htmlspecialchars($course["description"]) ?></p>
				<div class="meta">
					<span><?= htmlspecialchars($course["category"]["Level"]) ?></span>
					<span><?= formatDuration($course["category"]["Length"]) ?></span>
				</div>
				<a href="#beginner">View course</a>
			</article>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="glance" id="glance">
		<h2 class="section-title">Courses at a glance</h2>
		<ul class="glance-list">
			<?php foreach ($courseSummaries as $summary): ?>
			<li><?= htmlspecialchars($summary) ?></li>
			<?php endforeach; ?>
		</ul>
		<p class="total">Total study time: <?= $totalWeeks ?> weeks</p>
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

	<section class="materials" id="materials">
		<h2 class="section-title">Materials you can download</h2>
		<ul class="file-list">
			<li><div><h3>Mathematics</h3><p>PDF, 24 pages</p></div><a class="start" href="#materials">Download</a></li>
			<li><div><h3>Full-Stack Development demonstration video</h3><p>Video, 34 minutes</p></div><a class="start" href="#materials">Watch</a></li>
			<li><div><h3>Object-Oriented Programming</h3><p>PDF, 14 pages</p></div><a class="start" href="#materials">Download</a></li>
			<li><div><h3>Java-Structural Programming</h3><p>PDF, 32 pages</p></div><a class="start" href="#materials">Download</a></li>
		</ul>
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
			<li><a href="#about">About</a></li>
			<li><a href="#courses">Courses</a></li>
			<li><a href="#materials">Materials</a></li>
		</ul>
	</footer>
</body>
</html>