<?php
session_start();
include('../includes/db.php');

// Initialize variables
$username = $password = "";
$login_err = "";

// Handle POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if (!empty($username) && !empty($password)) {
        $stmt = $conn->prepare("SELECT staff_id, username, password, role_id, first_name FROM Staff WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // NOTE: Replace this with password_verify() if using hashed passwords
            if ($password === $user['password']) {
                $_SESSION["staff_id"] = $user["staff_id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["role_id"] = $user["role_id"];
                $_SESSION["first_name"] = $user["first_name"];

                // Redirect all staff roles to dashboard (sidebar/menu access will differ by role)
                // header("Location: /hmss/pages/dashboard.php");
                // exit;
                // Role-based redirection
switch ($user["role_id"]) {
    case 1: // Admin
        header("Location: /hmss/pages/dashboard.php");
        break;
    case 2: // Doctor
        header("Location: /hmss/pages/doctor_dashboard.php");
        break;
    case 3: // Lab Technician (optional example)
        header("Location: /hmss/pages/lab_dashboard.php");
        break;
    default:
        // Fallback for unknown role
        header("Location: /hmss/pages/dashboard.php");
        break;
}
exit;

            } else {
                $login_err = "Invalid username or password.";
            }
        } else {
            $login_err = "Invalid username or password.";
        }

        $stmt->close();
    } else {
        $login_err = "Please fill in both fields.";
    }

    $conn->close();
}
?>

<!-- HTML + CSS SECTION -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login | CMH Hospital System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    body {
        margin: 0;
        padding: 0;
        background-image: url('../assets/doctor-bg.jpg');
        /* replace with correct path if needed */
        background-size: cover;
        background-position: center;
    }

    .login-panel {
        width: 300px;
        background-color: #ADD8E6;
        padding: 30px;
        height: 100vh;
    }
    </style>
</head>

<body>

    <div class="d-flex">
        <div class="login-panel">
            <h2 class="text-center mb-4">Login</h2>

            <?php if (!empty($login_err)): ?>
            <div class="alert alert-danger"><?php echo $login_err; ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>

    <?php include('../includes/footer.php'); ?>
</body>

</html>