<?php
session_start();
if (!isset($_SESSION["staff_id"]) || !in_array($_SESSION["role_id"], [1])) {
    header("Location: /hmss/pages/login.php");
    exit;
}

include('../includes/db.php');

// Query total staff
$totalStaffQuery = "SELECT COUNT(*) AS total_staff FROM Staff";
$totalStaff = $conn->query($totalStaffQuery)->fetch_assoc()['total_staff'];

// Query total patients
$totalPatientsQuery = "SELECT COUNT(*) AS total_patients FROM Patients";
$totalPatients = $conn->query($totalPatientsQuery)->fetch_assoc()['total_patients'];

// Query upcoming appointments
$upcomingAppointmentsQuery = "
    SELECT COUNT(*) AS total_appointments 
    FROM Appointments 
    WHERE  status = 'Scheduled'
";
$totalAppointments = $conn->query($upcomingAppointmentsQuery)->fetch_assoc()['total_appointments'];

// Query lab test requests with status = 'Requested'
$labTestQuery = "SELECT COUNT(*) AS total_requests FROM LabTests WHERE status = 'Requested'";
$totalLabTests = $conn->query($labTestQuery)->fetch_assoc()['total_requests'];

$conn->close();

$currentPage = 'dashboard';
include('../includes/header.php');
?>

<main class="col-md-9 ms-sm-auto px-4 py-4">
    <h2>Admin Dashboard</h2>
    <p>Welcome back, Admin! Here’s an overview of the hospital’s current stats:</p>

    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3 position-relative">
                <div class="card-body">
                    <h5 class="card-title">Total Staff</h5>
                    <p class="card-text"><?php echo $totalStaff; ?> Staff Members</p>
                    <span class="badge bg-light text-dark position-absolute top-0 end-0 m-2"><?php echo $totalStaff; ?></span>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success mb-3 position-relative">
                <div class="card-body">
                    <h5 class="card-title">Total Patients</h5>
                    <p class="card-text"><?php echo $totalPatients; ?> Patients</p>
                    <span class="badge bg-light text-dark position-absolute top-0 end-0 m-2"><?php echo $totalPatients; ?></span>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3 position-relative">
                <div class="card-body">
                    <h5 class="card-title">Schadual Appointments</h5>
                    <p class="card-text"><?php echo $totalAppointments; ?> Appointments</p>
                    <span class="badge bg-light text-dark position-absolute top-0 end-0 m-2"><?php echo $totalAppointments; ?></span>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-info mb-3 position-relative">
                <div class="card-body">
                    <h5 class="card-title">Lab Test Requests</h5>
                    <p class="card-text"><?php echo $totalLabTests; ?> Requested</p>
                    <a href="start_lab_test.php" class="btn btn-light btn-sm mt-2">View Requests</a>
                    <span class="badge bg-light text-dark position-absolute top-0 end-0 m-2"><?php echo $totalLabTests; ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Optional Charts -->
    <div class="row mt-4">
        <div class="col-md-6">
            <canvas id="admissionsChart"></canvas>
        </div>
        <div class="col-md-6">
            <canvas id="workloadChart"></canvas>
        </div>
    </div>
</main>
</div>
</div>

<?php include('../includes/footer.php'); ?>

<!-- Optional ChartJS Scripts -->
<script>
    var ctx2 = document.getElementById('workloadChart').getContext('2d');
    var workloadChart = new Chart(ctx2, {
        type: 'line',
        data: {
            labels: ['Doctor', 'Nurse', 'Technician', 'Admin'],
            datasets: [{
                label: 'Staff Workload',
                data: [5, 8, 2, 4],
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
