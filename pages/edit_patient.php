<?php
session_start();
if (!isset($_SESSION["staff_id"]) || $_SESSION["role_id"] != 1) {
    header("Location: ../login.php");
    exit;
}
include('../includes/db.php');
$currentPage = 'view_patients';

include('../includes/header.php');
if (isset($_GET['id'])) {
    $patient_id = $_GET['id'];

    // Fetch the patient's current data
    $sql = "SELECT * FROM Patients WHERE patient_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $patient = $result->fetch_assoc();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_patient'])) {
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $dob = $_POST['dob'];
        $gender = $_POST['gender'];
        $contact_info = $_POST['contact_info'];
        $medical_history = $_POST['medical_history'];

        $sql = "UPDATE Patients SET first_name = ?, last_name = ?, dob = ?, gender = ?, contact_info = ?, medical_history = ? WHERE patient_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $first_name, $last_name, $dob, $gender, $contact_info, $medical_history, $patient_id);

        if ($stmt->execute()) {
            header("Location: patients.php");
        } else {
            echo "<script>alert('Error updating patient');</script>";
        }
    }
}
?>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h2>Edit Patient</h2>

            <form action="edit_patient.php?id=<?= $patient['patient_id'] ?>" method="POST">
                <div class="mb-3">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name"
                        value="<?= $patient['first_name'] ?>" required>
                </div>
                <div class="mb-3">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name"
                        value="<?= $patient['last_name'] ?>" required>
                </div>
                <div class="mb-3">
                    <label for="dob" class="form-label">Date of Birth</label>
                    <input type="date" class="form-control" id="dob" name="dob" value="<?= $patient['dob'] ?>" required>
                </div>
                <div class="mb-3">
                    <label for="gender" class="form-label">Gender</label>
                    <select class="form-select" id="gender" name="gender" required>
                        <option value="Male" <?= $patient['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $patient['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="contact_info" class="form-label">Contact Info</label>
                    <input type="text" class="form-control" id="contact_info" name="contact_info"
                        value="<?= $patient['contact_info'] ?>" required>
                </div>
                <div class="mb-3">
                    <label for="medical_history" class="form-label">Medical History</label>
                    <textarea class="form-control" id="medical_history" name="medical_history"
                        required><?= $patient['medical_history'] ?></textarea>
                </div>
                <button type="submit" name="edit_patient" class="btn btn-primary">Update Patient</button>
            </form>
        </main>
    </div>
</div>