<?php
$servername = "localhost";
$username = "root";
$password = "Faisal2026Web ";
$dbname = "my_portfolio";

$conn = new mysqli($servername, $username, $password, $dbname, 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
