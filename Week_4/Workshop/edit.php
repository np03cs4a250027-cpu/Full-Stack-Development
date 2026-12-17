
<?php

require_once __DIR__ . '/connect.php';

$id = $_GET['id'] ?? '';

if (!filter_var($id, FILTER_VALIDATE_INT)) {
    exit('Invalid resource ID.');
}

$stmt = $pdo->prepare(
    'SELECT * FROM LearningResources WHERE ID = :id'
);

$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $category = trim($_POST['category'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $alternativeName = trim($_POST['alternativeName'] ?? '');
    $beginnerCourses = trim($_POST['beginnerCourses'] ?? '');

    if ($category === '' || $title === '' || $description === '' ||
        $alternativeName === '' || $beginnerCourses === '') {
        $errors[] = 'All fields are required.';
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
                'UPDATE LearningResources
                 SET CategoryLabel = :category,
                     Title = :title,
                     Description = :description,
                     Images = COALESCE(:image, Images),
                     AlternativeName = :alternativeName,
                     BeginnerCourses = :beginnerCourses
                 WHERE ID = :id'
            );

            $stmt->execute([
                'category' => $category,
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'alternativeName' => $alternativeName,
                'beginnerCourses' => $beginnerCourses,
                'id' => $id,
            ]);

            if ($imageFile !== null && !empty($resource['Images'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($resource['Images']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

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
    <title>Edit Resource</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Edit Learning Resource</h1>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?= rawurlencode($id) ?>" enctype="multipart/form-data">

        <label>Category:</label>
        <input type="text" name="category"
            value="<?= htmlspecialchars($_POST['category'] ?? $resource['CategoryLabel']) ?>"
            required>

        <br><br>

        <label>Title:</label>
        <input type="text" name="title"
            value="<?= htmlspecialchars($_POST['title'] ?? $resource['Title']) ?>"
            required>

        <br><br>

        <label>Description:</label>
        <textarea name="description" required><?= htmlspecialchars($_POST['description'] ?? $resource['Description']) ?></textarea>

        <br><br>

        <label>Current Image:</label>
        <p><?= htmlspecialchars($resource['Images']) ?></p>

        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="file" id="file" name="file"
            accept="image/jpeg,image/png,image/webp">

        <br><br>

        <label>Alternative Name:</label>
        <input type="text" name="alternativeName"
            value="<?= htmlspecialchars($_POST['alternativeName'] ?? $resource['AlternativeName']) ?>"
            required>

        <br><br>

        <label>Beginner Courses:</label>
        <input type="text" name="beginnerCourses"
            value="<?= htmlspecialchars($_POST['beginnerCourses'] ?? $resource['BeginnerCourses']) ?>"
            required>

        <br><br>

        <button type="submit">Update Resource</button>

    </form>

    <p><a href="index.php">Back to Home</a></p>

</body>
</html>
