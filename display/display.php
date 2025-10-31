<?php
include 'backend.php'; // Include PHP backend for actions
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users</title>
<link rel="stylesheet" href="display.css">
</head>
<body>

<h1>Manage Registered Users</h1>

<form method="GET" action="">
    <input type="text" name="search" placeholder="Search username or email..." value="<?php echo htmlspecialchars($search); ?>">
    <button class="search" type="submit">Search</button>
</form>

<form method="POST" style="margin-bottom: 20px;">
    <button class="reset" name="reset_id" type="submit" onclick="return confirm('Are you sure you want to reset all user IDs?')">Reset IDs</button>
</form>

<table>
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Email</th>
    <th>Password</th>
    <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <form method="POST" action="">
        <td><?php echo $row['id']; ?><input type="hidden" name="id" value="<?php echo $row['id']; ?>"></td>
        <td><input type="text" name="username" value="<?php echo htmlspecialchars($row['username']); ?>"></td>
        <td><input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>"></td>
        <td><input type="text" name="password" value="<?php echo htmlspecialchars($row['password']); ?>"></td>
        <td>
            <button type="submit" name="update" class="update">Update</button>
            <a href="?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
        </td>
    </form>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
