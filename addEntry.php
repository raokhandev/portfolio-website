<?php
session_start();
$prefillTitle   = $_POST['title']   ?? '';
$prefillContent = $_POST['content'] ?? '';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>addEntry</title>
    <!-- Reset Styles -->
    <link rel="stylesheet" href="./css/reset.css" />
    <!-- Main Styles -->
    <link rel="stylesheet" href="./css/addEntry.css" />
    <!-- Mobile Styles -->
    <link
      rel="stylesheet"
      href="./css/addEntry_mobile_stylesheet.css"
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

    <header class="add-entry-hero">
      <h1>Add Blog Entry</h1>
      <p>Write and publish a new post to the blog</p>
    </header>

    <main class="add-entry-main">
      <form id="entryForm" class="entry-form" action="./previewPost.php" method="POST">
        <div class="form-group">
          <label for="title">Post Title</label>
          <input
            type="text"
            id="title"
            name="title"
            placeholder="e.g. Getting Started with CSS Grid"
            value="<?php echo htmlspecialchars($prefillTitle); ?>"
          />
        </div>

        <div class="form-group">
          <label for="content">Post Content</label>
          <textarea
            id="content"
            name="content"
            rows="14"
            placeholder="Write your full blog post here..."
          ><?php echo htmlspecialchars($prefillContent); ?></textarea>
        </div>

        <div class="entry-form__actions">
          <button type="button" id="clearBtn" class="btn btn--secondary">Clear</button>
          <button type="submit" class="btn btn--preview">Preview</button>
          <button type="submit" formaction="./addPost.php" class="btn btn--primary">Post</button>
        </div>
      </form>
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
    <script src="./addEntry.js"></script>
  </body>
</html>
