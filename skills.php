<?php
session_start();
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Skills – Rao Moeen Khan</title>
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
      <h1>Skills</h1>
      <p>Rao Moeen Khan – Technical Skills & Interests</p>
    </header>

    <!-- Main Content -->
    <main class="edu-content">
      <!-- Languages -->
      <section>
        <h2>Languages</h2>
        <ul class="module-list">
          <li>Python</li>
          <li>Java</li>
          <li>JavaScript</li>
          <li>HTML & CSS</li>
        </ul>
      </section>

      <!-- Tools & Platforms -->
      <section>
        <h2>Tools & Platforms</h2>
        <ul class="module-list">
          <li>WordPress</li>
          <li>Elementor</li>
          <li>n8n</li>
          <li>GoHighLevel</li>
        </ul>
      </section>

      <!-- Areas of Interest -->
      <section>
        <h2>Areas of Interest</h2>
        <ul class="module-list">
          <li>Machine Learning</li>
          <li>Full Stack Development</li>
          <li>Software Engineering</li>
        </ul>
      </section>

      <!-- Currently Learning -->
      <section>
        <h2>Currently Learning</h2>
        <ul class="module-list">
          <li>React</li>
          <li>Node.js</li>
          <li>Express</li>
          <li>Django</li>
          <li>Tailwind CSS</li>
          <li>Spring Boot</li>
        </ul>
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
