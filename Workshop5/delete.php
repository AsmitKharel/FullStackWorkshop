<?php
require 'session_config.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, MainImage
     FROM Course
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $stmt = $pdo->prepare(
            'DELETE FROM Course WHERE CourseID = :id'
        );

        $stmt->execute(['id' => $id]);

        if (!empty($course['MainImage'])) {
            $path = __DIR__ . '/uploads/' . basename($course['MainImage']);

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>

<h2>Delete Course</h2>

<p>
    Are you sure you want to delete
    <?= htmlspecialchars($course['CourseName']) ?>?
</p>

<?php if ($error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
    <button type="submit">Confirm Delete</button>
</form>

<a href="index.php">Cancel</a>
