<?php
$servername = "localhost"; // Server name or IP address
$username = "root"; // MySQL username
$password = ""; // MySQL password
$dbname = "client";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}
?>