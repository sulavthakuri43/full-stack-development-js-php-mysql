<?php
/*
 * functions.php
 * Reusable functions for the Kopila learning platform.
 * Only functions live in this file: no HTML, no data, no page output.
 */

/* ---------- Week 2 functions (work on arrays) ---------- */

// Turns a number into text: 6 -> "6 weeks", 1 -> "1 week".
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keeps only the courses at one level (for example "Beginner").
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

// Builds a list of text lines such as "Algebra Made Simple (4 weeks)".
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
        $courses
    );
}

// Adds up the length of every course and returns one number.
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}

/* ---------- Week 4 functions (database and uploads) ---------- */

// All levels, for dropdowns.
function getLevels(PDO $pdo) {
    $stmt = $pdo->prepare('SELECT level_id, level_name FROM levels ORDER BY level_id');
    $stmt->execute();
    return $stmt->fetchAll();
}

// All subjects, for dropdowns.
function getSubjects(PDO $pdo) {
    $stmt = $pdo->prepare('SELECT subject_id, subject_name FROM subjects ORDER BY subject_name');
    $stmt->execute();
    return $stmt->fetchAll();
}

// Every course, with the same "category" array shape used in week 2,
// so the week 2 functions above keep working with database data.
function getAllCourses(PDO $pdo) {
    $stmt = $pdo->prepare(
        'SELECT c.course_id, c.title, c.description, c.image, c.alt_text,
                c.length_weeks, l.level_name, s.subject_name
         FROM courses c
         INNER JOIN levels l   ON c.level_id   = l.level_id
         INNER JOIN subjects s ON c.subject_id = s.subject_id
         ORDER BY c.course_id'
    );
    $stmt->execute();
    return array_map(
        fn($row) => $row + [
            'category' => [
                'Level'   => $row['level_name'],
                'Length'  => formatDuration((int) $row['length_weeks']),
                'Subject' => $row['subject_name'],
            ],
        ],
        $stmt->fetchAll()
    );
}

// Counts the materials and media that belong to one course.
function countCourseResources(PDO $pdo, $courseId) {
    $materials = $pdo->prepare('SELECT COUNT(*) FROM materials WHERE course_id = :id');
    $materials->execute(['id' => $courseId]);
    $media = $pdo->prepare('SELECT COUNT(*) FROM media WHERE course_id = :id');
    $media->execute(['id' => $courseId]);
    return [
        'materials' => (int) $materials->fetchColumn(),
        'media'     => (int) $media->fetchColumn(),
    ];
}

// Works out which image file to show.
// Old sample images are stored as "images/x.svg"; uploads are stored as a file name.
function courseImageSrc($image) {
    if (empty($image)) {
        return 'images/hero.svg'; // placeholder when a course has no image
    }
    if (strpos($image, 'images/') === 0) {
        return $image;
    }
    return 'uploads/' . rawurlencode(basename($image));
}

// Checks the text fields of the add/edit form.
// Returns [$values, $errors].
function validateCourseInput($post, $levels, $subjects) {
    $text = fn($key) => is_string($post[$key] ?? null) ? trim($post[$key]) : '';

    $values = [
        'title'        => $text('title'),
        'description'  => $text('description'),
        'alt_text'     => $text('alt_text'),
        'level_id'     => $text('level_id'),
        'subject_id'   => $text('subject_id'),
        'length_weeks' => $text('length_weeks'),
    ];
    $errors = [];

    if ($values['title'] === '' || mb_strlen($values['title']) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }
    if ($values['description'] === '' || mb_strlen($values['description']) > 2000) {
        $errors[] = 'Description is required and must be 2000 characters or fewer.';
    }
    if (mb_strlen($values['alt_text']) > 255) {
        $errors[] = 'Image description must be 255 characters or fewer.';
    }

    $levelId = filter_var($values['level_id'], FILTER_VALIDATE_INT);
    if ($levelId === false || !in_array($levelId, array_map('intval', array_column($levels, 'level_id')), true)) {
        $errors[] = 'Please choose a valid level.';
    }

    $subjectId = filter_var($values['subject_id'], FILTER_VALIDATE_INT);
    if ($subjectId === false || !in_array($subjectId, array_map('intval', array_column($subjects, 'subject_id')), true)) {
        $errors[] = 'Please choose a valid subject.';
    }

    $weeks = filter_var(
        $values['length_weeks'],
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 52]]
    );
    if ($weeks === false) {
        $errors[] = 'Length must be a whole number from 1 to 52 weeks.';
    }

    return [$values, $errors];
}

// Secure image upload: checks size and real file type, then saves
// the file with a random name. Returns [$imageFile, $imagePath].
// Both are null when no image was chosen or something failed.
function saveCourseImage($file, &$errors) {
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']); // real type, not the file name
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

    return [$imageFile, $imagePath];
}

// Deletes an uploaded image file. Sample images in images/ are never deleted.
function deleteUploadedImage($image) {
    if (empty($image) || strpos($image, 'images/') === 0) {
        return;
    }
    $path = __DIR__ . '/uploads/' . basename($image);
    if (is_file($path)) {
        unlink($path);
    }
}
