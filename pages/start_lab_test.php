<?php
session_start();
if (!isset($_SESSION["staff_id"]) || $_SESSION["role_id"] != 1 && $_SESSION["role_id"] != 3) {
    header("Location: ../login.php");
    exit;
}

include('../includes/db.php');
$currentPage = 'start_lab_test';
include('../includes/header.php');

// Fetch all requested lab tests
$pendingQuery = "
    SELECT 
        labtests.test_id,
        patients.first_name AS patient_first_name,
        patients.last_name AS patient_last_name,
        patients.dob,
        labtests.test_type,
        labtests.test_date,
        labtests.status
    FROM labtests
    JOIN patients ON labtests.patient_id = patients.patient_id
    WHERE labtests.status = 'Requested'
    ORDER BY labtests.test_date ASC
";

$pendingResult = $conn->query($pendingQuery);
if (!$pendingResult) {
    die("Error fetching lab tests: " . $conn->error);
}
?>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h2>Pending Lab Tests</h2>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Test No</th>
                        <th>Patient</th>
                        <th>DOB</th>
                        <th>Test Type</th>
                        <th>Test Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $testid = 1;
                    while ($row = $pendingResult->fetch_assoc()): ?>
                    <tr>
                        <td><?= $testid++; ?></td>
                        <td><?= htmlspecialchars($row['patient_first_name'] . ' ' . $row['patient_last_name']); ?></td>
                        <td><?= htmlspecialchars(date("d M Y", strtotime($row['dob']))); ?></td>
                        <td><?= htmlspecialchars($row['test_type']); ?></td>
                        <td><?= date("d M Y, h:i A", strtotime($row['test_date'])); ?></td>
                        <td><?= htmlspecialchars($row['status']); ?></td>
                        <td>
                            <button class="btn btn-warning btn-sm start-test" data-test-id="<?= $row['test_id']; ?>"
                                onclick="startTest(<?= $row['test_id']; ?>)">
                                Start Test
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </main>
    </div>
</div>

<script type="text/javascript">
function startTest(testId) {
    // Confirm with the user before proceeding
    if (confirm(
            "If you start the test, the test results have to be uploaded and the status will be changed to 'Completed' when confirmed changes are applied. Do you want to continue?"
        )) {
        // Redirect to finish_lab_test.php with the test ID
        window.location.href = "finish_lab_test.php?id=" + testId;
    }
}
</script>

<?php include('../includes/footer.php'); ?>