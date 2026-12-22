<?php
// One course card. Needs $course. Set $showActions = true to show Edit / Delete.
$showActions = $showActions ?? false;
?>
<article class="card">
  <img src="<?= htmlspecialchars(courseImageSrc($course['image'])) ?>"
       alt="<?= htmlspecialchars(!empty($course['image']) ? $course['alt_text'] : '') ?>"
       width="400" height="260">
  <div class="card-body">
    <h3><?= htmlspecialchars($course['title']) ?></h3>
    <p><?= htmlspecialchars($course['description'] ?? '') ?></p>
    <div class="card-tags">
      <span class="tag"><?= htmlspecialchars($course['level_name']) ?></span>
      <span class="tag tag-alt"><?= htmlspecialchars(formatDuration((int) $course['length_weeks'])) ?></span>
      <span class="tag tag-alt"><?= htmlspecialchars($course['subject_name']) ?></span>
    </div>
    <?php if ($showActions): ?>
    <div class="card-actions">
      <a href="edit.php?id=<?= (int) $course['course_id'] ?>"
         aria-label="Edit <?= htmlspecialchars($course['title']) ?>">Edit</a>
      <a href="delete.php?id=<?= (int) $course['course_id'] ?>"
         aria-label="Delete <?= htmlspecialchars($course['title']) ?>">Delete</a>
    </div>
    <?php endif; ?>
  </div>
</article>
