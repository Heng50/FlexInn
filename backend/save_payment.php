<?php 
    header('Content-Type: application/json');
    require_once 'config.php';
    include_once 'db_conn.php';

    // Include paypal API library
    require_once 'paypal_checkout.class.php';

    $paypal = new PaypalCheckout();
    $response = ['status' => 'error', 'message' => 'Unknown error occurred'];

    
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $data = json_decode(file_get_contents('php://input'), true);

        if(json_last_error() !== JSON_ERROR_NONE){
            $response = ['status' => 'error', 'message' => 'Invalid request payload'];
            echo json_encode($response);
            exit();
        }

        if(isset($data['order_id'])){
            try{
                $order_data = $paypal->validate($data['order_id']);

                if($order_data){

                    $user_id = $data['user_id'];
                    $booking_id = $data['booking_id'];
                    $transaction_id = $data['transaction_id'];
                    $order_id = $data['order_id'];
                    $payment_method = $data['payment_method'];
                    $amount = $data['amount'];
                    $currency = $data['currency'];
                    $status = $data['status'];
                    $payer_email = $data['payer_email'];
                    $payer_id = $data['payer_id'];
                    $merchant_id = $data['merchant_id'];
                    $merchant_email = $data['merchant_email'];
                    $created_at = $data['created_at'];
                    $updated_at = $data['updated_at'];
            
                    $query = "INSERT INTO payments (user_id, booking_id, transaction_id, order_id, payment_method, amount, currency, status, payer_email, payer_id, merchant_id, merchant_email, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param('iissssssssssss', $user_id, $booking_id, $transaction_id, $order_id, $payment_method, $amount, $currency, $status, $payer_email, $payer_id, $merchant_id, $merchant_email, $created_at, $updated_at);
                    
                    if($stmt->execute()){
                        $stmt->close();
                        $response = ['status' => 'success', 'message' => 'Payment saved successfully'];
                    }else{
                        $response = ['status' => 'error', 'message' => 'Failed to save payment: ' . $stmt->error];
                    }
                }else{
                    $response = ['status' => 'error', 'message' => 'Failed to validate order with PayPal.'];
                }
            }catch(Exception $e){
                $response = ['status' => 'error', 'message' => $e->getMessage()];
            }
        }else{
            $response = ['status' => 'error', 'message' => 'Order ID missing'];
        }
    }else{
        $response = ['status' => 'error', 'message' => 'Invalid request method'];
    }

echo json_encode($response);
exit();

?>