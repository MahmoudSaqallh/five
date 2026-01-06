<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Vulnerable</title></head>
<body>

<h3>Vulnerable Page (No Protection)</h3>

<?php
if (file_exists("comments.txt")) {
    $lines = file("comments.txt");
    foreach ($lines as $line) {
        echo $line . "<br>";
    }
}
?>

</body>
</html>
