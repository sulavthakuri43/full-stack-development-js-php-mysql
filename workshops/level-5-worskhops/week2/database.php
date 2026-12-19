<?php
require 'function.php';


$featuredCourses = [
    [
        "title" => "Grade 8 Science Foundations",
        "description" => "Physics, chemistry and biology explained with diagrams and simple experiments.",
        "image" => "images/science.svg",
        "alt" => "A glass flask filled with green liquid",
        "category" => ["Level" => "Beginner", "Length" => "6 weeks", "Subject" => "Science"]
    ],
    [
        "title" => "Algebra Made Simple",
        "description" => "Equations, expressions and worked examples, one small step at a time.",
        "image" => "images/math.svg",
        "alt" => "Maths symbols including plus, minus, a triangle and a circle",
        "category" => ["Level" => "Beginner", "Length" => "4 weeks", "Subject" => "Mathematics"]
    ],
    [
        "title" => "English Essay Writing",
        "description" => "Plan, draft and polish clear essays with a reusable writing checklist.",
        "image" => "images/language.svg",
        "alt" => "An open book with lines of text on both pages",
        "category" => ["Level" => "Intermediate", "Length" => "5 weeks", "Subject" => "English"]
    ],
    [
        "title" => "Nepal and the World: History",
        "description" => "Timelines and summaries that connect national and world history.",
        "image" => "images/history.svg",
        "alt" => "A classical building with columns",
        "category" => ["Level" => "Intermediate", "Length" => "3 weeks", "Subject" => "Social studies"]
    ],
    [
        "title" => "Study Skills Essentials",
        "description" => "Plan, practise and review: habits that help you remember more.",
        "image" => "images/hero.svg",
        "alt" => "A sprout with green leaves and a pink bud growing from a book",
        "category" => ["Level" => "Beginner", "Length" => "1 week", "Subject" => "Study skills"]
    ]
];


$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>