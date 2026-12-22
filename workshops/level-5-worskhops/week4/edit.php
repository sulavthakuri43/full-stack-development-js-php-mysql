<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, title, description, image, alt_text, level_id, length_weeks, subject_id
     FROM courses WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    http_response_code(404);
    exit('Record not found.');
}

$levels   = getLevels($pdo);
$subjects = getSubjects($pdo);

$errors = [];
$values = [
    'title'        => $record['title'],
    'description'  => $record['description'],
    'alt_text'     => $record['alt_text'],
    'level_id'     => (string) $record['level_id'],
    'subject_id'   => (string) $record['subject_id'],
    'length_weeks' => (string) $record['length_weeks'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = validateCourseInput($_POST, $levels, $subjects);
    [$imageFile, $imagePath] = saveCourseImage($_FILES['file'] ?? null, $errors);

    if (!$errors) {
        try {
            $altText = $values['alt_text'] !== '' ? $values['alt_text'] : $values['title'];
            $stmt = $pdo->prepare(
                'UPDATE courses
                 SET title = :title,
                     description = :description,
                     alt_text = :alt_text,
                     level_id = :level_id,
                     length_weeks = :length_weeks,
                     subject_id = :subject_id,
                     image = COALESCE(:image, image)
                 WHERE course_id = :id'
            );
            $stmt->execute([
                'title'        => $values['title'],
                'description'  => $values['description'],
                'alt_text'     => $altText,
                'level_id'     => (int) $values['level_id'],
                'length_weeks' => (int) $values['length_weeks'],
                'subject_id'   => (int) $values['subject_id'],
                'image'        => $imageFile, // NULL keeps the current image
                'id'           => $id,
            ]);

            // A new image was saved: remove the old uploaded file.
            if ($imageFile !== null) {
                deleteUploadedImage($record['image']);
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Edit course – Kopila';
$buttonText = 'Save changes';
$currentImage = $record['image'];
require __DIR__ . '/header.php';
?>

  <main class="container form-page">
    <h1>Edit course</h1>
    <?php require __DIR__ . '/course-form.php'; ?>
  </main>

<?php require __DIR__ . '/footer.php'; ?>
