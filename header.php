<?php
// Shared top of every page. Set $pageTitle before including this file.
// Week 5: the menu needs to know who is logged in, so load the session rules once.
require_once __DIR__ . '/session_config.php';
$pageTitle = $pageTitle ?? 'ZeNX-Learning';
$loggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="author" content="Genish">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <div>
      <h1><a href="index.php#home">ZeNX-<span>Learning</span></a></h1>
      <p class="tagline">It's now or never.</p>
    </div>
    <nav aria-label="Main navigation">
      <ul>
        <li><a href="index.php#home">Home</a></li>
        <li><a href="index.php#courses">Courses</a></li>
        <li><a href="add.php">Add Course</a></li>
        <li><a href="index.php#tutorials">Tutorials</a></li>
        <li><a href="index.php#media">Media</a></li>
        <li><a href="index.php#resources">Resources</a></li>
        <li><a href="index.php#contact">Contact</a></li>
        <?php if ($loggedIn): ?>
        <li><a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
        <?php else: ?>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>
