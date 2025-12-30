<?php
ob_start(); // Start output buffering
error_reporting(0); // Suppress warnings/notices that might break JSON
header('Content-Type: application/json');
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $service = $_POST['service'] ?? '';
    // Convert local datetime (T) to MySQL format (space)
    $date = str_replace('T', ' ', $_POST['date'] ?? '');
    
    $transaction_id = $_POST['transaction_id'] ?? '';
    $payment_status = $_POST['payment_status'] ?? 'Pending';
    $amount = $_POST['amount'] ?? 0;

    // Basic Validation
    if (empty($name) || empty($email) || empty($phone) || empty($service) || empty($date)) {
        echo json_encode(["status" => "error", "message" => "All fields are required."]);
        exit;
    }

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO appointments (name, email, phone, service, appointment_date, transaction_id, payment_status, amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssi", $name, $email, $phone, $service, $date, $transaction_id, $payment_status, $amount);

    if ($stmt->execute()) {
        // Send Email Notification
        $to = $email;
        $subject = "Appointment Confirmation - Gloose Beauty Salon";
        $message = "Dear $name,\n\nThank you, your appointment is done!\n\nService: $service\nDate: $date\n\nWe look forward to seeing you!\n\nRegards,\nGloose Team";
        $headers = "From: no-reply@gloose.com" . "\r\n" .
                   "Reply-To: contact@gloose.com" . "\r\n" .
                   "X-Mailer: PHP/" . phpversion();

        // Simulating Email Sending (Write to file for Localhost testing)
        $log_entry = "--- Email Log [" . date('Y-m-d H:i:s') . "] ---\n" .
                     "To: $to\n" .
                     "Subject: $subject\n" .
                     "Message:\n$message\n" .
                     "-----------------------------------------\n\n";
        
        // Write to emails.log in the same directory
        file_put_contents('emails.log', $log_entry, FILE_APPEND);

        ob_clean(); // Clear buffer before sending JSON
        echo json_encode(["status" => "success", "message" => "Thank you, your appointment is done!"]);
    } else {
        ob_clean(); // Clear buffer before sending JSON
        echo json_encode(["status" => "error", "message" => "Error: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    ob_clean(); // Clear buffer before sending JSON
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>
