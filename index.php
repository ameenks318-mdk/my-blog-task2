<?php
require_once 'db.php';

$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head><title>My Blog</title></head>
<body>
    <h1>My Blog</h1>
    <a href="create.php">+ New Post</a><br><br>

    <?php while ($row = $result->fetch_assoc()): ?>
        <h2><?php echo $row['title']; ?></h2>
        <p><?php echo $row['content']; ?></p>
        <a href="edit.php?id=<?php echo $row['id']; ?>">✏️ Edit</a> |
        <a href="delete.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('Are you sure?')">🗑️ Delete</a>
        <hr>
    <?php endwhile; ?>
</body>
</html>