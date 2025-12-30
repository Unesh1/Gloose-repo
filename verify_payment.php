<?php
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST['token'] ?? '';
    $amount = $_POST['amount'] ?? 0;

    if (empty($token) || empty($amount)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid payment details.']);
        exit;
    }

    $args = http_build_query(array(
        'token' => $token,
        'amount'  => $amount
    ));

    $url = "https://a.khalti.com/api/v2/payment/verify/";

    # Make the call using API.
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS,$args);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    // Use test secret key for sandbox
    $headers = ['Authorization: Key test_secret_key_f59e8b7d18b4499ca40f68195a8a7e9b'];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    // Response
    $response = curl_exec($ch);
    $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $response_data = json_decode($response, true);

    if ($status_code == 200) {
        // Payment verified successfully
        echo json_encode(['status' => 'success', 'data' => $response_data]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Payment verification failed.', 'details' => $response_data]);
    }
}
?>
