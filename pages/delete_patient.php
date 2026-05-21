<?php
session_start();
if (!isset($_SESSION["staff_id"]) || $_SESSION["role_id"] != 1) {
    header("Location: ../login.php");
    exit;
}

include('../includes/db.php');

if (isset($_GET['id'])) {
    $patient_id = $_GET['id'];

    // Delete the patient from the database
    $sql = "DELETE FROM Patients WHERE patient_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $patient_id);

    if ($stmt->execute()) {
        header("Location: patients.php");
    } else {
        echo "<script>alert('Error deleting patient');</script>";
    }
}
?>