<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
  [
    "title" => "Full Stack Web Development",
    "description" => "Learn semantic HTML5, modern CSS layouts (Flexbox & Grid), PHP, MySQL, and web security fundamentals.",
    "image" => "https://picsum.photos/seed/frontend/600/300",
    "alt" => "Responsive website layout wireframes on a monitor",
    "link" => "https://www.w3schools.com/html/",
    "linkText" => "Open HTML & CSS Docs",
    "category" => [
      "Level" => "Beginner",
      "Length" => "6 weeks"
    ]
  ],
  [
    "title" => "Relational Databases & SQL",
    "description" => "Normalization, ER diagrams, joins, and PDO prepared statements for secure data access.",
    "image" => "https://picsum.photos/seed/database/400/240",
    "alt" => "Database schema diagram showing connected tables",
    "link" => "https://www.w3schools.com/sql/",
    "linkText" => "Review SQL Reference",
    "category" => [
      "Level" => "Intermediate",
      "Length" => "5 weeks"
    ]
  ],
  [
    "title" => "Server-Side PHP",
    "description" => "Build dynamic pages, handle form submissions, manage sessions, and structure MVC apps.",
    "image" => "https://picsum.photos/seed/backend/400/240",
    "alt" => "Server-side PHP code displayed in a text editor",
    "link" => "https://www.php.net/manual/en/",
    "linkText" => "Visit PHP Manual",
    "category" => [
      "Level" => "Beginner",
      "Length" => "4 weeks"
    ]
  ],
  [
    "title" => "Git & Server Deployment",
    "description" => "Track weekly progress with Git branches and deploy live projects via SSH and SCP.",
    "image" => "https://picsum.photos/seed/gitworkflow/400/240",
    "alt" => "Version control branching workflow illustration",
    "link" => "https://docs.github.com/en",
    "linkText" => "Read GitHub Docs",
    "category" => [
      "Level" => "Beginner",
      "Length" => "4 weeks"
    ]
  ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudyHub | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <div class="brand">
      <h1>StudyHub</h1>
      <p>CS Student Learning Platform</p>
    </div>
    <nav class="main-nav" aria-label="Primary Navigation">
      <ul class="nav-links">
        <li><a href="#modules">Modules</a></li>
        <li><a href="#beginner">Beginner Courses</a></li>
        <li><a href="#overview">At a Glance</a></li>
        <li><a href="#media">Lectures</a></li>
      </ul>
    </nav>
  </header>

  <div class="page-layout">
    <main>
      <section class="hero">
        <div class="hero-text">
          <h2>Master Full-Stack Development</h2>
          <p>Access curated lecture notes, code references, video walkthroughs, and audio summaries designed for undergraduate Computer Science students.</p>
          <a href="#modules" class="btn">Browse Modules</a>
        </div>
        <figure class="hero-figure">
          <img src="https://picsum.photos/seed/codingdesk/600/360" alt="Laptop displaying HTML and CSS code on a study desk">
          <figcaption>Weekly hands-on labs build real-world full-stack skills.</figcaption>
        </figure>
      </section>

      <!-- Task 2: All Courses rendered with foreach -->
      <section id="modules" class="content-section">
        <h2>Core Modules</h2>
        <div class="card-grid">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="card-body">
                <span class="tag"><?= $course["category"]["Level"] ?> · <?= $course["category"]["Length"] ?></span>
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"] ?></p>
                <a href="<?= $course["link"] ?>" target="_blank" rel="noopener"><?= $course["linkText"] ?> &rarr;</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Task 3.1: Filtered Beginner Courses -->
      <section id="beginner" class="content-section">
        <h2>Beginner Courses</h2>
        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="card-body">
                <span class="tag"><?= $course["category"]["Level"] ?> · <?= $course["category"]["Length"] ?></span>
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"] ?></p>
                <a href="<?= $course["link"] ?>" target="_blank" rel="noopener"><?= $course["linkText"] ?> &rarr;</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Task 3.2 & 3.3: Course at a Glance + Total Study Time -->
      <section id="overview" class="content-section">
        <h2>Course at a Glance</h2>
        <div class="resource-box">
          <ul>
            <?php foreach ($courseSummaries as $summary): ?>
              <li><?= $summary ?></li>
            <?php endforeach; ?>
          </ul>
          <p style="margin-top: 1rem;"><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
        </div>
      </section>

      <section id="media" class="content-section">
        <h2>Multimedia Learning Hub</h2>
        <div class="media-grid">
          <article class="media-card">
            <h3>Video Tutorial: Responsive Design Basics</h3>
            <p>Watch this short sample clip demonstrating video embedding with native browser controls.</p>
            <video controls width="100%">
              <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
              Your browser does not support the HTML5 video element.
            </video>
          </article>

          <article class="media-card">
            <h3>Audio Summary: Week 2 Key Takeaways</h3>
            <p>Listen to the quick audio recap covering PHP arrays and functions.</p>
            <audio controls>
              <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
              Your browser does not support the HTML5 audio element.
            </audio>
          </article>
        </div>
      </section>
    </main>

    <aside id="announcements" class="sidebar">
      <section class="sidebar-block">
        <h2>Announcements</h2>
        <ul>
          <li><strong>Week 2 Workshop:</strong> Deploy to <code>~/workshops/week2/</code>.</li>
          <li><strong>PHP Tip:</strong> Always test locally with <code>php -S localhost:8000</code>.</li>
        </ul>
      </section>

      <section class="sidebar-block">
        <h2>Useful Links</h2>
        <ul class="link-list">
          <li><a href="https://www.php.net/manual/en/" target="_blank" rel="noopener">PHP Manual</a></li>
          <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
        </ul>
      </section>
    </aside>
  </div>

  <footer class="site-footer">
    <p>&copy; 2026 StudyHub · 5CS045 Full Stack Web Development Workshop</p>
  </footer>

</body>
</html>