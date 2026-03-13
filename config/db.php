<?php
$conn = new mysqli("localhost:3307", "root", "", "test_db");

if ($conn->connect_error) {
    die("Connection failed");
}
?>

