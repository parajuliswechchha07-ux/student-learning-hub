<?php
require_once 'functions.php';
require_once 'functions.php'; // Task 5: no error when loaded twice

// Task 2: repeated content stored in an array
$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML and CSS.",
        "image" => "images/web.jpg",
        "alt" => "HTML code in an editor window",
        "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
        "title" => "Database",
        "description" => "Learn tables and SQL.",
        "image" => "images/database.jpg",
        "alt" => "Database symbol and a students table",
        "category" => ["Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
        "title" => "Software Engineering",
        "description" => "Learn design and testing.",
        "image" => "images/software.jpg",
        "alt" => "Plan, design, build and test cycle",
        "category" => ["Level" => "Intermediate", "Length" => "5 weeks"]
    ]
];

// Tasks 3 and 4: filter, map and reduce through functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudyNest - Learning Hub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>StudyNest</h1>
    <nav>
      <a href="#courses">Courses</a>
      <a href="#beginner">Beginner</a>
      <a href="#lessons">Lessons</a>
      <a href="#resources">Resources</a>
    </nav>
  </header>

  <div class="layout">
    <main>
      <section id="courses">
        <h2>All Courses</h2>
        <div class="cards">
          <?php foreach ($featuredCourses as $course): ?>
            <article>
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <p><?= $course["category"]["Level"] ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
            <article>
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <p><?= $course["category"]["Level"] ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="lessons">
        <h2>Lessons</h2>
        <figure>
          <video controls>
            <source src="video.mp4" type="video/mp4">
            <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
          </video>
          <figcaption>Video lesson</figcaption>
        </figure>
        <figure>
          <audio controls>
            <source src="audio.m4a" type="audio/mp4">
            <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
          </audio>
          <figcaption>Audio lesson</figcaption>
        </figure>
      </section>

      <section id="resources">
        <h2>Resources</h2>
        <ul>
          <li><a href="https://developer.mozilla.org">MDN Web Docs</a></li>
          <li><a href="https://www.w3schools.com">W3Schools</a></li>
          <li><a href="https://www.php.net/manual/en/">PHP Manual</a></li>
        </ul>
      </section>
    </main>

    <aside>
      <h2>Course at a glance</h2>
      <ul>
        <?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
        <?php endforeach; ?>
      </ul>
      <p>Total study time: <?= formatDuration($totalWeeks) ?></p>

      <h2>Announcements</h2>
      <p>Submit the Week 2 workshop.</p>
    </aside>
  </div>

  <footer>
    <p>&copy; 2026 StudyNest</p>
  </footer>

</body>
</html>