<?php
session_start();

// Ensure the user is a doctor
if (!isset($_SESSION["staff_id"]) || $_SESSION["role_id"] != 2) {
    header("Location: /hmss/pages/login.php");
    exit;
}

include('../includes/db.php');

$doctorId = $_SESSION["staff_id"];

// 1. Get total unique patients assigned to this doctor
$totalPatientsQuery = "
    SELECT COUNT(DISTINCT patient_id) AS total_patients 
    FROM appointments 
    WHERE doctor_id = ?
";
$stmt = $conn->prepare($totalPatientsQuery);
$stmt->bind_param("i", $doctorId);
$stmt->execute();
$result = $stmt->get_result();
$totalPatients = $result->fetch_assoc()['total_patients'];
$stmt->close();

// 2. Get total appointments for this doctor
$totalAppointmentsQuery = "
    SELECT COUNT(*) AS total_appointments 
    FROM appointments 
    WHERE doctor_id = ?
";
$stmt = $conn->prepare($totalAppointmentsQuery);
$stmt->bind_param("i", $doctorId);
$stmt->execute();
$result = $stmt->get_result();
$totalAppointments = $result->fetch_assoc()['total_appointments'];
$stmt->close();

// 3. Get today's upcoming appointments for this doctor
$todayAppointmentsQuery = "
    SELECT a.appointment_date, a.status, a.appointment_id, p.first_name, p.last_name 
    FROM appointments a
    JOIN patients p ON a.patient_id = p.patient_id
    WHERE a.doctor_id = ? 
      AND a.appointment_date >= CURDATE() 
      AND a.appointment_date < CURDATE() + INTERVAL 1 DAY 
      AND a.status = 'Scheduled'
    ORDER BY a.appointment_date ASC
";
$stmt = $conn->prepare($todayAppointmentsQuery);
$stmt->bind_param("i", $doctorId);
$stmt->execute();
$todayAppointmentsResult = $stmt->get_result();

?>

<?php include('../includes/header.php'); ?>

<main class="col-md-9 ms-sm-auto px-4 py-4">
    <h2>Doctor Dashboard</h2>

    <div class="row">
        <!-- Total Patients -->
        <div class="col-md-6">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Your Patients</h5>
                    <p class="card-text"><?php echo $totalPatients; ?> Patients</p>
                </div>
            </div>
        </div>

        <!-- Total Appointments -->
        <div class="col-md-6">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Your Appointments</h5>
                    <p class="card-text"><?php echo $totalAppointments; ?> Appointments</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Appointments -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">Today's Appointments</div>
        <div class="card-body">
        <dic class="row">
            <?php if ($todayAppointmentsResult->num_rows > 0): ?>
                <?php while ($row = $todayAppointmentsResult->fetch_assoc()): ?>
                    <?php 
                        // Calculate if the appointment is ready to start (if the appointment time is greater than the current time)
                        $appointmentTime = strtotime($row['appointment_date']);
                        $currentTime = time();
                    ?>
                   <div class="col-md-4">

                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></h5>
                            <p class="card-text">Time: <?= date('h:i A', $appointmentTime); ?></p>
                            <p class="card-text">Status: <?= htmlspecialchars($row['status']); ?></p>
                            
                            <!-- Check if appointment is scheduled and if the time has come to start it -->
                            <?php if ($appointmentTime > $currentTime): ?>
                                <a href="start_appointment.php?id=<?= $row['appointment_id']; ?>" class="btn btn-primary">Start Appointment</a>
                            <?php else: ?>
                                <span class="badge bg-secondary">Not yet time</span>
                            <?php endif; ?>
                        </div>
                    </div>
                            </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No scheduled appointments for today.</p>
            <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php
$stmt->close();
$conn->close();
include('../includes/footer.php');
?>
