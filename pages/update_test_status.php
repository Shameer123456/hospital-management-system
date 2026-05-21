<?php
session_start();
if (!isset($_SESSION["staff_id"]) || $_SESSION["role_id"] != 1) {
    die("Unauthorized access");
}

include('../includes/db.php');

if (isset($_POST['test_id']) && isset($_POST['status'])) {
    $test_id = $_POST['test_id'];
    $status = $_POST['status'];

    // Update the test status to 'In Progress'
    $updateQuery = "
        UPDATE labtests
        SET status = ?, updated_by = ?, updated_role_id = ?
        WHERE test_id = ?
    ";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("siii", $status, $_SESSION['staff_id'], $_SESSION['role_id'], $test_id);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }
}
?>
