<?php
session_start();

// Check if user is logged in and has admin role
if (!isset($_SESSION["staff_id"]) || $_SESSION["role_id"] != 1) {
    header("Location: ../login.php");
    exit;
}

include('../includes/db.php');

// Error handling for DB connection
if (!$conn) {
    die("Database connection failed.");
}

// Get the staff_id from the query parameter
if (isset($_GET['staff_id'])) {
    $staff_id = $_GET['staff_id'];

    // Fetch the user details from the database
    $query = "SELECT * FROM Staff WHERE staff_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $staff_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
    } else {
        echo "<script>alert('User not found.'); window.location.href = 'manage_users.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('No staff ID provided.'); window.location.href = 'manage_users.php';</script>";
    exit;
}

// Handle form submission for editing the user
// Handle form submission for editing the user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_staff'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $role_id = $_POST['role_id'];
    $contact_info = $_POST['contact_info'];
    $salary = $_POST['salary'];

    // Update the user in the database
    $query = "UPDATE Staff SET first_name = ?, last_name = ?, role_id = ?, contact_info = ?, salary = ? WHERE staff_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssisis", $first_name, $last_name, $role_id, $contact_info, $salary, $staff_id);

    if ($stmt->execute()) {
        echo "<script>alert('Staff updated successfully'); window.location.href = 'manage_users.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error updating staff');</script>";
    }
}


include('../includes/header.php');
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar is already included in header.php -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h2>Edit User</h2>

            <!-- Edit User Form -->
            <form method="POST">
                <div class="mb-3">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name"
                        value="<?= htmlspecialchars($user['first_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name"
                        value="<?= htmlspecialchars($user['last_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="role_id" class="form-label">Role</label>
                    <select class="form-select" id="role_id" name="role_id" required>
                        <?php
                        // Fetch all roles from the Roles table
                        $role_query = "SELECT * FROM Roles";
                        $role_result = $conn->query($role_query);
                        while ($role = $role_result->fetch_assoc()):
                        ?>
                        <option value="<?= $role['role_id'] ?>"
                            <?= ($role['role_id'] == $user['role_id']) ? 'selected' : '' ?>>
                            <?= $role['role_name'] ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="contact_info" class="form-label">Contact Info</label>
                    <input type="text" class="form-control" id="contact_info" name="contact_info"
                        value="<?= htmlspecialchars($user['contact_info']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="salary" class="form-label">Salary</label>
                    <input type="number" step="0.01" class="form-control" id="salary" name="salary"
                        value="<?= htmlspecialchars($user['salary']) ?>" required>
                </div>
                <button type="submit" name="edit_staff" class="btn btn-primary">Update User</button>
                <a href="manage_users.php" class="btn btn-secondary">Cancel</a>
            </form>
        </main>
    </div>
</div>

<?php include('../includes/footer.php'); ?>