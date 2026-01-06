<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>XSS</title></head>
<body>

<h3>Add Comment</h3>

<form method="POST" action="save_comment.php">
    <input type="text" name="comment" placeholder="Write comment">
    <button type="submit">Save</button>
</form>

<br>
<a href="home.php">Show Comments</a>

</body>
</html>
