<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mainproject";

$conn = new mysqli($servername, $username, $password, $dbname);
2
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
