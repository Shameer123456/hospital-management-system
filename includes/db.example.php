<?php
// Copy this file to includes/db.php and fill in your own local details.
// includes/db.php is git-ignored, so real credentials never reach the repo.
$conn = new mysqli("localhost", "your_user", "your_password", "hms");
if ($conn->connect_error) {
    die("Database connection failed.");
}
