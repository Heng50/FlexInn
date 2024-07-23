<?php
    include('db_conn.php');

    header('Content-Type: application/json');

    $response = ['success' => false, 'message' => 'Unknown error occured.'];

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        // Get the data from the request body
        $data = file_get_contents('php://input');
        $json_data = json_decode($data, true);

            // Validate the JSON input
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode(['success' => false, 'message' => 'Invalid JSON input']);
            exit();
        }

        if (!isset($json_data['booking_id'], $json_data['extra_bed'], $json_data['room_id'], $json_data['check_in_date'], $json_data['check_out_date'])) {
            echo json_encode(['success' => false, 'message' => 'Missing required fields']);
            exit();
        }

        $bid = $json_data['booking_id'];
        $eb = $json_data['extra_bed'];
        $ri = $json_data['room_id'];
        $cid = $json_data['check_in_date'];
        $cod = $json_data['check_out_date'];

        $extra_bed_price = 60;

        $price_query = "SELECT price_per_night FROM rooms WHERE room_id=?";
        $price_stmt = $conn->prepare($price_query);
        if($price_stmt === false){
            $response['message'] = 'Prepare failed: ' . htmlspecialchars($conn->error);
            echo json_encode($response);
            exit();
        }
        $price_stmt->bind_param('i', $ri);
        $price_stmt->execute();
        $price_result = $price_stmt->get_result();

        if($price_result->num_rows > 0){
            $price_row = $price_result->fetch_assoc();
            $price = $price_row['price_per_night'];

            $check_in = new DateTime($cid);
            $check_out = new DateTime($cod);
            $interval = $check_in->diff($check_out);
            $days = $interval->days;

            $amount_paid = ($price * $days) + ($extra_bed_price * $eb);

            $query = "UPDATE bookings SET extra_bed=?, amount_paid=? WHERE booking_id=?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('iii', $eb, $amount_paid, $bid);

            if($stmt->execute()){
                $response['success'] = true;
                $response['message'] = 'Booking updated successfully';
            }else{
                $response['message'] = 'Failed to update booking';
            }
            $stmt->close();
        }else{
            $response['message'] = 'Room not found';
        }
        $price_stmt->close();
    }else{
        $response['message'] = 'Invalid request method';
    }

    echo json_encode($response);
    $conn->close();
?>