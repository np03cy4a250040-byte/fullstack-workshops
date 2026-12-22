<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, LengthWeeks, LevelID, CourseImage
     FROM course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$levels = $pdo->query('SELECT LevelID, LevelName FROM level ORDER BY LevelID')->fetchAll();
$validLevelIds = array_map('intval', array_column($levels, 'LevelID'));

// Start with the saved values
$errors = [];
$title = $record['Title'];
$description = $record['Description'];
$length = $record['LengthWeeks'];
$levelId = $record['LevelID'];
$currentImage = $record['CourseImage'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $length = trim($_POST['length'] ?? '');
    $levelId = trim($_POST['level'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }
    if ($description === '' || mb_strlen($description) > 255) {
        $errors[] = 'Description is required and must be 255 characters or fewer.';
    }

    $lengthValue = filter_var($length, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 52],
    ]);
    if ($lengthValue === false) {
        $errors[] = 'Length must be a whole number of weeks from 1 to 52.';
    }

    $levelValue = filter_var($levelId, FILTER_VALIDATE_INT);
    if ($levelValue === false || !in_array($levelValue, $validLevelIds, true)) {
        $errors[] = 'Choose a level from the list.';
    }

    // ---- Part 2: secure image upload ----
    $maxSize = 2 * 1024 * 1024; // 2 MB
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
                'UPDATE course
                 SET Title = :title, Description = :description,
                     LengthWeeks = :length, LevelID = :level,
                     CourseImage = COALESCE(:image, CourseImage)
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'length' => $lengthValue,
                'level' => $levelValue,
                'image' => $imageFile, // NULL keeps the current image
                'id' => $id,
            ]);

            // A new image was saved: remove the old file
            if ($imageFile !== null && !empty($record['CourseImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['CourseImage']);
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

$pageTitle = 'Edit Course | ZeNX-Learning';
$buttonText = 'Save changes';
require __DIR__ . '/header.php';
?>

  <div class="form-page">
    <section>
      <h2>Edit Course</h2>
      <?php require __DIR__ . '/course-form.php'; ?>
    </section>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
