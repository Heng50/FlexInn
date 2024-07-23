<?php
header('Content-Type: application/json');
require_once 'config.php';
include_once 'db_conn.php';

// Include paypal API library
require_once 'paypal_checkout.class.php';
$paypal = new PaypalCheckout();

$response = ['status' => 'error', 'message' => 'Unknown error occured'];


if($_SERVER['REQUEST_METHOD'] == 'POST'){
    // Get the data
    $data = file_get_contents('php://input');
    $paymentDetails = json_decode($data, true);

    // Validate JSON input
    if (json_last_error() !== JSON_ERROR_NONE) {
        $response['message'] = 'Invalid JSON input';
        echo json_encode($response);
        exit();
    }


    // validate payment details
    if(isset($paymentDetails['order_id'])){
        try{
            $order_id = $paymentDetails['order_id'];
            // validate order with paypal
            $order_data = $paypal->validate($order_id);


            if($order_data){
                $user_id = $paymentDetails['user_id'];
                $booking_id = $paymentDetails['booking_id'];
                $transaction_id = $paymentDetails['transaction_id'];
                $order_id = $paymentDetails['order_id'];
                $payment_method = $paymentDetails['payment_method'];
                $amount = $paymentDetails['amount'];
                $currency = $paymentDetails['currency'];
                $status = $paymentDetails['status'];
                $payer_email = $paymentDetails['payer_email'];
                $payer_id = $paymentDetails['payer_id'];
                $merchant_id = $paymentDetails['merchant_id'];
                $merchant_email = $paymentDetails['merchant_email'];
                $created_at = $paymentDetails['created_at'];
                $updated_at = $paymentDetails['updated_at'];

                
                $stmt = $conn->prepare("INSERT INTO payments (user_id,booking_id, transaction_id,order_id, payment_method,amount, currency, status, payer_email, payer_id, merchant_id, merchant_email, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
                
                $stmt->bind_param("iisssdssssssss",
                    $user_id,
                    $booking_id,
                    $transaction_id,
                    $order_id,
                    $payment_method,
                    $amount,
                    $currency,
                    $status,
                    $payer_email,
                    $payer_id,
                    $merchant_id,
                    $merchant_email,
                    $created_at,
                    $updated_at
                );

                if($stmt->execute()){

                    // update booking status to completed
                    $update_query = $conn->prepare("UPDATE bookings SET booking_status = 'completed' WHERE booking_id = ?");
                    $update_query->bind_param("i", $booking_id);
                    
                    if($update_query->execute()){
                        $response = ['status' => 'success'];

                        $update_query->close();
                    }else{
                        $response['message'] = 'Failed to update booking status.';
                    }
                    $conn->close();

                }else{
                    $response['message'] = 'Failed to save payment details.';
                }
            }else{
                $response['message'] = 'Failed to validate order with PayPal.';
            }
        }catch(Exception $e){
            $response['message'] = $e->getMessage();
        }
    }else{
        $response['message'] = 'Order ID is missing.';
    }
}else {
    $response['message'] = 'Invalid request method.';
}

echo json_encode($response);
exit();
?>