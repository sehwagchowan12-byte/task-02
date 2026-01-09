<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['user']; ?></h2>
<a href="logout.php">Logout</a>

<hr>

<h3>Add New Post</h3>

<form method="post" action="insert.php">
    <input type="text" name="title" placeholder="Post Title" required><br><br>
    <textarea name="content" placeholder="Post Content" required></textarea><br><br>
    <button type="submit">Add Post</button>
</form>

<hr>

<h3>All Posts</h3>

<?php
$result = mysqli_query($conn, "SELECT * FROM posts");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<h4>".$row['title']."</h4>";
    echo "<p>".$row['content']."</p>";
    echo "<a href='edit.php?id=".$row['id']."'>Edit</a> | ";
    echo "<a href='delete.php?id=".$row['id']."'>Delete</a>";
    echo "<hr>";
}
?>

</body>
</html>