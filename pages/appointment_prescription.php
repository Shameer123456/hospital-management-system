<?php
session_start();
include('../includes/db.php');

if (!isset($_SESSION["staff_id"])) {
    header("Location: ../login.php");
    exit;
}

$currentPage = 'appointments';
$staff_id = $_SESSION["staff_id"];

$patient_id = $_GET['patient_id'] ?? '';
$appointment_id = $_GET['appointment_id'] ?? '';
$patient_name = '';

if ($patient_id) {
    $stmt = $conn->prepare("SELECT first_name, last_name FROM Patients WHERE patient_id = ?");
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $stmt->bind_result($first, $last);
    if ($stmt->fetch()) {
        $patient_name = "$first $last";
    }
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_all'])) {
    $patient_id = $_POST['patient_id'];
    $appointment_id = $_POST['appointment_id'];
    $prescriptions = json_decode($_POST['grid_data'], true);
    $prescription_date = date('Y-m-d');

    if (empty($patient_id) || empty($prescriptions)) {
        $error = "Patient and at least one medication must be selected.";
    } else {
        $stmt = $conn->prepare("INSERT INTO MedicationLog (patient_id, medication_id, prescribed_by, prescription_date, notes) VALUES (?, ?, ?, ?, ?)");
        foreach ($prescriptions as $item) {
            $stmt->bind_param("iiiss", $patient_id, $item['medication_id'], $staff_id, $prescription_date, $item['text']);
            $stmt->execute();
        }
        $_SESSION['prescription_success'] = true;

        // ✅ Redirect back to start_appointment.php with appointment_id
        header("Location: start_appointment.php?id=$appointment_id&success=1");
        exit;
    }
}

include('../includes/header.php');
?>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h2>Prescribe Medication</h2>

            <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">Prescriptions saved successfully!</div>
            <script>
            setTimeout(function() {
                window.location.href =
                    'start_appointment.php?id=<?= htmlspecialchars($appointment_id) ?>';
            }, 2000);
            </script>
            <?php endif; ?>

            <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" id="gridForm">
                <div class="mb-3">
                    <label class="form-label">Patient</label>
                    <input type="text" class="form-control"
                        value="<?= htmlspecialchars($patient_name ?: 'Unknown Patient') ?>" readonly>
                    <input type="hidden" name="patient_id" value="<?= htmlspecialchars($patient_id) ?>">
                    <input type="hidden" name="appointment_id" value="<?= htmlspecialchars($appointment_id) ?>">
                </div>

                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="medication_id" class="form-label">Select Medication</label>
                        <select id="medication_id" class="form-select">
                            <option value="">-- Select Medication --</option>
                            <?php
                            $medications = $conn->query("SELECT medication_id, name FROM Medications ORDER BY name");
                            if ($medications) {
                                while ($m = $medications->fetch_assoc()):
                            ?>
                            <option value="<?= $m['medication_id'] ?>"><?= htmlspecialchars($m['name']) ?></option>
                            <?php endwhile; } ?>
                        </select>
                    </div>

                    <div class="col-md-5">
                        <label for="medication_note" class="form-label">Notes (optional)</label>
                        <input type="text" id="medication_note" class="form-control">
                    </div>

                    <div class="col-md-2">
                        <button type="button" id="addToGrid" class="btn btn-success">Save to Grid</button>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>Prescription Grid</h5>
                    <table class="table table-bordered" id="prescriptionGrid">
                        <thead class="table-dark">
                            <tr>
                                <th>Medication</th>
                                <th>Note</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <input type="hidden" name="grid_data" id="grid_data">
                <button type="submit" name="submit_all" class="btn btn-primary mt-3">Submit All Prescriptions</button>
            </form>
            <hr>

            <?php include('../includes/footer.php'); ?>

            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

            <script>
            $(document).ready(function() {
                const medicationMap = {};
                <?php
                if ($medications) {
                    $medications->data_seek(0);
                    while ($m = $medications->fetch_assoc()):
                ?>
                medicationMap[<?= $m['medication_id'] ?>] = <?= json_encode($m['name']) ?>;
                <?php endwhile; } ?>

                const grid = [];

                $('#addToGrid').click(function() {
                    const medId = $('#medication_id').val();
                    const note = $('#medication_note').val().trim();

                    if (!medId) {
                        alert('Please select a medication');
                        return;
                    }

                    grid.push({
                        medication_id: medId,
                        text: note
                    });
                    updateTable();
                    $('#medication_id').val('').change();
                    $('#medication_note').val('');
                });

                function updateTable() {
                    const tbody = $('#prescriptionGrid tbody');
                    tbody.empty();

                    grid.forEach((item, index) => {
                        tbody.append(`
                            <tr>
                                <td>${medicationMap[item.medication_id]}</td>
                                <td>${item.text}</td>
                                <td><button type="button" class="btn btn-danger btn-sm" onclick="removeFromGrid(${index})">Remove</button></td>
                            </tr>
                        `);
                    });

                    $('#grid_data').val(JSON.stringify(grid));
                }

                window.removeFromGrid = function(index) {
                    grid.splice(index, 1);
                    updateTable();
                };
            });
            </script>
        </main>
    </div>
</div>