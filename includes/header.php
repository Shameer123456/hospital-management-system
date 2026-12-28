<?php
if (session_status() == PHP_SESSION_NONE) session_start();
$currentPage = $currentPage ?? '';
$role_id = $_SESSION['role_id'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    .sidebar {
        height: 100vh;
        position: fixed;
    }

    .sidebar .nav-link.active {
        font-weight: bold;
        background-color: #dee2e6;
    }

    main {
        margin-left: 17%;
        padding: 20px;
    }

    @media (max-width: 768px) {
        main {
            margin-left: 0;
            padding: 15px;
        }
    }
    </style>
</head>

<body>
    <div class="container-fluid px-0">
        <header>
            <nav class="navbar navbar-expand-lg navbar-light bg-light px-4">
                <a class="navbar-brand" href="#">CMH Hospital</a>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <?php if (isset($_SESSION['staff_id'])): ?>
                        <li class="nav-item">
                            <span class="navbar-text">Welcome, <?php echo $_SESSION['username']; ?></span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="/hmss/logout.php">Logout</a>
                        </li>
                        <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="/hmss/pages/login.php">Login</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </nav>
        </header>

        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-none d-md-block bg-light sidebar pt-4">
                <div class="sidebar-sticky">
                    <ul class="nav flex-column">

                       

                        <?php if ($role_id == 1): // Admin ?>
                        <!-- Admin sees everything -->
                          <!-- Everyone sees Dashboard -->
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'dashboard') ? 'active' : '' ?>"
                                href="/hmss/pages/dashboard.php">
                                <i class="bi bi-house-door"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'manage_users') ? 'active' : '' ?>"
                                href="/hmss/pages/manage_users.php">
                                <i class="bi bi-person-badge"></i> Manage Staff
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'view_patients') ? 'active' : '' ?>"
                                href="/hmss/pages/patients.php">
                                <i class="bi bi-person-lines-fill"></i> View Patients
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'appointments') ? 'active' : '' ?>"
                                href="/hmss/pages/appointments.php">
                                <i class="bi bi-calendar-check"></i> Appointments
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'diagnosis') ? 'active' : '' ?>"
                                href="/hmss/pages/diagnosis.php">
                                <i class="bi bi-activity"></i> Diagnosis
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'lab_tests') ? 'active' : '' ?>"
                                href="/hmss/pages/lab-tests.php">
                                <i class="bi bi-archive-fill"></i> Lab Tests
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'start_lab_test') ? 'active' : '' ?>"
                                href="/hmss/pages/start_lab_test.php">
                                <i class="bi bi-archive"></i> Pending Lab Tests
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'medication') ? 'active' : '' ?>"
                                href="/hmss/pages/medication.php">
                                <i class="bi bi-capsule"></i> Medication
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'prescription') ? 'active' : '' ?>"
                                href="/hmss/pages/prescription.php">
                                <i class="bi bi-prescription"></i> Prescriptions
                            </a>
                        </li>

                        <?php elseif ($role_id == 2): // Doctor ?>
                        <!-- Doctor -->
 <!-- Everyone sees Dashboard -->
 <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'dashboard') ? 'active' : '' ?>"
                                href="/hmss/pages/doctor_dashboard.php">
                                <i class="bi bi-house-door"></i> Dashboard
                            </a>
                        </li>


                        <!-- <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'view_patients') ? 'active' : '' ?>"
                                href="/hmss/pages/patients.php">
                                <i class="bi bi-person-lines-fill"></i> View Patients
                            </a>
                        </li> -->
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'appointments') ? 'active' : '' ?>"
                                href="/hmss/pages/appointments.php">
                                <i class="bi bi-calendar-check"></i> Appointments
                            </a>
                        </li>
                       
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'lab_tests') ? 'active' : '' ?>"
                                href="/hmss/pages/lab-tests.php">
                                <i class="bi bi-archive-fill"></i> Lab Tests
                            </a>
                        </li>
                       
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'prescription') ? 'active' : '' ?>"
                                href="/hmss/pages/prescription.php">
                                <i class="bi bi-prescription"></i> Prescriptions
                            </a>
                        </li>

                        <?php elseif ($role_id == 3): // Lab Tech ?>
                        <!-- Lab Technician -->
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'dashboard') ? 'active' : '' ?>"
                                href="/hmss/pages/lab_dashboard.php">
                                <i class="bi bi-house-door"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'lab_tests') ? 'active' : '' ?>"
                                href="/hmss/pages/lab-tests.php">
                                <i class="bi bi-archive-fill"></i> Lab Tests
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($currentPage === 'start_lab_test') ? 'active' : '' ?>"
                                href="/hmss/pages/start_lab_test.php">
                                <i class="bi bi-archive"></i> Pending Lab Tests
                            </a>
                        </li>
                        <?php endif; ?>

                        <!-- Logout for all roles -->
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="/hmss/logout.php">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content container will follow here -->