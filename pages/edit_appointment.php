<?php
ob_start();  // Start output buffering

session_start();
if (!isset($_SESSION["staff_id"]) || ($_SESSION["role_id"] != 1 && $_SESSION["role_id"] != 2)) {
    header("Location: ../login.php");
    exit;
}

include('../includes/db.php');
$currentPage = 'appointments';
include('../includes/header.php');

// Validate ID
if (!isset($_GET['id'])) {
    header("Location: appointments.php");
    exit;
}

$appointment_id = $_GET['id'];

// Fetch current appointment data
$sql = "
    SELECT * FROM Appointments 
    WHERE appointment_id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $appointment_id);
$stmt->execute();
$result = $stmt->get_result();
$appointment = $result->fetch_assoc();

if (!$appointment) {
    echo "<script>alert('Appointment not found.'); window.location.href='appointments.php';</script>";
    exit;
}

// Fetch patients list for dropdown
$patientsResult = $conn->query("SELECT patient_id, first_name, last_name FROM Patients");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_appointment'])) {
    $patient_id = $_POST['patient_id'];
    $appointment_date = $_POST['appointment_date'];
    $status = $_POST['status'];

    $sql = "UPDATE Appointments SET patient_id = ?, appointment_date = ?, status = ? WHERE appointment_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issi", $patient_id, $appointment_date, $status, $appointment_id);

    if ($stmt->execute()) {
        header("Location: appointments.php");
        exit;
    } else {
        echo "<script>alert('Error updating appointment.');</script>";
    }
}
?>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h2>Edit Appointment</h2>

            <form action="edit_appointment.php?id=<?= $appointment['appointment_id'] ?>" method="POST">
                <div class="mb-3">
                    <label for="patient_id" class="form-label">Patient</label>
                    <select class="form-select" id="patient_id" name="patient_id" required>
                        <?php while ($row = $patientsResult->fetch_assoc()): ?>
                        <option value="<?= $row['patient_id'] ?>"
                            <?= $row['patient_id'] == $appointment['patient_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="appointment_date" class="form-label">Appointment Date & Time</label>
                    <input type="datetime-local" class="form-control" id="appointment_date" name="appointment_date"
                        value="<?= date('Y-m-d\TH:i', strtotime($appointment['appointment_date'])) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="Scheduled" <?= $appointment['status'] == 'Scheduled' ? 'selected' : '' ?>>
                            Scheduled</option>
                        <option value="Completed" <?= $appointment['status'] == 'Completed' ? 'selected' : '' ?>>
                            Completed</option>
                    </select>
                </div>

                <button type="submit" name="edit_appointment" class="btn btn-primary">Update Appointment</button>
            </form>
        </main>
    </div>
</div>

<?php include('../includes/footer.php'); ?>

<?php
ob_end_flush();  // End output buffering and send the output
?>
