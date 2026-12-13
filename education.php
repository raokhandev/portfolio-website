<?php
session_start();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Education – Rao Moeen Khan</title>
    <link rel="stylesheet" href="./css/reset.css" />
    <link rel="stylesheet" href="./css/education.css" />
    <link
      rel="stylesheet"
      href="./css/education_mobile_stylesheet.css"
      media="screen and (max-width: 768px)"
    />
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <!-- Navigation -->
    <nav class="navigation-bar">
      <ul class="navigation-list">
        <li><a href="./index.php">Homepage</a></li>
        <li><a href="./viewBlog.php">Blog</a></li>
        <li><a href="./skills.php">Skills</a></li>
        <li><a href="./education.php">Education</a></li>
        <li><a href="./portfolio.php">Portfolio</a></li>
        <?php
        if (isset($_SESSION['logged_in'])) {
            echo '<li><a href="./logout.php">Logout</a></li>';
        } else {
            echo '<li><a href="./login.php">Login</a></li>';
        }
        ?>
      </ul>
    </nav>

    <!-- Hero -->
    <header class="edu-hero">
      <h1>Education</h1>
      <p>Rao Moeen Khan - Academic Background & Modules</p>
    </header>

    <!-- Main Content -->
    <main class="edu-content">
      <!-- QMUL -->
      <section>
        <h2>University</h2>
        <div class="institution">
          <div class="institution-header">
            <h3>Queen Mary University of London</h3>
            <p class="degree">
              BSc Computer Science and Artificial Intelligence
            </p>
            <p class="years">2025 - 2029</p>
          </div>

          <h2>Year 1 Modules</h2>
          <ul class="module-list">
            <li>Procedural Programming</li>
            <li>Logic and Discrete Structures</li>
            <li>Object Oriented Programming</li>
            <li>Fundamentals of Web Technology</li>
          </ul>

          <h2 class="mt">Year 2 Modules</h2>
          <ul class="module-list">
            <li>Algorithms and Data Structures</li>
            <li>Probability and Matrices</li>
            <li>Software Engineering</li>
            <li>AI for Decision Making</li>
            <li>Database Systems</li>
          </ul>

          <h2 class="mt">Year 3 Modules</h2>
          <ul class="module-list">
            <li>Principles of Machine Learning</li>
            <li>Bayesian Decision and Risk Analysis</li>
            <li>Further Object Oriented Programming</li>
            <li>Logic in Computer Science</li>
            <li>Final Year Project</li>
          </ul>
        </div>
      </section>

      <!-- Secondary School -->
      <section>
        <h2>Secondary School</h2>
        <div class="institution">
          <div class="institution-header">
            <h3>Barking Abbey School</h3>
            <p class="degree">A Levels & GCSEs</p>
            <p class="years">2017 - 2024</p>
          </div>

          <h2>A Levels</h2>
          <ul class="module-list">
            <li>A* Mathematics</li>
            <li>A Physics</li>
            <li>A Business</li>
          </ul>

          <h2 class="mt">Notable Achievements</h2>
          <ul class="module-list">
            <li>Appointed School Ambassador during Sixth Form</li>
            <li>
              Represented the school at events and to prospective students and
              parents
            </li>
          </ul>
        </div>
      </section>
    </main>

    <footer>
      <p>Rao Moeen Khan</p>
      <ul class="footer-social-links">
        <li>
          <a
            href="https://github.com/raokhandev"
            target="_blank"
            rel="noopener noreferrer"
            >GitHub</a
          >
        </li>
        <li>
          <a
            href="https://www.instagram.com/raomoeen_khan/"
            target="_blank"
            rel="noopener noreferrer"
            >Instagram</a
          >
        </li>
        <li>
          <a
            href="https://uk.linkedin.com/in/rao-moeen-khan-6a0b04276"
            target="_blank"
            rel="noopener noreferrer"
            >LinkedIn</a
          >
        </li>
      </ul>
    </footer>
  </body>
</html>
