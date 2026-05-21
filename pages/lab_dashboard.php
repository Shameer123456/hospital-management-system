<?php
session_start();

// Only allow lab technician (assumed role_id = 3)
if (!isset($_SESSION["staff_id"]) || $_SESSION["role_id"] != 3) {
    header("Location: /hmss/pages/login.php");
    exit;
}

include('../includes/db.php');

$technicianId = $_SESSION["staff_id"];

// 1. Total lab tests assigned to this technician
$totalTestsQuery = "
    SELECT COUNT(*) AS total_tests 
    FROM labtests 
    WHERE completed_by = ?
";
$stmt = $conn->prepare($totalTestsQuery);
$stmt->bind_param("i", $technicianId);
$stmt->execute();
$totalTests = $stmt->get_result()->fetch_assoc()['total_tests'];
$stmt->close();

// 2. Pending tests (assigned or unassigned)
$pendingTestsQuery = "
    SELECT COUNT(*) AS pending_tests 
    FROM labtests 
    WHERE (completed_by = ? OR completed_by IS NULL) AND status = 'Requested'
";
$stmt = $conn->prepare($pendingTestsQuery);
$stmt->bind_param("i", $technicianId);
$stmt->execute();
$pendingTests = $stmt->get_result()->fetch_assoc()['pending_tests'];
$stmt->close();

// 3. Today's Lab Tests (assigned or unassigned)
$todayTestsQuery = "
    SELECT lt.test_id, lt.test_type, lt.status, lt.test_date, p.first_name, p.last_name 
    FROM labtests lt
    JOIN patients p ON lt.patient_id = p.patient_id
    WHERE (lt.completed_by = ? OR lt.completed_by IS NULL)
      AND DATE(lt.test_date) = CURDATE()
    ORDER BY lt.test_date ASC
";
$stmt = $conn->prepare($todayTestsQuery);
$stmt->bind_param("i", $technicianId);
$stmt->execute();
$todayTestsResult = $stmt->get_result();

include('../includes/header.php');
?>

<main class="col-md-9 ms-sm-auto px-4 py-4">
    <h2>Lab Technician Dashboard</h2>

    <div class="row">
        <!-- Total Tests -->
        <div class="col-md-6">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Lab Tests</h5>
                    <p class="card-text"><?= $totalTests; ?> Tests</p>
                </div>
            </div>
        </div>

        <!-- Pending Tests -->
        <div class="col-md-6">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">Pending Lab Tests</h5>
                    <p class="card-text"><?= $pendingTests; ?> Pending</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Lab Tests -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">Today's Lab Tests</div>
        <div class="card-body">
            <div class="row">
                <?php if ($todayTestsResult->num_rows > 0): ?>
                    <?php while ($row = $todayTestsResult->fetch_assoc()): ?>
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></h5>
                                    <p class="card-text">Test: <?= htmlspecialchars($row['test_type']); ?></p>
                                    <p class="card-text">Time: <?= date('h:i A', strtotime($row['test_date'])); ?></p>
                                    <p class="card-text">
                                        Status:
                                        <span class="badge bg-<?= 
                                            $row['status'] == 'Completed' ? 'success' : 
                                            ($row['status'] == 'In Progress' ? 'warning' : 'secondary'); ?>">
                                            <?= htmlspecialchars($row['status']); ?>
                                        </span>
                                    </p>
                                    <?php if ($row['status'] == 'Requested'): ?>
                                        <a href="finish_lab_test.php?id=<?= $row['test_id']; ?>" class="btn btn-sm btn-primary">Start Test</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No lab tests scheduled for today.</p>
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
