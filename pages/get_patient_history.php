<?php
session_start();
include('../includes/db.php');

if (!isset($_SESSION["staff_id"])) {
    header("HTTP/1.1 401 Unauthorized");
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_log_id'])) {
    $log_id = (int)$_POST['delete_log_id'];
    $stmt = $conn->prepare("DELETE FROM MedicationLog WHERE log_id = ?");
    $stmt->bind_param("i", $log_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
    exit;
}

// Handle GET request for history
if (!isset($_GET['patient_id'])) {
    header("HTTP/1.1 400 Bad Request");
    exit;
}

$patient_id = (int)$_GET['patient_id'];

$query = "
    SELECT 
        ml.log_id,
        ml.prescription_date,
        m.name AS medication_name,
        s.first_name,
        s.last_name,
        ml.notes
    FROM MedicationLog ml
    JOIN Medications m ON ml.medication_id = m.medication_id
    JOIN Staff s ON ml.prescribed_by = s.staff_id
    WHERE ml.patient_id = ?
    ORDER BY ml.prescription_date DESC
";

$stmt = $conn->prepare($query);

if ($stmt === false) {
    die('MySQL prepare error: ' . $conn->error);
}

$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();

$history = [];
while ($row = $result->fetch_assoc()) {
    $history[] = [
        'log_id' => $row['log_id'],
        'prescription_date' => $row['prescription_date'],
        'medication_name' => htmlspecialchars($row['medication_name']),
        'staff_name' => htmlspecialchars($row['first_name'] . ' ' . $row['last_name']),
        'notes' => nl2br(htmlspecialchars($row['notes']))
    ];
}

header('Content-Type: application/json');
echo json_encode($history);
?>