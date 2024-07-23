<?php
    require 'db_conn.php';
    session_start();
    if($_SERVER['REQUEST_METHOD']=='POST'){
        if(!empty($_SESSION['check_in_date']) && !empty($_SESSION['check_out_date']) && !empty($_SESSION['categories']) && !empty($_SESSION['room_id'])){

            function validate($data){
                $data=trim($data);  //ignore the space between front and end
                $data=stripslashes($data); // ignore '/'
                $data=htmlspecialchars($data);  //
                return $data;
            }

            $check_in_date = validate($_SESSION['check_in_date']);
            $check_out_date = validate($_SESSION['check_out_date']);
            $categories = validate($_SESSION['categories']);
            $room_id = validate($_SESSION['room_id']);
            $user_id = validate($_SESSION['user_id']);
            $booking_status = 'Cancelled';
            
            $price_query = "SELECT price_per_night FROM rooms WHERE room_id=?";
            $price_stmt = $conn->prepare($price_query);
            if($price_stmt === false){
                die('Prepare failed: ' . htmlspecialchars($conn->error));
            }
            $price_stmt->bind_param('i', $room_id);
            $price_stmt->execute();
            $price_result = $price_stmt->get_result();

            if($price_result->num_rows > 0){
                $price_row = $price_result->fetch_assoc();
                $price = $price_row['price_per_night'];

                $check_in = new DateTime($check_in_date);
                $check_out = new DateTime($check_out_date);
                $interval = $check_in->diff($check_out);
                $days = $interval->days;

                $extra_bed_price = 60;
                $extra_bed = 0;
                $amount_paid = ($price * $days) + ($extra_bed_price * $extra_bed);

                $current_date_time = date('Y-m-d H:i:s');

                $query = "INSERT INTO bookings (user_id,room_id,extra_bed,check_in_date,check_out_date,booking_status,amount_paid,payment_date_time) VALUES (?,?,?,?,?,?,?,?)";
                $stmt = $conn->prepare($query);
                if($stmt === false){
                    die('Prepare failed: ' . htmlspecialchars($conn->error));
                }
                $stmt->bind_param('iiisssis', $user_id, $room_id, $extra_bed, $check_in_date, $check_out_date, $booking_status, $amount_paid, $current_date_time);

                if($stmt->execute()){
                    // Get the last inserted booking ID
                    $booking_id = $stmt->insert_id;

                    $_SESSION['booking_id'] = $booking_id;
                    $_SESSION['amount_paid'] = $amount_paid;

                    unset($_SESSION['check_in_date']);
                    unset($_SESSION['check_out_date']);
                    unset($_SESSION['categories']);
                    unset($_SESSION['room_id']);
                    header('Location: ../frontend/home_page/payment_detail.php');
                    exit();

                }else{
                    echo "Error" . htmlspecialchars($stmt->error);
                    
                }
            }
        }else{
            echo "Please fill All The Fields";
        }
    }
?>