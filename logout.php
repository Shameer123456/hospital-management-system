<?php
session_start();

// If the user has confirmed logout, destroy session
if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    session_unset(); // Clear all session variables
    session_destroy(); // Destroy the session
    header("Location: /hmss/pages/login.php"); // Redirect to login page
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Confirm Logout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="text-center">
            <h4>Are you sure you want to logout?</h4>
            <div class="mt-4">
                <a href="logout.php?confirm=yes" class="btn btn-danger me-2">Yes, Logout</a>
                <a href="javascript:history.back()" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </div>
</body>

</html>