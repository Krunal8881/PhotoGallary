<?php
$conn = new mysqli("localhost", "root", "", "nature_art_kp");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>