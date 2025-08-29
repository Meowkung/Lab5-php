<?php
$servername = "localhost";
$username = "meowkung";
$password = "6740200354";
$db = "meowkung";
// Create connection
$conn = mysqli_connect($servername, $username, $password, $db);
// Check connection
if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}
//echo "Connected successfully";
?>