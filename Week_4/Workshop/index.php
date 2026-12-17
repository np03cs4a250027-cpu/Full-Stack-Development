<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudySpace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php

require_once __DIR__ . '/function.php';
require_once __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = $_GET['filter'] ?? '';
$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);

if (!$page || $page < 1) {
    $page = 1;
}

$perPage = 10;
$offset = ($page - 1) * $perPage;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if (in_array($filter, ['Beginner', 'Intermediate'], true)) {
    $where[] = 'BeginnerCourses = :filter';
    $params['filter'] = $filter;
} else {
    $filter = '';
}

$whereSQL = '';

if ($where) {
    $whereSQL = ' WHERE ' . implode(' AND ', $where);
}

$countStmt = $pdo->prepare(
    'SELECT COUNT(*) FROM LearningResources' . $whereSQL
);

$countStmt->execute($params);

$totalRecords = $countStmt->fetchColumn();
$totalPages = ceil($totalRecords / $perPage);

$stmt = $pdo->prepare(
    'SELECT ID, CategoryLabel, Title, Description, Images
     FROM LearningResources'
     . $whereSQL .
    ' ORDER BY ID DESC
      LIMIT :limit OFFSET :offset'
);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$resources = $stmt->fetchAll();

?>

  
    <header class="header">
        <strong>StudySpace</strong>
        <nav>
            <ul>
                <li><a href="#about">About</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#modules">Modules</a></li>

                <li><a href="#media">Media</a></li>
                <li><a href="add.php">Add Resource</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">

        <div class="main-layout">

            <div class="content">

                <section class="hero" id="about">
                    <figure>
                        <img src="Images/1.jfif">
                        <figcaption>Explore. Learn. Grow.</figcaption>
                    </figure>

                    <div class="hero-info">
                        <p class="small-title">STUDENT LEARNING PLATFORM</p>
                        <h1>Study<br>Space</h1>
                        <p>Discover learning materials, explore new subjects and develop your knowledge through useful academic resources.</p>
                        <a href="#resources" class="button">EXPLORE RESOURCES</a>
                    </div>
                </section>

                <section>
                    <section id="resources">

    <h2 class="heading">LEARNING RESOURCES</h2>

<form method="GET" action="index.php" class="search-form">

    <input
        type="text"
        name="q"
        placeholder="Search resources by title..."
        value="<?= htmlspecialchars($search) ?>"
    >

    <select name="filter">
        <option value="">All Levels</option>

        <option value="Beginner"
            <?= $filter === 'Beginner' ? 'selected' : '' ?>>
            Beginner
        </option>

        <option value="Intermediate"
            <?= $filter === 'Intermediate' ? 'selected' : '' ?>>
            Intermediate
        </option>
    </select>

    <button type="submit">Search</button>

    <a href="index.php">Reset</a>

</form>


    <div class="resource-grid">

    <?php if (!$resources): ?>
        <p>No records found.</p>
    <?php endif; ?>

    <?php foreach ($resources as $resource): ?>

        <article class="card">

            <?php if (!empty($resource['Images'])): ?>
                <img src="uploads/<?= rawurlencode($resource['Images']) ?>">
            <?php endif; ?>

            <div class="card-body">

                <p class="meta">
                    <?= htmlspecialchars($resource['CategoryLabel']) ?>
                </p>

                <h3><?= htmlspecialchars($resource['Title']) ?></h3>

                <p><?= htmlspecialchars($resource['Description']) ?></p>

                <a href="#modules">READ MORE</a>
                <a href="edit.php?id=<?= rawurlencode($resource['ID']) ?>">Edit</a>
                <form method="POST" action="delete.php?id=<?= rawurlencode($resource['ID']) ?>">
    <button type="submit">Delete</button>
</form>

            </div>
        </article>

    <?php endforeach; ?>

</div>

<?php if ($totalPages > 1): ?>

    <div class="pagination">

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

            <a href="index.php?<?= htmlspecialchars(http_build_query([
                'q' => $search,
                'filter' => $filter,
                'page' => $i
            ])) ?>">
                <?= $i ?>
            </a>

        <?php endfor; ?>

    </div>

<?php endif; ?>

</section>
                </section>

                <section id="modules">
                    <h2 class="heading">POPULAR STUDY MODULES</h2>

                    <div class="module-list">

                        <article class="module">
                            <span>01</span>
                            <div>
                                <h3>HTML Fundamentals</h3>
                                <p>Learn page structure, semantic elements and forms.</p>
                            </div>
                        </article>

                        <article class="module">
                            <span>02</span>
                            <div>
                                <h3>CSS and Responsive Design</h3>
                                <p>Explore layouts, Flexbox, Grid and media queries.</p>
                            </div>
                        </article>

                        <article class="module">
                            <span>03</span>
                            <div>
                                <h3>JavaScript Basics</h3>
                                <p>Understand variables, functions and programming logic.</p>
                            </div>
                        </article>

                    </div>
                </section>

                <section id="media">
                    <h2 class="heading">MULTIMEDIA LEARNING</h2>

                    <div class="media-grid">

                        <article class="media-card">
                            <h3>Video Tutorial</h3>
                            <p>Watch an introductory learning video.</p>
                            <video controls>
                                <source src="Images/vid.mp4" type="video/mp4">
                                Your browser does not support video.
                            </video>
                        </article>

                        <article class="media-card">
                            <h3>Audio Learning</h3>
                            <p>Listen to an audio sample while studying.</p>
                            <audio controls>
                                <source src="Images/music.mp3" type="audio/mpeg">
                                Your browser does not support audio.
                            </audio>
                        </article>

                    </div>
                </section>

            </div>

            <aside class="sidebar">
                <h2>ABOUT</h2>

                <figure>
                    <img src="Images/2.jfif">
                    <figcaption>YOUR LEARNING COMPANION</figcaption>
                </figure>

                <p>StudySpace is a student-focused platform designed to provide useful academic resources and support independent learning.</p>

                <h3>Our Resources</h3>
                <p class="small-title">CATEGORIES</p>
                <p>Programming</p>
                <p>Technology</p>
                <p>Design</p>
                <p>Database</p>

                <h3>Our Goal</h3>
                <p>Making learning accessible, organised and engaging for every student.</p>
            </aside>

        </div>
    </main>

    <footer class="footer">
        <p>StudySpace | Student Learning Resource Platform</p>
        <p>Learn something new every day.</p>
        <small> 2026 StudySpace. All rights reserved.</small>
    </footer>

    

</body>
</html>
