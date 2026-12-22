<?php
// The add / edit form. Needs: $values, $errors, $levels, $subjects, $buttonText.
// Optional: $currentImage (shown when editing a course that already has an image).
$currentImage = $currentImage ?? null;
?>
<?php if ($errors): ?>
  <ul class="errors" role="alert">
    <?php foreach ($errors as $error): ?>
      <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="course-form" novalidate>
  <div class="form-row">
    <label for="title">Title</label>
    <input type="text" id="title" name="title" maxlength="150" required
           value="<?= htmlspecialchars($values['title']) ?>">
  </div>

  <div class="form-row">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" maxlength="2000" required><?= htmlspecialchars($values['description']) ?></textarea>
  </div>

  <div class="form-split">
    <div class="form-row">
      <label for="level_id">Level</label>
      <select id="level_id" name="level_id" required>
        <option value="">Choose a level</option>
        <?php foreach ($levels as $level): ?>
          <option value="<?= (int) $level['level_id'] ?>"
            <?= (string) $level['level_id'] === (string) $values['level_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($level['level_name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-row">
      <label for="subject_id">Subject</label>
      <select id="subject_id" name="subject_id" required>
        <option value="">Choose a subject</option>
        <?php foreach ($subjects as $subject): ?>
          <option value="<?= (int) $subject['subject_id'] ?>"
            <?= (string) $subject['subject_id'] === (string) $values['subject_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($subject['subject_name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-row">
      <label for="length_weeks">Length (weeks)</label>
      <input type="number" id="length_weeks" name="length_weeks" min="1" max="52" required
             value="<?= htmlspecialchars($values['length_weeks']) ?>">
    </div>
  </div>

  <?php if ($currentImage): ?>
    <div class="form-row">
      <p>Current image:</p>
      <img class="current-image" src="<?= htmlspecialchars(courseImageSrc($currentImage)) ?>"
           alt="Current course image" width="200">
    </div>
  <?php endif; ?>

  <div class="form-row">
    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
    <small>If the form shows an error, choose the image again.</small>
  </div>

  <div class="form-row">
    <label for="alt_text">Image description (for screen readers, optional)</label>
    <input type="text" id="alt_text" name="alt_text" maxlength="255"
           value="<?= htmlspecialchars($values['alt_text']) ?>">
  </div>

  <div class="form-actions">
    <button class="btn" type="submit"><?= htmlspecialchars($buttonText) ?></button>
    <a href="index.php">Cancel</a>
  </div>
</form>
