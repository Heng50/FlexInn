<?php 
    include_once 'config.php';
    include_once 'paypal_checkout.class.php';

    $data = json_decode(file_get_contents('php://input'), true);

    $transaction_id = $data['transaction_id'];
    $amount = $data['amount'];

    if (empty($transaction_id) || empty($amount)) {
        echo json_encode(['success' => false, 'error' => 'Transaction ID and amount are required']);
        exit;
    }

    echo json_encode($refund_response);
?>
