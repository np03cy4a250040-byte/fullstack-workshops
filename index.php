<?php
  require_once 'functions.php';
  require_once 'functions.php';

    $featuredCourses = [
    [
      "title"       => "HTML Basics",
      "description" => "Learn how to build web pages.",
      "image"       => "images/html.svg",
      "alt"         => "Angle brackets and a slash representing HTML code",
      "category"    => ["Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
      "title"       => "Introduction to CSS",
      "description" => "Add colors, fonts, and layouts.",
      "image"       => "images/css.svg",
      "alt"         => "Colourful circle, square and triangle representing CSS design",
      "category"    => ["Level" => "Beginner", "Length" => "5 weeks"]
    ],
    [
      "title"       => "Beginner JavaScript", 
      "description" => "Make your pages interactive.",
      "image"       => "images/js.svg",
      "alt"         => "Curly braces around a dot representing JavaScript",
      "category"    => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
      "title"       => "PHP for the Web",
      "description" => "Build dynamic pages with arrays and functions.",
      "image"       => "images/php.svg",
      "alt"         => "A blue oval with the letters PHP",
      "category"    => ["Level" => "Intermediate", "Length" => "8 weeks"]
    ]
  ];

  // Task 3 + 4: results come from the functions
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="author" content="Genish">
  <title>ZeNx-Learning |  Work hard today for a brighter tomorrow!</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
      <header class="site-header">
    <div>
      <h1><a href="#home">ZeNX-<span>Learning</span></a></h1>
      <p class="tagline">It's now or never.</p>
    </div>
    <nav aria-label="Main navigation">
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#tutorials">Tutorials</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <div class="page">

    <main>

      <section id="home">
        <h2>Welcome to ZeNX-Learning</h2>
        <p>ZeNX-Learning is a friendly platform where you can pick up new skills one small step at a time.</p>

        <figure>
          <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Victoria_Hall_Wolverhampton_%28Roger_Kidd%29.jpg" alt="University of Wolverhampton student residence tower seen from Railway Drive">
          <figcaption>University of Wolverhampton</figcaption>
        </figure>
      </section>

      <section id="courses">
        <h2>Popular Courses</h2>

        <div class="course-grid">
          <?php foreach ($featuredCourses as $course): ?>
          <article class="course-card">
            <img class="card-art" src="<?= $course['image'] ?>" alt="<?= $course['alt'] ?>">
            <div class="course-body">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span class="level"><?= $course["category"]["Level"] ?></span>
              <a href="#" class="btn">Start course</a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>

        <h2 class="sub-heading">Beginner Courses</h2>

        <div class="course-grid">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="course-card">
            <img class="card-art" src="<?= $course['image'] ?>" alt="<?= $course['alt'] ?>">
            <div class="course-body">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span class="level"><?= $course["category"]["Level"] ?></span>
              <a href="#" class="btn">Start course</a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>

        <h2 class="sub-heading">Course at a glance</h2>

        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>

        <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
      </section>

      <section id="tutorials">
        <h2>Latest Tutorials</h2>

        <div class="tutorial-list">
          <article>
            <h3>How to Create a Simple Web Page</h3>
            <p class="posted">Posted on 20 November 2026</p>
            <p>Follow these steps to write your first HTML file and open it in a browser.</p>
          </article>

          <article>
            <h3>Study Tips for Beginners</h3>
            <p class="posted">Posted on 15 November 2026</p>
            <p>Short, regular study sessions work better than long, rare ones.</p>
          </article>
        </div>
      </section>

      <section id="media">
        <h2>Video and Audio Lessons</h2>

        <h3>Video: Sample Clip</h3>
        <video controls preload="metadata">
          <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
          Your browser does not support the video element.
        </video>

        <h3>Audio: Sample Sound</h3>
        <audio controls preload="metadata">
          <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3" type="audio/mpeg">
          Your browser does not support the audio element.
        </audio>
      </section>

      <section id="resources">
        <h2>Resources</h2>
        <p>Download for free to support your learning.</p>

        <ul class="resource-list">
          <li><a href="#">HTML cheat sheet (PDF)</a></li>
          <li><a href="#">CSS Flexbox and Grid guide (PDF)</a></li>
          <li><a href="#">Weekly study planner (PDF)</a></li>
        </ul>
      </section>

    </main>

    <aside>
      <h2>Quick Info</h2>

      <div class="info-card">
        <h3>Study Tips</h3>
        <ul class="check-list">
          <li>Believe in yourself and your goals.</li>
          <li>Make a daily study schedule.</li>
          <li>Give your mind time to relax.</li>
          <li> Work hard today for a brighter tomorrow!</li>
        </ul>
      </div>

      <div class="info-card links">
        <h3>Useful Links</h3>
        <ul class="link-list">
          <li><a href="#">Course Schedule</a></li>
          <li><a href="#">Student Forum</a></li>
          <li><a href="#">Help Center</a></li>
        </ul>
      </div>
    </aside>

  </div>

  <footer id="contact">
    <div class="footer-grid">
      <div>
        <h3>ZeNX-Learning</h3>
        <p> Work hard today for a brighter tomorrow!</p>
      </div>
      <div>
        <h3>Quick Links</h3>
        <p><a href="#home">Home</a><br><a href="#courses">Courses</a><br><a href="#media">Media</a></p>
      </div>
      <div>
        <h3>Contact Us</h3>
        <p>Email: <a href="mailto:genish@example.com">genish@example.com</a></p>
      </div>
    </div>
    <p class="copyright">&copy; 2026 ZeNX-Learning. All rights reserved. University photo: Roger Kidd, CC BY-SA 2.0, via Wikimedia Commons.</p>
  </footer>

</body>
</html>