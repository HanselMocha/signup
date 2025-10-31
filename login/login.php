<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli('localhost', 'root', '', 'signup');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$max_attempts = 3;
$lockout_time = 60;

if (!isset($_SESSION['attempts'])) {
    $_SESSION['attempts'] = $max_attempts;
    $_SESSION['first_attempt_time'] = time();
}

if ($_SESSION['attempts'] <= 0) {
    $elapsed = time() - $_SESSION['first_attempt_time'];
    if ($elapsed < $lockout_time) {
        $remaining = $lockout_time - $elapsed;
        echo "<script>alert('Too many failed login attempts! Please wait $remaining seconds.'); window.history.back();</script>";
        exit;
    } else {
        $_SESSION['attempts'] = $max_attempts;
        $_SESSION['first_attempt_time'] = time();
    }
}

$userInput = $_POST['UserInput']; 
$password = $_POST['Password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
$stmt->bind_param("ss", $userInput, $userInput);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    if ($password === $row['password']) {
        $_SESSION['attempts'] = $max_attempts;
        $_SESSION['first_attempt_time'] = time();
        echo "<script>alert('Login successful!'); window.location='../index/index.html';</script>";
    } else {
        $_SESSION['attempts']--;
        echo "<script>alert('Incorrect password! You have " . $_SESSION['attempts'] . " attempt(s) left.'); window.history.back();</script>";
    }
} else {
    $_SESSION['attempts']--;
    echo "<script>alert('No account found! You have " . $_SESSION['attempts'] . " attempt(s) left.'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>
