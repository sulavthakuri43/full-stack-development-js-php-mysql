<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$levels   = getLevels($pdo);
$subjects = getSubjects($pdo);

$errors = [];
$values = [
    'title' => '', 'description' => '', 'alt_text' => '',
    'level_id' => '', 'subject_id' => '', 'length_weeks' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. check the text fields
    [$values, $errors] = validateCourseInput($_POST, $levels, $subjects);

    // 2. check and save the image (only runs the move when there are no errors)
    [$imageFile, $imagePath] = saveCourseImage($_FILES['file'] ?? null, $errors);

    // 3. save to the database
    if (!$errors) {
        try {
            $altText = $values['alt_text'] !== '' ? $values['alt_text'] : $values['title'];
            $stmt = $pdo->prepare(
                'INSERT INTO courses (title, description, image, alt_text, level_id, length_weeks, subject_id)
                 VALUES (:title, :description, :image, :alt_text, :level_id, :length_weeks, :subject_id)'
            );
            $stmt->execute([
                'title'        => $values['title'],
                'description'  => $values['description'],
                'image'        => $imageFile, // NULL when no file was chosen
                'alt_text'     => $altText,
                'level_id'     => (int) $values['level_id'],
                'length_weeks' => (int) $values['length_weeks'],
                'subject_id'   => (int) $values['subject_id'],
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath); // do not keep a file with no database row
            }
            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Add a course – Kopila';
$buttonText = 'Add course';
require __DIR__ . '/header.php';
?>

  <main class="container form-page">
    <h1>Add a course</h1>
    <?php require __DIR__ . '/course-form.php'; ?>
  </main>

<?php require __DIR__ . '/footer.php'; ?>
