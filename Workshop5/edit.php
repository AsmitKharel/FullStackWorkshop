<?php
require 'session_config.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description, Duration, CategoryID, MainImage
     FROM Course
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    exit('Record not found.');
}

$CourseName = $course['CourseName'];
$Description = $course['Description'];
$Duration = $course['Duration'];
$CategoryID = $course['CategoryID'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $CourseName = trim($_POST['CourseName'] ?? '');
    $Description = trim($_POST['Description'] ?? '');
    $Duration = trim($_POST['Duration'] ?? '');
    $CategoryID = trim($_POST['CategoryID'] ?? '');

    if ($CourseName === '') {
        $errors[] = 'Course name is required.';
    }
    if (mb_strlen($CourseName, 'UTF-8') > 250) {
        $errors[] = 'Course name cannot exceed 250 characters.';
    }

    if ($Description === '') {
        $errors[] = 'Description is required.';
    }
    if (strlen($Description) > 65535) {
        $errors[] = 'Description is too long.';
    }

    if ($Duration === '') {
        $errors[] = 'Duration is required.';
    }
    if (mb_strlen($Duration, 'UTF-8') > 50) {
        $errors[] = 'Duration cannot exceed 50 characters.';
    }

    $category = filter_var($CategoryID, FILTER_VALIDATE_INT);

    if ($CategoryID === '' || $category === false || $category < 1) {
        $errors[] = 'Please enter a valid Category ID.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT CategoryID FROM Category WHERE CategoryID = :id'
        );
        $stmt->execute(['id' => $category]);

        if (!$stmt->fetch()) {
            $errors[] = 'Category does not exist.';
        }
    }

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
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
                'UPDATE Course
                 SET CourseName = :name,
                     Description = :description,
                     Duration = :duration,
                     CategoryID = :category,
                     MainImage = COALESCE(:image, MainImage)
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'name' => $CourseName,
                'description' => $Description,
                'duration' => $Duration,
                'category' => $CategoryID,
                'image' => $imageFile,
                'id' => $id
            ]);

            if ($imageFile !== null && !empty($course['MainImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($course['MainImage']);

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
            $errors[] = 'The record could not be updated. Please try again.';
        }
    }
}
?>

<?php if ($errors): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <label for="CourseName">Course Name</label>
    <input type="text" id="CourseName" name="CourseName"
           value="<?= htmlspecialchars($CourseName) ?>">

    <label for="Description">Description</label>
    <textarea id="Description" name="Description"><?= htmlspecialchars($Description) ?></textarea>

    <label for="Duration">Duration</label>
    <input type="text" id="Duration" name="Duration"
           value="<?= htmlspecialchars($Duration) ?>">

    <label for="CategoryID">Category ID</label>
    <input type="number" id="CategoryID" name="CategoryID"
           value="<?= htmlspecialchars($CategoryID) ?>">

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">

    <button type="submit">Save changes</button>
</form>
