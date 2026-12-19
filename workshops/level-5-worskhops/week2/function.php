<?php
/*
 * functions.php
 * Reusable functions for the Kopila learning platform.
 */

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
?>
