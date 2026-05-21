<?php
session_start();
if (!isset($_SESSION["staff_id"]) || ($_SESSION["role_id"] != 1 && $_SESSION["role_id"] != 2)) {
    header("Location: ../login.php");
    exit;
}

include('../includes/db.php');
$currentPage = 'appointments';
include('../includes/header.php');

// Handle status filter
$statusFilter = isset($_GET['status']) ? $_GET['status'] : '';
$dateFilter = isset($_GET['date']) ? $_GET['date'] : '';

// Build the query for fetching appointments with filters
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
    WHERE 1
";

if (!empty($statusFilter)) {
    $appointmentsQuery .= " AND Appointments.status = ?";
}

if (!empty($dateFilter)) {
    $appointmentsQuery .= " AND DATE(Appointments.appointment_date) = ?";
}

$appointmentsQuery .= " ORDER BY Appointments.appointment_date DESC";

// Prepare the statement
$stmt = $conn->prepare($appointmentsQuery);

// Bind parameters for prepared statement
if (!empty($statusFilter) && !empty($dateFilter)) {
    $stmt->bind_param("ss", $statusFilter, $dateFilter);
} elseif (!empty($statusFilter)) {
    $stmt->bind_param("s", $statusFilter);
} elseif (!empty($dateFilter)) {
    $stmt->bind_param("s", $dateFilter);
}

// Execute the statement
$stmt->execute();
$appointmentsResult = $stmt->get_result();

if (!$appointmentsResult) {
    die("Error fetching appointments: " . $conn->error);
}
?>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h2>Manage Appointments</h2>

            <a class="btn btn-primary mb-3" href="add_appointment.php">Schedule New Appointment</a>

            <!-- Filter Form -->
            <form method="GET" class="mb-3 row">
                <div class="col-md-3">
                    <label for="status" class="form-label">Filter by Status</label>
                    <select name="status" id="status" class="form-select" onchange="this.form.submit()">
                        <option value="">All</option>
                        <option value="Scheduled" <?= $statusFilter == 'Scheduled' ? 'selected' : '' ?>>Scheduled</option>
                        <option value="Completed" <?= $statusFilter == 'Completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="Cancelled" <?= $statusFilter == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="date" class="form-label">Filter by Date</label>
                    <input type="date" name="date" id="date" class="form-control" value="<?= $dateFilter ?>" onchange="this.form.submit()">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <a href="appointments.php" class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Appointment No</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Status</th>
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
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td>
                            <a href="edit_appointment.php?id=<?= $row['appointment_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete_appointment.php?id=<?= $row['appointment_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this appointment?')">Delete</a>

                            <?php if ($row['status'] === 'Completed'): ?>
                            <button class="btn btn-sm btn-info mt-1" data-bs-toggle="modal" data-bs-target="#notesModal<?= $row['appointment_id'] ?>">Notes</button>

                            <!-- Notes Modal -->
                            <div class="modal fade" id="notesModal<?= $row['appointment_id'] ?>" tabindex="-1" aria-labelledby="notesModalLabel<?= $row['appointment_id'] ?>" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header bg-dark text-white">
                                            <h5 class="modal-title" id="notesModalLabel<?= $row['appointment_id'] ?>">Appointment Notes</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <?= nl2br(htmlspecialchars($row['notes'] ?? 'No notes available.')) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <!-- Upcoming Appointments Section -->
            <?php
            $currentDateTime = date("Y-m-d H:i:s");
            $upcomingQuery = "
                SELECT 
                    Patients.first_name AS patient_first_name,
                    Patients.last_name AS patient_last_name,
                    Appointments.appointment_id,
                    Appointments.appointment_date
                FROM Appointments
                JOIN Patients ON Appointments.patient_id = Patients.patient_id
                WHERE Appointments.appointment_date > ? 
                    AND Appointments.status = 'Scheduled'
                ORDER BY Appointments.appointment_date ASC
                LIMIT 5
            ";
            $stmt = $conn->prepare($upcomingQuery);
            $stmt->bind_param("s", $currentDateTime);
            $stmt->execute();
            $upcomingResult = $stmt->get_result();
            ?>

            <div class="card mb-3 d-inline-block ms-3" style="width: 20rem;">
                <div class="card-header bg-success text-white">New Appointments</div>
                <ul class="list-group list-group-flush">
                    <?php if ($upcomingResult->num_rows > 0): ?>
                    <?php while ($row = $upcomingResult->fetch_assoc()): ?>
                    <li class="list-group-item">
                        <?= htmlspecialchars($row['patient_first_name'] . ' ' . $row['patient_last_name']) ?><br>
                        <small class="text-muted"><?= date("d M Y, h:i A", strtotime($row['appointment_date'])) ?></small><br>
                        <?php
                            $appointmentDate = date("Y-m-d", strtotime($row['appointment_date']));
                            $todayDate = date("Y-m-d");
                            if ($appointmentDate == $todayDate): ?>
                        <a href="start_appointment.php?id=<?= $row['appointment_id'] ?>" class="btn btn-primary btn-sm mt-2">Start Appointment</a>
                        <?php endif; ?>
                    </li>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <li class="list-group-item">No upcoming appointments.</li>
                    <?php endif; ?>
                </ul>
            </div>

        </main>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
