<?php
session_start();
include('../includes/db.php');

if (!isset($_SESSION["staff_id"]) || ($_SESSION["role_id"] != 1 && $_SESSION["role_id"] != 2)) {
    header("Location: ../login.php");
    exit;
}

$staff_id = $_SESSION["staff_id"];
$role_id = $_SESSION["role_id"];

// Handle AJAX patient search
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    $q = trim($_GET['q'] ?? '');

    $stmt = $conn->prepare("
        SELECT patient_id, first_name, last_name, contact_info, dob 
        FROM Patients 
        WHERE first_name LIKE CONCAT('%', ?, '%') 
           OR last_name LIKE CONCAT('%', ?, '%') 
           OR contact_info LIKE CONCAT('%', ?, '%') 
           OR dob LIKE CONCAT('%', ?, '%') 
        LIMIT 20
    ");
    $stmt->bind_param("ssss", $q, $q, $q, $q);
    $stmt->execute();
    $result = $stmt->get_result();

    $patients = [];
    while ($row = $result->fetch_assoc()) {
        $patients[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($patients);
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $patient_id = isset($_POST['patient_id']) ? intval($_POST['patient_id']) : 0;
    $test_type = trim($_POST['test_type'] ?? '');
    $test_date = date('Y-m-d');

    if ($patient_id <= 0 || empty($test_type)) {
        $error = "Please select a valid patient and enter test type.";
    } else {
        // Check if patient exists
        $stmt = $conn->prepare("SELECT COUNT(*) AS count FROM Patients WHERE patient_id = ?");
        $stmt->bind_param("i", $patient_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result->fetch_assoc()['count'];

        if ($exists == 0) {
            $error = "Invalid patient selected.";
        } else {
            // Insert lab test
            $stmt = $conn->prepare("
                INSERT INTO LabTests 
                (patient_id, test_type, test_date, test_results, initiated_by, completed_by, initiated_role_id, completed_role_id, status) 
                VALUES (?, ?, ?, NULL, ?, NULL, ?, NULL, 'Requested')
            ");
            $stmt->bind_param("issii", $patient_id, $test_type, $test_date, $staff_id, $role_id);

            if ($stmt->execute()) {
                header("Location: lab-tests.php?success=Request submitted");
                exit;
            } else {
                $error = "Error submitting request: " . $stmt->error;
            }
        }
    }
}

$currentPage = 'lab_test_requests';
include('../includes/header.php');
?>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h2>Request Lab Test</h2>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($_GET['success']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="patient_id" class="form-label">Select Patient</label>
                    <select name="patient_id" id="patient_id" class="form-select" required></select>
                </div>

                <div class="mb-3">
                    <label for="test_type" class="form-label">Test Type</label>
                    <input type="text" name="test_type" id="test_type" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success">Submit Request</button>
                <a href="lab-tests.php" class="btn btn-secondary">Cancel</a>
            </form>
        </main>
    </div>
</div>

<!-- Include Select2 and jQuery -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('#patient_id').select2({
        placeholder: 'Search for a patient by name, contact or DOB',
        allowClear: true,
        ajax: {
            url: 'add_lab_test_request.php?ajax=1',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: data.map(function (patient) {
                        return {
                            id: patient.patient_id,
                            text: `${patient.first_name} ${patient.last_name} - ${patient.contact_info} - ${patient.dob}`
                        };
                    })
                };
            }
        }
    });
});
</script>

<script>
// Auto-dismiss alerts after 5 seconds
setTimeout(() => {
    const alert = document.querySelector('.alert-dismissible');
    if (alert) {
        alert.classList.remove('show');
        alert.classList.add('hide');
    }
}, 5000);
</script>

<?php include('../includes/footer.php'); ?>
