<?php
session_start();
if (!isset($_SESSION["staff_id"]) || ($_SESSION["role_id"] != 1 && $_SESSION["role_id"] != 2)) {
    header("Location: ../login.php");
    exit;
}

include('../includes/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_appointment'])) {
    $patient_id = intval($_POST['patient_id']);
    $doctor_id = intval($_POST['doctor_id']);
    $appointment_date = $_POST['appointment_date'];
    $status = $_POST['status'];

    // Validate inputs
    if (empty($patient_id) || empty($doctor_id) || empty($appointment_date) || empty($status)) {
        echo "<script>alert('All fields are required. Please fill out the form completely.');</script>";
    } else {
        // Insert the new appointment into the Appointments table
        $sql = "INSERT INTO Appointments (patient_id, doctor_id, appointment_date, status) 
                VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiss", $patient_id, $doctor_id, $appointment_date, $status);

        if ($stmt->execute()) {
            header("Location: appointments.php?message=Appointment added successfully");
            exit;
        } else {
            echo "<script>alert('Error adding appointment: " . $stmt->error . "');</script>";
        }
    }
}

// Fetch patients for dropdown
$patientsQuery = "SELECT patient_id, first_name, last_name FROM Patients";
$patientsResult = $conn->query($patientsQuery);
if (!$patientsResult) {
    die("Error fetching patients: " . $conn->error);
}

// Fetch doctors for dropdown
$doctorsQuery = "SELECT staff_id, first_name, last_name FROM Staff WHERE role_id = 2";
$doctorsResult = $conn->query($doctorsQuery);
if (!$doctorsResult) {
    die("Error fetching doctors: " . $conn->error);
}

include('../includes/header.php');
?>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h2>Schedule Appointment</h2>
            
            <!-- Show success or error messages -->
            <?php if (isset($_GET['message'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_GET['message']) ?></div>
            <?php endif; ?>
            
            <form action="add_appointment.php" method="POST">
                <div class="mb-3">
                    <label for="patient_id" class="form-label">Patient</label>
                    <select class="form-select" id="patient_id" name="patient_id" required>
                        <?php while ($patient = $patientsResult->fetch_assoc()): ?>
                        <option value="<?= $patient['patient_id'] ?>">
                            <?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="doctor_id" class="form-label">Doctor</label>
                    <select class="form-select" id="doctor_id" name="doctor_id" required>
                        <?php while ($doctor = $doctorsResult->fetch_assoc()): ?>
                        <option value="<?= $doctor['staff_id'] ?>">
                            <?= htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="appointment_date" class="form-label">Appointment Date</label>
                    <input type="datetime-local" id="appointment_date" name="appointment_date" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="Scheduled">Scheduled</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>

                <button type="submit" name="add_appointment" class="btn btn-primary">Save Appointment</button>
                <a class="btn btn-secondary mb-3" href="appointments.php" style="float:right;">Back</a>
            </form>
        </main>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
