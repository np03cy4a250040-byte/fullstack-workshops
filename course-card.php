<?php // One course card. Expects a $course row from the database. ?>
<article class="course-card">
  <?php if (!empty($course['CourseImage'])): ?>
  <img class="card-art" src="uploads/<?= rawurlencode($course['CourseImage']) ?>" alt="<?= htmlspecialchars($course['AltText'] ?? $course['Title']) ?>">
  <?php elseif (!empty($course['ImagePath'])): ?>
  <img class="card-art" src="<?= htmlspecialchars($course['ImagePath']) ?>" alt="<?= htmlspecialchars($course['AltText'] ?? $course['Title']) ?>">
  <?php endif; ?>
  <div class="course-body">
    <h3><?= htmlspecialchars($course['Title']) ?></h3>
    <p><?= htmlspecialchars($course['Description']) ?></p>
    <span class="level"><?= htmlspecialchars($course['LevelName']) ?></span>
    <a href="#" class="btn">Start course</a>
    <div class="card-actions">
      <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
      <a class="danger" href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
    </div>
  </div>
</article>
