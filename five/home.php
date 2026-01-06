<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Home</title></head>
<body>

<h3>Comments</h3>

<?php
if (file_exists("comments.txt")) {
    $lines = file("comments.txt");
    foreach ($lines as $line) {
        echo htmlspecialchars($line) . "<br>";
    }
}
?>

<br>
<a href="index.php">Back</a>
</body>
</html>
