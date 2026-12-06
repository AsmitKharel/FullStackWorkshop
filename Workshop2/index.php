<?php

require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Machine Learning",
        "description" => "Discover how computers identify patterns, analyse data, and make predictions.",
        "category" => "Intermediate",
        "length" => "4 weeks"
    ],
    [
        "title" => "Object Oriented Programming",
        "description" => "Learn classes, objects, inheritance, polymorphism, and encapsulation.",
        "category" => "Beginner",
        "length" => "3 weeks"
    ],
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS, and JavaScript while building responsive websites.",
        "category" => "Beginner",
        "length" => "6 weeks"
    ],
    [
        "title" => "Database Management",
        "description" => "Explore relational databases, SQL queries, and database design.",
        "category" => "Beginner",
        "length" => "4 weeks"
    ],
    [
        "title" => "Artificial Intelligence",
        "description" => "Explore AI applications, neural networks, and intelligent systems.",
        "category" => "Advanced",
        "length" => "5 weeks"
    ],
    [
        "title" => "Cybersecurity Fundamentals",
        "description" => "Learn encryption, network security, and common cyber threats.",
        "category" => "Beginner",
        "length" => "3 weeks"
    ],
    [
        "title" => "Cloud Computing",
        "description" => "Discover cloud infrastructure, virtual machines, and storage services.",
        "category" => "Intermediate",
        "length" => "4 weeks"
    ],
    [
        "title" => "Data Science and Analytics",
        "description" => "Learn Python, data visualisation, statistics, Pandas, and NumPy.",
        "category" => "Intermediate",
        "length" => "5 weeks"
    ]
];
    $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
    $courseSummary = getCourseSummary($featuredCourses);
    $totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Brainscape</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <header id="home">
        <nav>
            <h1><a href="#home" class="logo">BrainScape</a></h1>

            <div class="nav-links">
                <a href="#home">Home</a>
                <a href="#course">Enrolled Classes</a>
                <a href="#course">Browse New Courses</a>
                <a href="#resources">Explore Resources</a>
                <a href="#sidebar">Learning Corner</a>
                <a href="#account">Account</a>
            </div>
        </nav>
    </header>

    <main>
        <div class="main-layout">
            <div class="content">

                <section id="course">
                    <?php foreach ($featuredCourses as $course): ?>
                    <article class="card">
                        <h2><?= $course["title"] ?></h2>
                        <h2><?= $course["description"] ?></h2> 
                        <h2><?= $course["category"] ?></h2>   
                    </article>
                    <?php endforeach; ?>
                </section>
                <section>
                    <h2>Beginner Courses</h2>
                    <?php foreach($beginnerCourses as $course):?>
                        <article class="card">
                            <h2><?= $course["title"] ?></h2>
                            <h2><?= $course["description"] ?></h2> 
                            <h2><?= $course["category"] ?></h2>   
                        </article>
                    <?php endforeach; ?>
                </section>
                <section>
                    <h2>Courses at a glance</h2>
                    <ul>
                        <?php foreach ($courseSummary as $summary): ?>
                            <li><?= $summary ?></li>
                        <?php endforeach ?>
                    </ul>
                </section>

                <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
            </div>

            <aside id="sidebar">

                <h2>Learning Corner</h2>
                <section>
                    <h3>Daily Learning Tips</h3>
                    <p>
                        Practice everyday, Even if its just for 10 mins.
                    </p>
                </section>

                <section>
                    <h3>Quick Resourses</h3>
                    <a href="https://www.w3schools.com/">W3Schools</a>
                </section>

                <section>
                    <h3>Today's Goals</h3>
                    <ul>
                        <li>Complete one exersise</li>
                        <li>Read One Tutorial</li>
                        <li>Review previous lessons</li>
                    </ul>
                </section>

            </aside>

        </div>
        <section id="resources">
            <h2>Featured Learning Resources</h2>
            <div id="resource-grid">
            <article class="resource-card">
                <figure>
                    <img src="assets/python.jpg" alt="Python Programming Language">
                    <figcaption>Learn Python Programming</figcaption>
                </figure>
                <h3>Python For Beginners</h3>
                <p>Start learning Python, from basic to advanced</p>
            </article>
            <article class="resource-card">
                <figure>
                    <img src="assets/WebDev.jpg" alt="Web Development">
                    <figcaption>Learn Web Development</figcaption>
                </figure>
                <h3>Web Development for beginners</h3>
                <p>From writing basic html and css to fully fletched websites</p>
            </article>
            <article class="resource-card">
                <figure>
                    <img src="assets/database.jpg" alt="Database Management">
                    <figcaption>Learn Database Queries</figcaption>
                </figure>
                <h3>Database Management for beginners</h3>
                <p>Learn to manage a database from scratch</p>
            </article>
        </div>
        </section>
        <section id="media">
            <h2>Learning Media</h2>
            <article>
                <h3>HTML and CSS</h3>
                <video controls>
                    <source src="assets/video.mp4" type="video/mp4">
                        Your browser does not support the video type.
                </video>
            </article>
            <article>
                <h3>FAH</h3>
                <audio controls>
                    <source src="assets/fah.mp3" type="audio/mpeg">
                        Your browser does not support this audio type.
                </audio>
            </article>
        </section>
    </main>

    <footer id="account">
        <p> Brainscape - Student Learning Resource Platform </p>
        <p> Learn and remove the L </p>
        <p> Asmit Kharel </p>
    </footer>
</body>
</html>
