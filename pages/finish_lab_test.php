<?php
session_start();

// Ensure the user is logged in and has the correct role
if (!isset($_SESSION["staff_id"]) || $_SESSION["role_id"] != 1 && $_SESSION["role_id"] != 3) {
    header("Location: ../login.php");
    exit;
}

include('../includes/db.php');
$currentPage = 'process_lab_test';
include('../includes/header.php');

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $testId = $_POST['test_id'];
    $testResults = $conn->real_escape_string($_POST['test_results']);
    $status = "Completed";

    $updateQuery = "
        UPDATE labtests 
        SET status = '$status', test_results = '$testResults', 
            completed_by = {$_SESSION['staff_id']}, completed_role_id = {$_SESSION['role_id']}
        WHERE test_id = $testId
    ";

    if ($conn->query($updateQuery) === TRUE) {
        echo "<script>
                alert('Test marked as completed and results saved successfully.');
                window.location.href = 'start_lab_test.php';
              </script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

// Load test data for display
if (isset($_GET['id'])) {
    $testId = $_GET['id'];
    $query = "SELECT * FROM labtests WHERE test_id = $testId";
    $result = $conn->query($query);
    $test = $result->fetch_assoc();
} else {
    echo "Test ID not provided.";
    exit;
}
?>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h2>Finish Lab Test</h2>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    Lab Test ID: <?= htmlspecialchars($test['test_id']); ?>
                </div>
                <div class="card-body">
                    <form method="POST"
                        onsubmit="return confirm('Are you sure you want to mark this test as completed?');">
                        <input type="hidden" name="test_id" value="<?= $test['test_id']; ?>" />

                        <div class="mb-3">
                            <label for="test_results" class="form-label">Test Results <span
                                    class="text-danger">*</span></label>
                            <textarea id="test_results" name="test_results" class="form-control" rows="6"
                                placeholder="Enter detailed findings, values, and observations here..."
                                required><?= htmlspecialchars($test['test_results']); ?></textarea>
                        </div>


                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <input type="text" class="form-control" id="status" value="Completed" disabled>
                        </div>

                        <button type="submit" class="btn btn-success">Update & Mark as Completed</button>
                        <a href="start_lab_test.php" class="btn btn-secondary ms-2"
                            onclick="return confirm('Are you sure you want to cancel? Any changes will be lost.');">
                            Cancel
                        </a>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include('../includes/footer.php'); ?>