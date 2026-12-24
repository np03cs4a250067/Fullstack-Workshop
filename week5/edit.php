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
    'SELECT ResourceID, Title, Type, CourseID, ThumbnailFile
     FROM Resource WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
    exit('Record not found.');
}

$errors = [];
$title = $resource['Title'];
$type = $resource['Type'];
$courseId = (int) $resource['CourseID'];
$allowedTypes = ['PDF', 'Video'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $type = $_POST['type'] ?? '';
    $courseId = filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must fit the title column.';
    }

    if (!in_array($type, $allowedTypes, true)) {
        $errors[] = 'Please choose a type.';
    }

    if ($courseId === false || $courseId < 1) {
        $errors[] = 'Please choose a valid course.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM Course WHERE CourseID = :id');
        $check->execute(['id' => $courseId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing course.';
        }
    }

    $thumbnailFile = null;
    $uploadedPath = null;
    $file = $_FILES['file'] ?? null;
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    // only look at the image when the other fields are fine
    if (!$errors && $file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']); // the real type
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
            } else {
                $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
                $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;
                if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
                    $errors[] = 'The image could not be saved.';
                    $thumbnailFile = null;
                    $uploadedPath = null;
                }
            }
        }
    }

    if (!$errors) {
        try {
            // COALESCE keeps the old image when no new one was uploaded
            $stmt = $pdo->prepare(
                'UPDATE Resource
                 SET Title = :title, Type = :type, CourseID = :course,
                     ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile)
                 WHERE ResourceID = :id'
            );
            $stmt->execute([
                'title' => $title,
                'type' => $type,
                'course' => $courseId,
                'thumbnail' => $thumbnailFile,
                'id' => $id,
            ]);

            // a new image was saved, so remove the old one
            if ($thumbnailFile !== null && !empty($resource['ThumbnailFile'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($resource['ThumbnailFile']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath); // the record was not saved, so remove the new image
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$courses = $pdo->query('SELECT CourseID, CourseName FROM Course ORDER BY CourseName')->fetchAll();

$pageTitle = 'Edit resource';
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
		<h2 class="form-title">Edit resource</h2>

		<?php if ($errors): ?>
		<ul class="errors">
			<?php foreach ($errors as $error): ?>
			<li><?= htmlspecialchars($error) ?></li>
			<?php endforeach; ?>
		</ul>
		<?php endif; ?>

		<form method="post" enctype="multipart/form-data">
			<label for="title">Title</label>
			<input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>">

			<label for="type">Type</label>
			<select id="type" name="type">
				<option value="">-- Choose a type --</option>
				<?php foreach ($allowedTypes as $t): ?>
				<option value="<?= $t ?>" <?= $t === $type ? 'selected' : '' ?>><?= $t ?></option>
				<?php endforeach; ?>
			</select>

			<label for="course_id">Course</label>
			<select id="course_id" name="course_id">
				<option value="">-- Choose a course --</option>
				<?php foreach ($courses as $c): ?>
				<option value="<?= (int) $c['CourseID'] ?>"
					<?= (int) $c['CourseID'] === $courseId ? 'selected' : '' ?>>
					<?= htmlspecialchars($c['CourseName']) ?>
				</option>
				<?php endforeach; ?>
			</select>

			<?php if (!empty($resource['ThumbnailFile'])): ?>
			<p>Current image:</p>
			<img class="current-thumb" src="uploads/<?= rawurlencode($resource['ThumbnailFile']) ?>" alt="Current image">
			<?php endif; ?>

			<label for="file">New image (JPG, PNG or WEBP, maximum 2 MB)</label>
			<input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

			<div class="form-actions">
				<button type="submit" class="start">Save changes</button>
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