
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare(
        'DELETE FROM LearningResources WHERE ID = :id'
    );

    $stmt->execute(['id' => $id]);

    if (!empty($resource['Images'])) {
        $path = __DIR__ . '/uploads/' . basename($resource['Images']);

        if (is_file($path)) {
            unlink($path);
        }
    }

    header('Location: index.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Resource</title>
</head>
<body>

    <h1>Delete Learning Resource</h1>

    <p>Are you sure you want to delete
        <strong><?= htmlspecialchars($resource['Title']) ?></strong>?
    </p>

    <form method="POST" action="delete.php?id=<?= rawurlencode($id) ?>">
        <button type="submit">Yes, Delete</button>
    </form>

    <p><a href="index.php">Cancel</a></p>

</body>
</html>
