<?php
session_start();

$config = require __DIR__ . '/config.php';
$servername = $config['db_host'];
$username = $config['db_user'];
$password = $config['db_pass'];
$dbname = $config['db_login'];

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo "Connection failed";
    exit();
}

$email = $_POST['email'];
$pass = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
$stmt->bind_param("ss", $email, $pass);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $_SESSION['logged_in'] = true;
    $_SESSION['user_email'] = $email;
    header("Location: addEntry.php");
    exit();
} else {
    echo "Invalid email or password";
}
?>