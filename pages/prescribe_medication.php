<?php
session_start();
if (!isset($_SESSION["staff_id"]) || ($_SESSION["role_id"] != 1 && $_SESSION["role_id"] != 2)) {
    header("Location: ../login.php");
    exit;
}

include('../includes/db.php');

// Check if form data is available
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['patient_id'], $_POST['appointment_id'])) {
        $patientId = $_POST['patient_id'];
        $appointmentId = $_POST['appointment_id'];

        // Get list of medications from the database
        $medicationQuery = "SELECT * FROM Medications";
        $medicationResult = $conn->query($medicationQuery);

        if ($medicationResult->num_rows > 0) {
            // Show form to select medication
            echo '<div class="container mt-4">';
            echo '<h3>Prescribe Medication</h3>';
            echo '<form method="POST" action="prescribe_medication.php">';
            echo '<div class="mb-3">';
            echo '<label for="medication_id" class="form-label">Select Medication</label>';
            echo '<select name="medication_id" id="medication_id" class="form-control">';
            while ($medication = $medicationResult->fetch_assoc()) {
                echo '<option value="' . $medication['medication_id'] . '">' . htmlspecialchars($medication['name']) . '</option>';
            }
            echo '</select>';
            echo '</div>';

            echo '<div class="mb-3">';
            echo '<label for="notes" class="form-label">Prescription Notes</label>';
            echo '<textarea name="notes" id="notes" class="form-control" rows="4"></textarea>';
            echo '</div>';

            echo '<input type="hidden" name="patient_id" value="' . $patientId . '">';
            echo '<input type="hidden" name="appointment_id" value="' . $appointmentId . '">';
            echo '<button type="submit" class="btn btn-success">Save Prescription</button>';
            echo '</form>';
            echo '</div>';
        } else {
            echo '<div class="alert alert-warning">No medications available to prescribe.</div>';
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['medication_id'])) {
    // Handle saving the prescription
    $medicationId = $_POST['medication_id'];
    $notes = $_POST['notes'];
    $prescribedBy = $_SESSION['staff_id'];
    $prescriptionDate = date('Y-m-d H:i:s');
    $patientId = $_POST['patient_id'];

    // Insert prescription into the MedicationLog table
    $stmt = $conn->prepare("INSERT INTO MedicationLog (patient_id, medication_id, prescribed_by, prescription_date, notes) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiss", $patientId, $medicationId, $prescribedBy, $prescriptionDate, $notes);
    $stmt->execute();

    // Redirect back to the appointment page with success message
    header("Location: start_appointment.php?id=" . $_POST['appointment_id'] . "&success=Medication prescribed successfully.");
    exit;
}
?>