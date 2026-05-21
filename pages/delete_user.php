<?php
session_start();
if (!isset($_SESSION["staff_id"]) || $_SESSION["role_id"] != 1) {
    header("Location: ../login.php");
    exit;
}

include('../includes/db.php');

// Check if 'id' is provided in the URL
if (isset($_GET['id'])) {
    $staff_id = $_GET['id'];

    // Prepare the delete query
    $query = "DELETE FROM Staff WHERE staff_id = ?";
    $stmt = $conn->prepare($query);

    // Bind the staff_id to the query
    $stmt->bind_param("i", $staff_id);

    // Execute the query and check for errors
    if ($stmt->execute()) {
        // If the deletion is successful, redirect to manage_users.php
        echo "<script>alert('User deleted successfully'); window.location.href = 'manage_users.php';</script>";
        exit;
    } else {
        // If there is an error, display an error message
        echo "<script>alert('Error deleting user'); window.location.href = 'manage_users.php';</script>";
        exit;
    }
} else {
    // If no ID is provided, redirect to the manage users page
    header("Location: manage_users.php");
    exit;
}
?>