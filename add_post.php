<?php
include 'config.php';

if(isset($_POST['submit']))
{
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "INSERT INTO posts(title,content)
            VALUES('$title','$content')";

    if(mysqli_query($conn,$sql))
    {
        echo "Post Added Successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Post</title>
</head>
<body>

<h2>Add New Post</h2>

<form method="POST">

Title:
<input type="text" name="title" required>

<br><br>

Content:
<textarea name="content" required></textarea>

<br><br>

<button type="submit" name="submit">
Add Post
</button>

</form>

</body>
</html>