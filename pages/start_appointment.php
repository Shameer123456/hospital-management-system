<?php
session_start();
if (!isset($_SESSION["staff_id"]) || ($_SESSION["role_id"] != 1 && $_SESSION["role_id"] != 2)) {
    header("Location: ../login.php");
    exit;
}



include('../includes/db.php');

if (isset($_GET['id'])) {
    $appointmentId = $_GET['id'];

    $appointmentQuery = "
        SELECT 
            Appointments.appointment_id, 
            Appointments.appointment_date, 
            Appointments.status, 
            Appointments.notes,
            Patients.patient_id,
            Patients.first_name AS patient_first_name,
            Patients.last_name AS patient_last_name,
            Patients.medical_history
        FROM Appointments
        JOIN Patients ON Appointments.patient_id = Patients.patient_id
        WHERE Appointments.appointment_id = ?
    ";
    $stmt = $conn->prepare($appointmentQuery);
    $stmt->bind_param("i", $appointmentId);
    $stmt->execute();
    $appointmentResult = $stmt->get_result();

    if ($appointmentResult->num_rows > 0) {
        $appointment = $appointmentResult->fetch_assoc();
    } else {
        die("Appointment not found.");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['medical_history']) || isset($_POST['appointment_notes'])) {
            $newMedicalHistory = $_POST['medical_history'];
            $appointmentNotes = $_POST['appointment_notes'];

            $stmt = $conn->prepare("UPDATE Patients SET medical_history = ? WHERE patient_id = ?");
            $stmt->bind_param("si", $newMedicalHistory, $appointment['patient_id']);
            $stmt->execute();

            $stmt = $conn->prepare("UPDATE Appointments SET notes = ? WHERE appointment_id = ?");
            $stmt->bind_param("si", $appointmentNotes, $appointmentId);
            $stmt->execute();

            header("Location: start_appointment.php?id=$appointmentId&success=Changes saved successfully.");
            exit;
        }

        if (isset($_POST['finish_appointment']) && $_POST['finish_appointment'] == '1') {
            $stmt = $conn->prepare("UPDATE Appointments SET status = 'Completed' WHERE appointment_id = ?");
            $stmt->bind_param("i", $appointmentId);
            $stmt->execute();

            header("Location: start_appointment.php?id=$appointmentId&success=Appointment marked as completed.");
            exit;
        }
    }
} else {
    die("No appointment ID provided.");
}
?>

<?php include('../includes/header.php'); ?>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h2>Start Appointment</h2>

            <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success mt-3"><?= htmlspecialchars($_GET['success']) ?></div>
            <?php endif; ?>

            <div class="mb-3">
                <strong>Patient:</strong>
                <?= htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']) ?><br>
                <strong>Appointment Date:</strong>
                <?= date("d M Y, h:i A", strtotime($appointment['appointment_date'])) ?><br>
                <strong>Status:</strong>
                <?= htmlspecialchars($appointment['status']) ?>
            </div>

            <!-- Prescribe Medication -->
            <form method="POST" action="appointment_prescription.php?patient_id=<?= $appointment['patient_id'] ?>"
                class="mb-4">
                <button type="submit" class="btn btn-primary">Prescribe Medication</button>
            </form>

            <!-- Form: Medical History + Notes -->
            <form method="POST" id="updateForm">
                <div class="mb-3">
                    <label for="medical_history" class="form-label">Medical History</label>
                    <p id="medical_history_text"><?= htmlspecialchars($appointment['medical_history']) ?></p>
                    <textarea class="form-control" id="medical_history" name="medical_history" rows="4"
                        style="display:none;"><?= htmlspecialchars($appointment['medical_history']) ?></textarea>
                    <button type="button" id="edit_medical_history" class="btn btn-warning mt-2">Edit Medical
                        History</button>
                </div>

                <div class="mb-3">
                    <label for="appointment_notes" class="form-label">Appointment Notes</label>
                    <textarea class="form-control" id="appointment_notes" name="appointment_notes"
                        rows="4"><?= htmlspecialchars($appointment['notes'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>

            <?php if ($appointment['status'] == 'Scheduled'): ?>
            <form method="POST" onsubmit="return confirm('Are you sure you want to finish this appointment?');">
                <input type="hidden" name="finish_appointment" value="1">
                <input type="hidden" name="appointment_id" value="<?= $appointment['appointment_id'] ?>">
                <button type="submit" class="btn btn-success mt-3">Finish Appointment</button>
            </form>
            <?php endif; ?>
        </main>
    </div>
</div>

<?php include('../includes/footer.php'); ?>

<script>
const editBtn = document.getElementById('edit_medical_history');
let isEditing = false;

editBtn.addEventListener('click', function() {
    const medicalText = document.getElementById('medical_history_text');
    const medicalArea = document.getElementById('medical_history');

    if (!isEditing) {
        medicalText.style.display = 'none';
        medicalArea.style.display = 'block';
        editBtn.textContent = 'Save Medical History';
        isEditing = true;
    } else {
        document.getElementById('updateForm').submit();
    }
});
</script>