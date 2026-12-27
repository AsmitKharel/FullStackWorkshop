<?php
require 'session_config.php';
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

if ($filter !== '' && filter_var($filter, FILTER_VALIDATE_INT) === false) {
    $filter = '';
}

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'Course.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'Course.CategoryID = :filter';
    $params['filter'] = $filter;
}

$sql = ' FROM Course
         JOIN Category ON Course.CategoryID = Category.CategoryID';

if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$stmt = $pdo->prepare('SELECT COUNT(*)' . $sql);
$stmt->execute($params);
$totalRows = $stmt->fetchColumn();

$totalPages = max(1, ceil($totalRows / $perPage));

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare(
    'SELECT Course.CourseID, Course.CourseName, Course.Description,
            Course.Duration, Course.MainImage, Category.CategoryName
     ' . $sql . '
     ORDER BY Course.CourseID DESC
     LIMIT :limit OFFSET :offset'
);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$rows = $stmt->fetchAll();

$categoryStmt = $pdo->query(
    'SELECT CategoryID, CategoryName FROM Category ORDER BY CategoryName'
);
$categories = $categoryStmt->fetchAll();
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
                <a href="add.php">Add Course</a>
                <a href="logout.php">Logout</a>
            </div>
        </nav>
    </header>

    <main>
        <div class="main-layout">
            <div class="content">

                <section id="course">

                    <form method="get">
                        <input type="text" name="q"
                               placeholder="Search courses..."
                               value="<?= htmlspecialchars($search) ?>">

                        <select name="filter">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= (int) $category['CategoryID'] ?>"
                                    <?= $filter == $category['CategoryID'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category['CategoryName']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit">Search</button>
                    </form>

                    <?php if (count($rows) > 0): ?>
                        <?php foreach ($rows as $course): ?>
                            <article class="card">

                                <?php if (!empty($course['MainImage'])): ?>
                                    <img src="uploads/<?= rawurlencode($course['MainImage']) ?>"
                                         alt="">
                                <?php endif; ?>

                                <h2><?= htmlspecialchars($course['CourseName']) ?></h2>
                                <p><?= htmlspecialchars($course['Description'] ?? '') ?></p>
                                <p>Category: <?= htmlspecialchars($course['CategoryName']) ?></p>
                                <p>Duration: <?= htmlspecialchars($course['Duration'] ?? '') ?></p>

                                <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                                <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No records found.</p>
                    <?php endif; ?>

                    <?php if ($totalPages > 1): ?>
                        <div>
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <a href="?<?= htmlspecialchars(http_build_query([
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
