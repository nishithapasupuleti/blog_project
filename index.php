<?php
include 'config.php';

$result = mysqli_query($conn,"SELECT * FROM posts");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog Posts</title>
</head>
<body>

<h2>All Blog Posts</h2>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>
    <h3><?php echo $row['title']; ?></h3>

    <p><?php echo $row['content']; ?></p>

    <a href="edit_post.php?id=<?php echo $row['id']; ?>">
        Edit
    </a>

    |

    <a href="delete_post.php?id=<?php echo $row['id']; ?>">
        Delete
    </a>

    <hr>

<?php
}
?>