<?php
session_start();
if (!isset($_SESSION["staff_id"]) || $_SESSION["role_id"] != 1) {
    header("Location: ../login.php");
    exit;
}

include('../includes/db.php');
include('../includes/header.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_patient'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $contact_info = $_POST['contact_info'];
    $medical_history = $_POST['medical_history'];

    $sql = "INSERT INTO Patients (first_name, last_name, dob, gender, contact_info, medical_history) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $first_name, $last_name, $dob, $gender, $contact_info, $medical_history);

    if ($stmt->execute()) {
        header("Location: patients.php");
    } else {
        echo "<script>alert('Error adding patient');</script>";
    }
}
?>