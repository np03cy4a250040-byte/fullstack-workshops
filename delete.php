<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, Title, CourseImage FROM course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM course WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        // The row is gone: remove its image file too
        if (!empty($record['CourseImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['CourseImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted. It may still have resources or tutorials.';
    }
}

$pageTitle = 'Delete Course | ZeNX-Learning';
require __DIR__ . '/header.php';
?>

  <div class="form-page">
    <section>
      <h2>Delete Course</h2>
      <?php if ($error): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>
      <p>Are you sure you want to delete
        <strong><?= htmlspecialchars($record['Title']) ?></strong>?</p>
      <form method="post">
        <button type="submit" class="danger-btn">Yes, delete</button>
        <a class="cancel-link" href="index.php">Cancel</a>
      </form>
    </section>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
