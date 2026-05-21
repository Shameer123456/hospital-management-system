<?php
session_start();
include('../includes/db.php');

if (!isset($_SESSION["staff_id"])) {
    header("Location: ../login.php");
    exit;
}

$currentPage = 'prescription';
$staff_id = $_SESSION["staff_id"];

if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
    $term = $_GET['term'] ?? '';
    $patients = [];

    $stmt = $conn->prepare("
        SELECT patient_id, first_name, last_name, contact_info, dob
        FROM Patients
        WHERE CONCAT(first_name, ' ', last_name) LIKE ? 
           OR contact_info LIKE ? 
           OR dob LIKE ?
        ORDER BY first_name ASC
        LIMIT 20
    ");
    $searchTerm = "%$term%";
    $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $patients[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($patients);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_all'])) {
    $patient_id = $_POST['patient_id'];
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
        header("Location: prescription.php?success=1");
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
                window.location.href = 'prescription.php';
            }, 2000);
            </script>
            <?php endif; ?>

            <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" id="gridForm">
                <div class="mb-3">
                    <label for="patient_id" class="form-label">Select Patient</label>
                    <select name="patient_id" id="patient_id" class="form-select" required></select>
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

            <h4>Recent Prescriptions</h4>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Patient</th>
                        <th>History</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "
                        SELECT p.patient_id, p.first_name, p.last_name,p.medical_history
                        FROM MedicationLog ml
                        JOIN Patients p ON ml.patient_id = p.patient_id
                        GROUP BY p.patient_id
                        ORDER BY MAX(ml.prescription_date) DESC
                        LIMIT 10
                    ";
                    $logs = $conn->query($query);
                    if ($logs && $logs->num_rows > 0):
                        while ($log = $logs->fetch_assoc()):
                    ?>
                    <tr class="pointer view-history" data-patient-id="<?= $log['patient_id'] ?>"
                        style="cursor: pointer;">
                        <td>

                            <?= htmlspecialchars($log['first_name'] . ' ' . $log['last_name']) ?></td>
                        <td>

                            <?= htmlspecialchars($log['medical_history']); ?>
                            <!-- </button> -->
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr>
                        <td colspan="2" class="text-center">No prescriptions found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="modal fade" id="historyModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Prescription History for <span id="patientName"></span></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="updateNotesForm">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Medication</th>
                                            <th>Prescribed By</th>
                                            <th>Notes</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="historyContent"></tbody>
                                </table>
                                <button type="submit" class="btn btn-success">Save Changes</button>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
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

                $('#patient_id').select2({
                    placeholder: 'Search patient by name/contact/DOB',
                    minimumInputLength: 1,
                    ajax: {
                        url: 'prescription.php?ajax=1',
                        dataType: 'json',
                        delay: 250,
                        processResults: function(data) {
                            return {
                                results: data.map(p => ({
                                    id: p.patient_id,
                                    text: `${p.first_name} ${p.last_name} - ${p.contact_info} - ${p.dob}`
                                }))
                            };
                        }
                    }
                });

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
                                <td><a href="#" class="btn btn-danger btn-sm remove-history" data-id="${item.log_id}">Remove</a></td>

                            </tr>
                        `);
                    });

                    $('#grid_data').val(JSON.stringify(grid));
                }

                window.removeFromGrid = function(index) {
                    grid.splice(index, 1);
                    updateTable();
                };

                $(document).on('click', '.view-history', function() {
                    const patientId = $(this).data('patient-id');
                    const patientName = $(this).closest('tr').find('td:first').text();

                    $('#patientName').text(patientName);
                    $('#historyContent').html(
                        '<tr><td colspan="4" class="text-center">Loading...</td></tr>');

                    $.ajax({
                        url: 'get_patient_history.php',
                        method: 'GET',
                        data: {
                            patient_id: patientId
                        },
                        dataType: 'json',
                        success: function(data) {
                            if (data.length > 0) {
                                let html = '';
                                data.forEach(item => {
                                    html += `
                                        <tr data-log-id="${item.log_id}">
                                            <td>${item.prescription_date}</td>
                                            <td>${item.medication_name}</td>
                                            <td>${item.staff_name}</td>
                                            <td><input type="text" class="form-control note-input" value="${item.notes ?? ''}"></td>
                                            <td><a href="#" class="btn btn-danger btn-sm remove-history">Remove</a></td>
                                        </tr>
                                    `;
                                });
                                $('#historyContent').html(html);
                            } else {
                                $('#historyContent').html(
                                    '<tr><td colspan="4" class="text-center">No history found</td></tr>'
                                );
                            }
                            $('#historyModal').modal('show');
                        },
                        error: function() {
                            $('#historyContent').html(
                                '<tr><td colspan="4" class="text-center">Error loading history</td></tr>'
                            );
                            $('#historyModal').modal('show');
                        }
                    });
                });

                $('#updateNotesForm').on('submit', function(e) {
                    e.preventDefault();
                    const updates = [];

                    $('#historyContent tr').each(function() {
                        const logId = $(this).data('log-id');
                        const note = $(this).find('.note-input').val();
                        updates.push({
                            log_id: logId,
                            notes: note
                        });
                    });

                    $.ajax({
                        url: 'update_prescription_note.php',
                        method: 'POST',
                        contentType: 'application/json',
                        data: JSON.stringify({
                            updates
                        }),
                        success: function(res) {
                            alert('Notes updated successfully!');
                            $('#historyModal').modal('hide');
                        },
                        error: function() {
                            alert('Failed to update notes.');
                        }
                    });
                });
            });
            $(document).on('click', '.remove-history', function(e) {
                e.preventDefault();

                if (!confirm('Are you sure you want to delete this entry?')) return;

                const row = $(this).closest('tr');
                const logId = $(this).data('id');

                $.ajax({
                    url: 'delete_prescription.php',
                    method: 'POST',
                    data: {
                        log_id: logId
                    },
                    success: function(response) {
                        // Optionally check response content for success/failure
                        row.remove(); // Remove the row from the table
                    },
                    error: function() {
                        alert('Failed to delete. Try again.');
                    }
                });
            });
            </script>

            <?php include('../includes/footer.php'); ?>