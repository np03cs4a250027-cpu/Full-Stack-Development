
<?php

require_once __DIR__ . '/connect.php';

$errors = [];

$category = '';
$title = '';
$description = '';
$alternativeName = '';
$beginnerCourses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $category = trim($_POST['category'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $alternativeName = trim($_POST['alternativeName'] ?? '');
    $beginnerCourses = trim($_POST['beginnerCourses'] ?? '');

    if ($category === '' || mb_strlen($category) > 255) {
        $errors[] = 'Category is required and must fit the category column.';
    }

    if ($title === '' || mb_strlen($title) > 255) {
        $errors[] = 'Title is required and must fit the title column.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    if ($alternativeName === '' || mb_strlen($alternativeName) > 255) {
        $errors[] = 'Alternative name is required.';
    }

    if ($beginnerCourses === '' || mb_strlen($beginnerCourses) > 255) {
        $errors[] = 'Beginner courses is required.';
    }

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {

            $stmt = $pdo->prepare(
                'INSERT INTO LearningResources
                (CategoryLabel, Title, Description, Images, AlternativeName, BeginnerCourses)
                VALUES (:category, :title, :description, :image, :alternativeName, :beginnerCourses)'
            );

            $stmt->execute([
                'category' => $category,
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'alternativeName' => $alternativeName,
                'beginnerCourses' => $beginnerCourses
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Resource - StudySpace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <strong>StudySpace</strong>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="add.php">Add Resource</a></li>
        </ul>
    </nav>
</header>

<main class="container">

    <h2 class="heading">ADD LEARNING RESOURCE</h2>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label for="category">Category</label>
        <input type="text" id="category" name="category"
               value="<?= htmlspecialchars($category) ?>">

        <label for="title">Title</label>
        <input type="text" id="title" name="title"
               value="<?= htmlspecialchars($title) ?>">

        <label for="description">Description</label>
        <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>

        <label for="alternativeName">Alternative Name</label>
        <input type="text" id="alternativeName" name="alternativeName"
               value="<?= htmlspecialchars($alternativeName) ?>">

        <label for="beginnerCourses">Beginner Courses</label>
        <input type="text" id="beginnerCourses" name="beginnerCourses"
               value="<?= htmlspecialchars($beginnerCourses) ?>">

        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="file" id="file" name="file"
               accept="image/jpeg,image/png,image/webp">

        <button type="submit">Add Resource</button>

    </form>

</main>

</body>
</html>
