<?php
ob_start();
error_reporting(0);
header('Content-Type: application/json');
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'] ?? '';
    $service = $_POST['service'] ?? '';

    if (empty($date)) {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Date required."]);
        exit;
    }

    // Convert to MySQL DATETIME format just in case
    $date = str_replace('T', ' ', $date);

    // Check for any appointment within +/- 1 hour of the requested time
    // This is a simple logic; for a real salon, you'd check service duration
    $stmt = $conn->prepare("SELECT id FROM appointments WHERE appointment_date BETWEEN DATE_SUB(?, INTERVAL 59 MINUTE) AND DATE_ADD(?, INTERVAL 59 MINUTE)");
    $stmt->bind_param("ss", $date, $date);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        ob_clean();
        echo json_encode(["status" => "unavailable", "message" => "This time slot is already booked. Please choose another time."]);
    } else {
        ob_clean();
        echo json_encode(["status" => "available", "message" => "Time slot available."]);
    }

    $stmt->close();
    $conn->close();
}
?>
