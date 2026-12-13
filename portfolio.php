<?php
session_start();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Portfolio – Rao Moeen Khan</title>
    <!-- Reset Styles -->
    <link rel="stylesheet" href="./css/reset.css" />
    <!-- Portfolio Styles -->
    <link rel="stylesheet" href="./css/portfolio.css" />
    <link
      rel="stylesheet"
      href="./css/portfolio_mobile_stylesheet.css"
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
    <!-- Navigation Bar -->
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
    <header class="portfolio-hero">
      <h1>Portfolio</h1>
      <p>A selection of projects I've built and shipped</p>
    </header>

    <!-- Projects Grid -->
    <main class="portfolio-content">
      <!-- Lawful Links Elementor Website -->
      <article class="project-card">
        <div class="project-card__body">
          <h2 class="project-card__title">Lawful Links</h2>
          <p class="project-card__description">
            Designed and built a professional, fully responsive website for my
            company, Lawful Links, using GoHighLevels' website builder. The site
            features a clean, modern design with clear navigation and a focus on
            showcasing our legal services and expertise.
          </p>
          <a
            href="https://lawfullinks.com/"
            class="project-card__btn"
            target="_blank"
            >View Project</a
          >
        </div>
      </article>

      <!-- MHS Elementor Website -->
      <article class="project-card">
        <div class="project-card__body">
          <h2 class="project-card__title">MHS Website</h2>
          <p class="project-card__description">
            Built a professional website for Morgan Hill Solicitors using
            WordPress and Elementor. The site presents the firm's services
            clearly and professionally, with a focus on trust, accessibility,
            and a polished user experience. (Website is files are currently
            misrendered due to a database issue)
          </p>
          <a
            href="https://morganhillsolicitors.co.uk/"
            class="project-card__btn"
            target="_blank"
            >View Project</a
          >
        </div>
      </article>

      <!-- MHS Client Registration System -->
      <article class="project-card">
        <div class="project-card__body">
          <h2 class="project-card__title">MHS Client Registration System</h2>
          <p class="project-card__description">
            Developed a client registration and onboarding system for Morgan
            Hill Solicitors using GoHighLevel. The system handles client intake
            forms, automated follow-ups, and generates a reference number unique
            to each client.
          </p>
          <a
            href="https://www.loom.com/share/0454f16f6dd143bba885e43e1203b5a9"
            class="project-card__btn"
            target="_blank"
            >View Project</a
          >
        </div>
      </article>

      <!-- n8n AI Email Labelling Agent -->
      <article class="project-card">
        <div class="project-card__body">
          <h2 class="project-card__title">AI Email Labelling Agent</h2>
          <p class="project-card__description">
            Built an AI-powered email labelling agent using n8n. The agent reads
            incoming emails, intelligently classifies them into categories, and
            automatically applies labels — streamlining inbox management without
            manual effort.
          </p>
          <a
            href="https://www.loom.com/share/596111b3ed34420dbe7f78a8497c03d7"
            class="project-card__btn"
            target="_blank"
            >View Project</a
          >
        </div>
      </article>

      <!-- Java Cat and Mouse Game -->
      <article class="project-card">
        <div class="project-card__body">
          <h2 class="project-card__title">Java Cat & Mouse Game</h2>
          <p class="project-card__description">
            Developed a Cat and Mouse game in Java, applying basic coding
            syntax, including Loops, File Input/Output. This also has a random
            number generator to simulate a dice.
          </p>
          <a
            href="https://github.com/raokhandev/Cat-and-Mouse-Game"
            class="project-card__btn"
            target="_blank"
            >View Project</a
          >
        </div>
      </article>

      <!-- Python To Do List -->
      <article class="project-card">
        <div class="project-card__body">
          <h2 class="project-card__title">Python To-Do List</h2>
          <p class="project-card__description">
            Simple Python to do list that can be run in the terminal. Users can
            add, view, and delete tasks.
          </p>
          <a
            href="https://github.com/raokhandev/Python-To-Do-List"
            class="project-card__btn"
            target="_blank"
            >View Project</a
          >
        </div>
      </article>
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
