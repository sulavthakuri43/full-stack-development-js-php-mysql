<?php
// Shared top of every page. Set $pageTitle before including this file.
$pageTitle = $pageTitle ?? 'Kopila (कोपिला) – Free Learning Materials for Students';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <meta name="description" content="Kopila offers free notes, video lessons, audio tips, study resources and academic updates for students.">
  <meta name="keywords" content="Kopila, कोपिला, student resources, study notes, video lessons, academic updates, Nepal">
  <meta name="author" content="Kopila Learning">
  <meta name="robots" content="index, follow">
  <meta name="theme-color" content="#1f4d3a">
  <link rel="icon" href="images/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <header class="site-header">
    <div class="container header-inner">
      <a class="brand" href="index.php" aria-label="Kopila home">
        <img src="images/logo.svg" alt="Kopila logo: a green sprout with a pink bud" width="44" height="44">
        <span class="brand-text">
          <span class="brand-name">Kopila</span>
          <span class="brand-np" lang="ne">कोपिला</span>
        </span>
      </a>
      <nav class="main-nav" aria-label="Main navigation">
        <ul>
          <li><a href="index.php#courses">Courses</a></li>
          <li><a href="add.php">Add course</a></li>
          <li><a href="index.php#lesson">Video lesson</a></li>
          <li><a href="index.php#audio">Audio tips</a></li>
          <li><a href="index.php#materials">Materials</a></li>
          <li><a href="index.php#updates">Updates</a></li>
        </ul>
      </nav>
    </div>
  </header>
