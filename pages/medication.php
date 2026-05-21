<?php
session_start();
include('../includes/db.php');

// Optional: Restrict access to certain roles if needed
if (!isset($_SESSION["staff_id"])) {
    header("Location: ../login.php");
    exit;
}

$currentPage = 'medication';

// Handle form submission to add a new medication
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_medication'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if ($name === '') {
        $error = "Medication name is required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO Medications (name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $description);

        if ($stmt->execute()) {
            $success = "Medication added successfully.";
        } else {
            $error = "Error: " . $stmt->error;
        }
    }
}

include('../includes/header.php');
?>

<div class="container-fluid">
    <div class="row">
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h2>Manage Medications</h2>

            <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <!-- Button to show the add medication form -->
            <button type="button" class="btn btn-primary mb-3" id="showAddFormBtn">Add Medication</button>

            <!-- Hidden form section -->
            <form method="POST" action="" id="addMedicationForm" style="display: none;">
                <div class="mb-3">
                    <label for="name" class="form-label">Medication Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description (optional)</label>
                    <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="add_medication" class="btn btn-success">Save</button>
                    <button type="button" class="btn btn-secondary" id="cancelAddFormBtn">Cancel</button>
                </div>
            </form>

            <!-- Table of existing medications -->
            <h4 class="mt-4">Existing Medications</h4>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Medication Name</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM Medications ORDER BY medication_id DESC");
                    if ($result->num_rows > 0):
                        while ($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= $row['medication_id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr>
                        <td colspan="3" class="text-center">No medications found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>
</div>

<!-- JavaScript to toggle form visibility -->
<script>
document.getElementById("showAddFormBtn").addEventListener("click", function() {
    document.getElementById("addMedicationForm").style.display = "block";
    this.style.display = "none";
});

document.getElementById("cancelAddFormBtn").addEventListener("click", function() {
    document.getElementById("addMedicationForm").style.display = "none";
    document.getElementById("showAddFormBtn").style.display = "inline-block";
});
</script>

<?php include('../includes/footer.php'); ?>