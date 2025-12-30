<?php
require 'config.php';

$sql = "ALTER TABLE appointments 
        ADD COLUMN IF NOT EXISTS transaction_id VARCHAR(100),
        ADD COLUMN IF NOT EXISTS payment_status VARCHAR(20) DEFAULT 'Pending',
        ADD COLUMN IF NOT EXISTS amount INT";

if ($conn->query($sql) === TRUE) {
    echo "Database updated successfully with payment fields.";
} else {
    echo "Error updating database: " . $conn->error;
}

$conn->close();
?>
