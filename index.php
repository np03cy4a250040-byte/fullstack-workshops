<?php
require_once __DIR__ . '/functions.php';
require __DIR__ . '/connect.php';

// Part 2: search, filter and pagination
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');   // a LevelID, or '' for All
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
  $where[] = 'c.Title LIKE :search';
  $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
  $where[] = 'c.LevelID = :filter';
  $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM course c INNER JOIN level l ON c.LevelID = l.LevelID';

// 1. How many courses match? (this gives us the number of pages)
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// 2. Get only the courses for this page
$sql = 'SELECT c.CourseID, c.Title, c.Description, c.ImagePath, c.CourseImage,
               c.AltText, c.LengthWeeks, l.LevelName'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
  $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

// The levels for the filter drop-down
$levels = $pdo->query('SELECT LevelID, LevelName FROM level ORDER BY LevelID')->fetchAll();

// The Week 2 functions still work on the rows from the database
$beginnerCourses = getCoursesByLevel($courses, "Beginner");
$courseSummaries = getCourseSummaries($courses);
$totalWeeks      = getTotalWeeks($courses);

$pageTitle = 'ZeNx-Learning | Work hard today for a brighter tomorrow!';
require __DIR__ . '/header.php';
?>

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
        <p><a class="btn" href="add.php">Add Course</a></p>

        <form class="search-form" method="get" action="index.php#courses">
          <input type="search" name="q" placeholder="Search courses"
                 value="<?= htmlspecialchars($search) ?>">
          <select name="filter">
            <option value="">All levels</option>
            <?php foreach ($levels as $level): ?>
            <option value="<?= (int) $level['LevelID'] ?>"
              <?= $filter === (string) $level['LevelID'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($level['LevelName']) ?>
            </option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php#courses">Reset</a>
        </form>

        <?php if (!$courses): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <div class="course-grid">
          <?php foreach ($courses as $course): ?>
            <?php include __DIR__ . '/course-card.php'; ?>
          <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Course pages">
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php
              $linkParams = ['page' => $i];
              if ($search !== '') {
                $linkParams['q'] = $search;
              }
              if ($filter !== '') {
                $linkParams['filter'] = $filter;
              }
              $url = 'index.php?' . http_build_query($linkParams) . '#courses';
            ?>
            <a href="<?= htmlspecialchars($url) ?>"<?= $i === $page ? ' class="current" aria-current="page"' : '' ?>><?= $i ?></a>
          <?php endfor; ?>
        </nav>
        <?php endif; ?>

        <h2 class="sub-heading">Beginner Courses</h2>

        <?php if (!$beginnerCourses): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <div class="course-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <?php include __DIR__ . '/course-card.php'; ?>
          <?php endforeach; ?>
        </div>

        <h2 class="sub-heading">Course at a glance</h2>

        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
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

<?php require __DIR__ . '/footer.php'; ?>
