<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli('localhost', 'root', '', 'signup'); // change db name if needed

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = $_POST['Username'];
$email = $_POST['Email'];
$password = $_POST['Password'];
$confirm = $_POST['ConfirmPassword'];

if ($password !== $confirm) {
    echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
    exit;
}

$check = $conn->prepare("SELECT * FROM users WHERE username=? OR email=?");
$check->bind_param("ss", $username, $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('Username or email already exists!'); window.history.back();</script>";
    exit;
}

$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $password);

if ($stmt->execute()) {
    echo "<script>alert('Signup successful!'); window.location='../login/login.html';</script>";
} else {
    echo "<script>alert('Error: could not sign up'); window.history.back();</script>";
}

$conn->close();
?>
