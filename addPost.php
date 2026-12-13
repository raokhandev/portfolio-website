<?php
session_start();

$config = require __DIR__ . '/config.php';
$host = $config['db_host'];
$dbname = $config['db_blog'];
$username = $config['db_user'];
$password = $config['db_pass'];

// Create PDO connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Redirect to login if not logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title']);
    $body     = trim($_POST['content']);
    $datetime = date('Y-m-d H:i:s');

    if ($title !== '' && $body !== '') {
        $sql = 'INSERT INTO blog_posts (title, body, created_at) VALUES (?, ?, ?)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $body, $datetime]);
    }

    header('Location: viewBlog.php');
    exit;
}
?>