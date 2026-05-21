<?php
session_start();
if (!isset($_SESSION["staff_id"]) || ($_SESSION["role_id"] != 1 && $_SESSION["role_id"] != 2 && $_SESSION["role_id"] != 3)) {
    header("Location: ../login.php");
    exit;
}

include('../includes/db.php');
$currentPage = 'lab_tests';
include('../includes/header.php');

$selectedStatus = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

$query = "
    SELECT 
        lt.test_id,
        lt.test_type,
        lt.test_date,
        lt.test_results,
        lt.status,
        p.first_name AS patient_first_name,
        p.last_name AS patient_last_name,
        p.dob,
        si.first_name AS initiated_by_first_name,
        si.last_name AS initiated_by_last_name,
        sc.first_name AS completed_by_first_name,
        sc.last_name AS completed_by_last_name
    FROM LabTests lt
    JOIN Patients p ON lt.patient_id = p.patient_id
    LEFT JOIN Staff si ON lt.initiated_by = si.staff_id
    LEFT JOIN Staff sc ON lt.completed_by = sc.staff_id
    WHERE 1
";

if ($selectedStatus) {
    $query .= " AND lt.status = '$selectedStatus' ";
}
if ($search) {
    $query .= " AND (p.first_name LIKE '%$search%' OR p.last_name LIKE '%$search%') ";
}

$query .= " ORDER BY lt.test_date DESC";

$result = $conn->query($query);
?>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h2>Lab Test Requests</h2>

            <form method="GET" action="" class="mb-3">
                <div class="row">
                    <div class="col-md-3">
                        <label for="status" class="form-label">Filter by Status</label>
                        <select name="status" id="status" class="form-select" onchange="this.form.submit()">
                            <option value="">All</option>
                            <option value="Requested" <?= $selectedStatus == 'Requested' ? 'selected' : ''; ?>>Requested
                            </option>
                            <option value="Completed" <?= $selectedStatus == 'Completed' ? 'selected' : ''; ?>>Completed
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="search" class="form-label">Search Patient</label>
                        <input type="text" name="search" id="search" class="form-control"
                            placeholder="Enter patient name" value="<?= htmlspecialchars($search) ?>">
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-success me-2">Apply Filters</button>
                        <a href="lab-tests.php" class="btn btn-secondary">Reset</a>
                    </div>
<?php  if($_SESSION["role_id"] == 3 ){ ?>
                   
                    <?php } else{?>

                        <div class="col-md-2 d-flex align-items-end justify-content-end">
                        <a class="btn btn-primary" href="add_lab_test_request.php">
                            Request New Lab Test
                        </a>
                    </div>

                    <?php  }?>
                </div>
            </form>

            <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Test ID</th>
                            <th>Patient</th>
                            <th>DOB</th>
                            <th>Test Type</th>
                            <th>Test Date</th>
                            <th>Status</th>
                            <th>Initiated By</th>
                            <th>Completed By</th>
                            <th>Results</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['test_id']) ?></td>
                            <td><?= htmlspecialchars($row['patient_first_name'] . ' ' . $row['patient_last_name']) ?>
                            </td>
                            <td><?= date("d M Y", strtotime($row['dob'])) ?></td>
                            <td><?= htmlspecialchars($row['test_type']) ?></td>
                            <td><?= date("d M Y", strtotime($row['test_date'])) ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                            <td><?= htmlspecialchars($row['initiated_by_first_name'] . ' ' . $row['initiated_by_last_name']) ?>
                            </td>
                            <td>
                                <?= $row['completed_by_first_name'] ? 
                                            htmlspecialchars($row['completed_by_first_name'] . ' ' . $row['completed_by_last_name']) : '-' ?>
                            </td>
                            <td><?= $row['test_results'] ? htmlspecialchars($row['test_results']) : '-' ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="alert alert-info">No lab test requests found.</div>
            <?php endif; ?>
        </main>
    </div>
</div>

<?php include('../includes/footer.php'); ?>