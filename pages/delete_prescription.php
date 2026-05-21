<?php
// delete_prescription.php

require 'db_connection.php'; // include your DB connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['log_id'])) {
    $log_id = intval($_POST['log_id']);

    $stmt = $conn->prepare("DELETE FROM MedicationLog WHERE log_id = ?");
    $stmt->bind_param("i", $log_id);

    if ($stmt->execute()) {
        echo 'success';
    } else {
        http_response_code(500);
        echo 'Error deleting record.';
    }

    $stmt->close();
    $conn->close();
} else {
    http_response_code(400);
    echo 'Invalid request';
}
?>