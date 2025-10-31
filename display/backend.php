<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli('localhost', 'root', '', 'signup');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// DELETE USER
if (isset($_GET['delete'])) {
    $deleteId = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$deleteId");
    echo "<script>alert('User deleted successfully!'); window.location='display.php';</script>";
    exit;
}

// UPDATE USER
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password']; 

    $stmt = $conn->prepare("UPDATE users SET username=?, email=?, password=? WHERE id=?");
    $stmt->bind_param("sssi", $username, $email, $password, $id);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('User updated successfully!'); window.location='display.php';</script>";
    exit;
}

// RESET ID
if (isset($_POST['reset_id'])) {
    $conn->query("SET @count = 0");
    $conn->query("UPDATE users SET id = @count:= @count + 1 ORDER BY id");
    $conn->query("ALTER TABLE users AUTO_INCREMENT = 1");
    echo "<script>alert('User IDs have been reset!'); window.location='display.php';</script>";
    exit;
}

// SEARCH
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT id, username, email, password FROM users WHERE username LIKE ? OR email LIKE ?";
$stmt = $conn->prepare($sql);
$like = "%$search%";
$stmt->bind_param("ss", $like, $like);
$stmt->execute();
$result = $stmt->get_result();
