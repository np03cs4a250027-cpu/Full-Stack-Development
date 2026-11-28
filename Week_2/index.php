<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudySpace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <? require_once 'data.php'?>
    <?php

        $resources = [
    [
      "Category Label"=>"Programming",
      "title" => "Web Development",
      "description" => " Learn HTML, CSS and JavaScript to create interactive and responsive websites.",
      "image" => "3.jfif",
      "alt" => "Types of coding in the background",
      "category" => [
        "title_length" => 11,
      ],
      "Beginner_Courses" => "Beginner"
    ],

    [
      "Category Label"=>"Database",
      "title" => "Database Systems",
      "description" => "Understand databases, SQL queries and data management.",
      "image" => "4.jfif",
      "alt" => "Database icon",
      "category" => [
        "title_length" => 8,
      ],
      "Beginner_Courses" => "Beginner"
    ],

    [
      "Category Label"=>"Technology",
      "title" => "Artificial Intelligence ",
      "description" => " Explore AI concepts, machine learning and new technologies.",
      "image" => "5.webp",
      "alt" => "Icons related to AI ",
      "category" => [
        "title_length" => 10,
      ],
      "Beginner_Courses" => "Intermediate"
    ],

    [
      "Category Label"=>"Security",
      "title" => "Cyber Security",
      "description" => "Learn about online safety, networks and information security.",
      "image" => "6.jfif",
      "alt" => "Security icon ",
      "category" => [
        "title_length" => 8,
      ],
      "Beginner_Courses" => "Intermediate"
    ],
     [
      "Category Label"=>"Design",
      "title" => "UI/UX Design",
      "description" => "Discover user experience principles and interface design.",
      "image" => "7.jfif",
      "alt" => "UI/UX Design icon ",
      "category" =>[
        "title_length" => 6,
      ],
      "Beginner_Courses" => "Intermediate"
    ]
];
    ?>
    <header class="header">
        <strong>StudySpace</strong>
        <nav>
            <ul>
                <li><a href="#about">About</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#modules">Modules</a></li>
                <li><a href="#media">Media</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">

        <div class="main-layout">

            <div class="content">

                <section class="hero" id="about">
                    <figure>
                        <img src="1.jfif">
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

    <div class="resource-grid">

        <?php foreach ($resources as $resource): ?>

            <article class="card">
                <img src="<?= $resource['image'] ?>">

                <div class="card-body">
                    <p class="meta">
                        <?=($resource['Category Label']) ?>
                    </p>

                    <h3><?= $resource['title'] ?></h3>

                    <p><?= $resource['description'] ?></p>

                    <a href="#modules">READ MORE</a>
                </div>
            </article>

        <?php endforeach; ?>

    

    </div>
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
                                <source src="vid.mp4" type="video/mp4">
                                Your browser does not support video.
                            </video>
                        </article>

                        <article class="media-card">
                            <h3>Audio Learning</h3>
                            <p>Listen to an audio sample while studying.</p>
                            <audio controls>
                                <source src="music.mp3" type="audio/mpeg">
                                Your browser does not support audio.
                            </audio>
                        </article>

                    </div>
                </section>

            </div>

            <aside class="sidebar">
                <h2>ABOUT</h2>

                <figure>
                    <img src="2.jfif">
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
