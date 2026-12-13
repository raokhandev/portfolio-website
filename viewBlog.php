<?php
session_start();

$config = require __DIR__ . '/config.php';
$conn = new mysqli($config['db_host'], $config['db_user'], $config['db_pass'], $config['db_blog']);
if ($conn->connect_error) die("Connection failed");

$monthsResult = $conn->query("SELECT DISTINCT DATE_FORMAT(created_at, '%Y-%m') AS month, DATE_FORMAT(created_at, '%M %Y') AS label FROM blog_posts ORDER BY month DESC");
$months = $monthsResult->fetch_all(MYSQLI_ASSOC);

$selectedMonth = isset($_GET['month']) && preg_match('/^\d{4}-\d{2}$/', $_GET['month']) ? $_GET['month'] : '';

if ($selectedMonth !== '') {
    $stmt = $conn->prepare("SELECT id, title, body, created_at FROM blog_posts WHERE DATE_FORMAT(created_at, '%Y-%m') = ? ORDER BY created_at DESC");
    $stmt->bind_param('s', $selectedMonth);
    $stmt->execute();
    $posts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $result = $conn->query("SELECT id, title, body, created_at FROM blog_posts ORDER BY created_at DESC");
    $posts = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Reset Styles -->
    <link rel="stylesheet" href="./css/reset.css" />
    <!-- Main Styles -->
    <link rel="stylesheet" href="./css/blog.css" />
    <link
      rel="stylesheet"
      href="./css/blog_mobile_stylesheet.css"
      media="screen and (max-width: 768px)"
    />
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />
    <title>Blog Page</title>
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

    <header class="blog-hero">
      <h1>Blog</h1>
      <p>Thoughts, learnings, and updates</p>
    </header>

    <main class="blog-container">
      <a href="<?php echo isset($_SESSION['logged_in']) ? 'addEntry.php' : 'login.php'; ?>" class="add-post-link"> Add Post</a>

      <?php
      if (!empty($months)) {
          echo '<form class="month-filter" method="GET" action="viewBlog.php">
          <label for="month-select" class="month-filter__label">Filter by month:</label>
          <select id="month-select" name="month" class="month-filter__select" onchange="this.form.submit()">
              <option value="">All posts</option>';
          for ($i = 0; $i < count($months); $i++) {
              $selected = $selectedMonth === $months[$i]['month'] ? 'selected' : '';
              echo '<option value="' . $months[$i]['month'] . '" ' . $selected . '>' . $months[$i]['label'] . '</option>';
          }
          echo '</select></form>';
      }
      ?>

      <?php
      if (empty($posts)) {
          echo '<p class="no-posts">No blog posts yet. <a href="login.php">Log in</a> to add one.</p>';
      } else {
          for ($i = 0; $i < count($posts); $i++) {
              echo '
              <article class="blog-post">
                  <p class="blog-post__date">' . date('jS F Y, g:i A', strtotime($posts[$i]['created_at'])) . ' UTC</p>
                  <h2 class="blog-post__title">' . htmlspecialchars($posts[$i]['title']) . '</h2>
                  <p class="blog-post__body">' . htmlspecialchars($posts[$i]['body']) . '</p>
                  <hr class="blog-post__divider">
              </article>';
          }
      }
      ?>
    </main>

    <!-- Footer -->
    <footer>
      <p>Rao Moeen Khan</p>
      <ul class="footer-social-links">
        <li>
          <a href="https://github.com/raokhandev" target="_blank" rel="noopener noreferrer">GitHub</a>
        </li>
        <li>
          <a href="https://www.instagram.com/raomoeen_khan/" target="_blank" rel="noopener noreferrer">Instagram</a>
        </li>
        <li>
          <a href="https://uk.linkedin.com/in/rao-moeen-khan-6a0b04276" target="_blank" rel="noopener noreferrer">LinkedIn</a>
        </li>
      </ul>
    </footer>
  </body>
</html>
