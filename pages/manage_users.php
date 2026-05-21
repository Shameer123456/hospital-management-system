<?php
session_start();
if (!isset($_SESSION["staff_id"]) || $_SESSION["role_id"] != 1) {
    header("Location: ../login.php");
    exit;
}

include('../includes/db.php');

// Error handling for DB connection
if (!$conn) {
    die("Database connection failed.");
}

// Handle form submission for adding a new user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_staff'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $role_id = $_POST['role_id']; // Role ID
    $contact_info = $_POST['contact_info'];
    $salary = $_POST['salary'];

    // Insert the new staff into the Staff table
    $query = "INSERT INTO Staff (first_name, last_name, role_id, contact_info, salary) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssisd", $first_name, $last_name, $role_id, $contact_info, $salary);

    if ($stmt->execute()) {
        echo "<script>alert('Staff added successfully');</script>";
        header("Location: manage_users.php");  // Redirect to manage users page after successful insertion
        exit;
    } else {
        echo "<script>alert('Error adding staff');</script>";
    }
}

$currentPage = 'manage_users';
include('../includes/header.php');

// Fetch all staff members with their role
$sql = "
    SELECT 
        Staff.staff_id, 
        Staff.first_name, 
        Staff.last_name, 
        Staff.contact_info, 
        Staff.salary, 
        Roles.role_name 
    FROM Staff 
    JOIN Roles ON Staff.role_id = Roles.role_id
";
$result = $conn->query($sql);
?>

<div class="container-fluid">
    <div class="table-responsive">
        <!-- Sidebar is already included in header.php -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h2>Manage Users</h2>

            <!-- Button to open the Add User Modal -->
            <button type="button" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal">
                Add New User
            </button>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Staff No</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Contact Info</th>
                        <th>Salary</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    while ($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
                        <td><?= htmlspecialchars($row['role_name']) ?></td>
                        <td><?= htmlspecialchars($row['contact_info']) ?></td>
                        <td>$<?= number_format($row['salary'], 2) ?></td>
                        <td>
                            <a href="edit_user.php?staff_id=<?= $row['staff_id'] ?>" class="btn btn-sm btn-warning">
                                Edit
                            </a>
                            <a href="delete_user.php?id=<?= $row['staff_id'] ?>" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>

                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </main>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" required>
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
                            <option value="<?= $role['role_id'] ?>"><?= $role['role_name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="contact_info" class="form-label">Contact Info</label>
                        <input type="text" class="form-control" id="contact_info" name="contact_info" required>
                    </div>
                    <div class="mb-3">
                        <label for="salary" class="form-label">Salary</label>
                        <input type="number" step="0.01" class="form-control" id="salary" name="salary" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_staff" class="btn btn-primary">Save User</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include('../includes/footer.php'); ?>