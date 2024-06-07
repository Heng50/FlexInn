<?php
    include('db_conn.php');

    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        function validate($data){
            $data=trim($data);  //ignore the space between front and end
            $data=stripslashes($data); // ignore '/'
            $data=htmlspecialchars($data);  //
            return $data;
        }

        $bid = validate($_POST['booking_id']);
        $eb = validate($_POST['extra_bed']);
        $ri = validate($_POST['room_id']);
        $cid = validate($_POST['check_in_date']);
        $cod = validate($_POST['check_out_date']);

        $extra_bed_price = 60;

        $price_query = "SELECT price_per_night FROM rooms WHERE room_id=?";
        $price_stmt = $conn->prepare($price_query);
        if($price_stmt === false){
            die('Prepare failed: ' . htmlspecialchars($conn->error));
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
                header('Location: ../frontend/home_page/bookings.php?success=Update booking successful');
                exit();
            }else{
                header('Location: ../frontend/home_page/bookings.php?error=Failed to update booking');
                exit();
            }
        }
    }else{
        header('Location: ../frontend/home_page/bookings.php');
        exit();
    }
?>