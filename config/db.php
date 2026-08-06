<?php
// Simple Database Connection
$conn = mysqli_connect("localhost", "root", "", "career_hub_db");

// Check if connection failed
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>