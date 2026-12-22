<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT course_id, title, image FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    http_response_code(404);
    exit('Record not found.');
}

$resources = countCourseResources($pdo, $id);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM courses WHERE course_id = :id');
        $del->execute(['id' => $id]);

        deleteUploadedImage($record['image']); // after the DELETE worked

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}

$pageTitle = 'Delete course – Kopila';
require __DIR__ . '/header.php';
?>

  <main class="container form-page">
    <h1>Delete course</h1>

    <?php if ($error): ?>
      <p class="errors" role="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <p>Are you sure you want to delete
      <strong><?= htmlspecialchars($record['title']) ?></strong>?</p>

    <?php if ($resources['materials'] > 0 || $resources['media'] > 0): ?>
      <p class="warning">
        This will also delete its <?= $resources['materials'] ?> material(s)
        and <?= $resources['media'] ?> media item(s).
      </p>
    <?php endif; ?>

    <form method="post" class="form-actions">
      <button class="btn btn-danger" type="submit">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </form>
  </main>

<?php require __DIR__ . '/footer.php'; ?>
