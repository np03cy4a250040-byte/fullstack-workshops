<?php
// The form used by add.php and edit.php.
// Expects: $errors, $title, $description, $length, $levelId, $levels, $buttonText
// Optional: $currentImage (edit.php only)
?>
<?php if ($errors): ?>
<ul class="errors">
  <?php foreach ($errors as $error): ?>
  <li><?= htmlspecialchars($error) ?></li>
  <?php endforeach; ?>
</ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="100"
         value="<?= htmlspecialchars($title) ?>">

  <label for="description">Description</label>
  <input type="text" id="description" name="description" maxlength="255"
         value="<?= htmlspecialchars($description) ?>">

  <label for="length">Length (weeks)</label>
  <input type="number" id="length" name="length" min="1" max="52"
         value="<?= htmlspecialchars((string) $length) ?>">

  <label for="level">Level</label>
  <select id="level" name="level">
    <option value="">Choose a level</option>
    <?php foreach ($levels as $level): ?>
    <option value="<?= (int) $level['LevelID'] ?>"
      <?= (string) $levelId === (string) $level['LevelID'] ? 'selected' : '' ?>>
      <?= htmlspecialchars($level['LevelName']) ?>
    </option>
    <?php endforeach; ?>
  </select>

  <?php if (!empty($currentImage)): ?>
  <div class="current-image">
    <p>Current image (upload a new one to replace it):</p>
    <img src="uploads/<?= rawurlencode($currentImage) ?>" alt="Current course image">
  </div>
  <?php endif; ?>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file"
         accept="image/jpeg,image/png,image/webp">

  <button type="submit"><?= htmlspecialchars($buttonText) ?></button>
  <a class="cancel-link" href="index.php">Cancel</a>
</form>
