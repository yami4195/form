<?php
$fname = $_POST['fname'];

file_put_contents("data.txt", $fname . PHP_EOL, FILE_APPEND);
echo "Saved successfully!";
?>
