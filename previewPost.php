<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: addEntry.php');
    exit;
}

$title = trim($_POST['title']   ?? '');
$body  = trim($_POST['content'] ?? '');

if ($title === '' || $body === '') {
    header('Location: addEntry.php');
    exit;
}

$config = require __DIR__ . '/config.php';
$conn = new mysqli($config['db_host'], $config['db_user'], $config['db_pass'], $config['db_blog']);
if ($conn->connect_error) die("Connection failed");

$result = $conn->query("SELECT id, title, body, created_at FROM blog_posts ORDER BY created_at DESC");
$posts  = $result->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./css/reset.css" />
    <link rel="stylesheet" href="./css/blog.css" />
    <link rel="stylesheet" href="./css/preview.css" />
    <link
      rel="stylesheet"
      href="./css/blog_mobile_stylesheet.css"
      media="screen and (max-width: 768px)"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />
    <title>Preview Post</title>
  </head>
  <body>
    <nav class="navigation-bar">
      <ul class="navigation-list">
        <li><a href="./index.php">Homepage</a></li>
        <li><a href="./viewBlog.php">Blog</a></li>
        <li><a href="./skills.php">Skills</a></li>
        <li><a href="./education.php">Education</a></li>
        <li><a href="./portfolio.php">Portfolio</a></li>
        <li><a href="./logout.php">Logout</a></li>
      </ul>
    </nav>

    <header class="blog-hero">
      <h1>Preview</h1>
      <p>This is how your post will look. Publish it or go back to edit.</p>
    </header>

    <main class="blog-container">

      <!-- Action bar -->
      <div class="preview-actions">
        <form method="POST" action="./addEntry.php">
          <input type="hidden" name="title"   value="<?php echo htmlspecialchars($title); ?>">
          <input type="hidden" name="content" value="<?php echo htmlspecialchars($body); ?>">
          <button type="submit" class="btn btn--secondary">Back to Edit</button>
        </form>
        <form method="POST" action="./addPost.php">
          <input type="hidden" name="title"   value="<?php echo htmlspecialchars($title); ?>">
          <input type="hidden" name="content" value="<?php echo htmlspecialchars($body); ?>">
          <button type="submit" class="btn btn--primary">Publish Post</button>
        </form>
      </div>

      <!-- Draft preview -->
      <div class="preview-badge">Preview</div>
      <article class="blog-post blog-post--preview">
        <p class="blog-post__date"><?php echo date('jS F Y, g:i A'); ?> UTC</p>
        <h2 class="blog-post__title"><?php echo htmlspecialchars($title); ?></h2>
        <p class="blog-post__body"><?php echo nl2br(htmlspecialchars($body)); ?></p>
        <hr class="blog-post__divider">
      </article>

      <!-- Existing posts -->
      <?php for ($i = 0; $i < count($posts); $i++): ?>
        <article class="blog-post">
          <p class="blog-post__date"><?php echo date('jS F Y, g:i A', strtotime($posts[$i]['created_at'])); ?> UTC</p>
          <h2 class="blog-post__title"><?php echo htmlspecialchars($posts[$i]['title']); ?></h2>
          <p class="blog-post__body"><?php echo nl2br(htmlspecialchars($posts[$i]['body'])); ?></p>
          <hr class="blog-post__divider">
        </article>
      <?php endfor; ?>

    </main>

    <footer>
      <p>Rao Moeen Khan</p>
      <ul class="footer-social-links">
        <li><a href="https://github.com/raokhandev" target="_blank" rel="noopener noreferrer">GitHub</a></li>
        <li><a href="https://www.instagram.com/raomoeen_khan/" target="_blank" rel="noopener noreferrer">Instagram</a></li>
        <li><a href="https://uk.linkedin.com/in/rao-moeen-khan-6a0b04276" target="_blank" rel="noopener noreferrer">LinkedIn</a></li>
      </ul>
    </footer>
  </body>
</html>
