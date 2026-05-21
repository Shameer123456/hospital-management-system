<?php
session_start();
if (!isset($_SESSION["staff_id"]) || ($_SESSION["role_id"] != 1 && $_SESSION["role_id"] != 2)) {
    header("Location: ../login.php");
    exit;
}

include('../includes/db.php');
$currentPage = 'diagnoses';
include('../includes/header.php');

// Fetch completed appointments with notes
$appointmentsQuery = "
    SELECT 
        Appointments.appointment_id, 
        Patients.first_name AS patient_first_name, 
        Patients.last_name AS patient_last_name, 
        Staff.first_name AS doctor_first_name, 
        Staff.last_name AS doctor_last_name, 
        Appointments.appointment_date, 
        Appointments.status,
        Appointments.notes
    FROM Appointments
    JOIN Patients ON Appointments.patient_id = Patients.patient_id
    JOIN Staff ON Appointments.doctor_id = Staff.staff_id
    WHERE Appointments.status = 'Completed'
    ORDER BY Appointments.appointment_date DESC
";

$appointmentsResult = $conn->query($appointmentsQuery);
if (!$appointmentsResult) {
    die("Error fetching appointments: " . $conn->error);
}

// Handle adding a diagnosis
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_diagnosis'])) {
    $appointment_id = $_POST['appointment_id'];
    $diagnosis_description = $_POST['diagnosis_description'];
    $doctor_id = $_SESSION["staff_id"]; // Get logged-in doctor's ID

    // Insert the diagnosis into the database
    $insertDiagnosisQuery = "
        INSERT INTO Diagnoses (appointment_id, patient_id, doctor_id, diagnosis_description, diagnosis_date) 
        VALUES (?, (SELECT patient_id FROM Appointments WHERE appointment_id = ?), ?, ?, NOW())
    ";
    
    $stmt = $conn->prepare($insertDiagnosisQuery);
    $stmt->bind_param("iiis", $appointment_id, $appointment_id, $doctor_id, $diagnosis_description);
    if ($stmt->execute()) {
        echo '<div class="alert alert-success">Diagnosis added successfully!</div>';
    } else {
        echo '<div class="alert alert-danger">Error adding diagnosis: ' . $stmt->error . '</div>';
    }
}
?>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h2>Completed Appointments & Add Diagnosis</h2>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Appointment No</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 111; ?>
                    <?php while ($row = $appointmentsResult->fetch_assoc()): ?>
                    <tr>
                        <td>APN <?= $i++; ?></td>
                        <td><?= htmlspecialchars($row['patient_first_name'] . ' ' . $row['patient_last_name']) ?></td>
                        <td><?= htmlspecialchars($row['doctor_first_name'] . ' ' . $row['doctor_last_name']) ?></td>
                        <td><?= date("d M Y, h:i A", strtotime($row['appointment_date'])) ?></td>
                        <td><?= nl2br(htmlspecialchars($row['notes'] ?? 'No notes available.')) ?></td>
                        <td>
                            <!-- Add Diagnosis Button -->
                            <button class="btn btn-sm btn-info mt-1" data-bs-toggle="modal"
                                data-bs-target="#addDiagnosisModal<?= $row['appointment_id'] ?>">Add Diagnosis</button>

                            <!-- Add Diagnosis Modal -->
                            <div class="modal fade" id="addDiagnosisModal<?= $row['appointment_id'] ?>" tabindex="-1"
                                aria-labelledby="addDiagnosisModalLabel<?= $row['appointment_id'] ?>"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header bg-dark text-white">
                                            <h5 class="modal-title"
                                                id="addDiagnosisModalLabel<?= $row['appointment_id'] ?>">
                                                Add Diagnosis for Appointment <?= $i; ?>
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white"
                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST" action="diagnoses.php">
                                                <input type="hidden" name="appointment_id"
                                                    value="<?= $row['appointment_id'] ?>">
                                                <div class="mb-3">
                                                    <label for="diagnosis_description" class="form-label">Diagnosis
                                                        Description</label>
                                                    <textarea name="diagnosis_description" id="diagnosis_description"
                                                        class="form-control" rows="3" required></textarea>
                                                </div>
                                                <button type="submit" name="add_diagnosis" class="btn btn-primary">Add
                                                    Diagnosis</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </main>
    </div>
</div>

<?php include('../includes/footer.php'); ?>