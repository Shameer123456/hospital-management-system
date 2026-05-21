<?php
session_start();

// Check if user is logged in and has appropriate role
if (!isset($_SESSION["staff_id"]) || ($_SESSION["role_id"] != 1 && $_SESSION["role_id"] != 2)) {
    header("Location: ../login.php");
    exit;
}

include('../includes/db.php');

// Check for appointment ID in GET
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('Invalid appointment ID.'); window.location.href='appointments.php';</script>";
    exit;
}

$appointment_id = intval($_GET['id']);

// Optional: if role is doctor, restrict deletion to only their own appointments
if ($_SESSION["role_id"] == 2) {
    $doctor_id = $_SESSION["staff_id"];
    $checkStmt = $conn->prepare("SELECT * FROM Appointments WHERE appointment_id = ? AND doctor_id = ?");
    $checkStmt->bind_param("ii", $appointment_id, $doctor_id);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows === 0) {
        echo "<script>alert('You can only delete your own appointments.'); window.location.href='appointments.php';</script>";
        exit;
    }
}

// Delete appointment
$deleteStmt = $conn->prepare("DELETE FROM Appointments WHERE appointment_id = ?");
$deleteStmt->bind_param("i", $appointment_id);

if ($deleteStmt->execute()) {
    echo "<script>alert('Appointment deleted successfully.'); window.location.href='appointments.php';</script>";
} else {
    echo "<script>alert('Error deleting appointment.'); window.location.href='appointments.php';</script>";
}
?>