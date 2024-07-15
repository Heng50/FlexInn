<?php

include('../db_conn.php');

if (isset($_GET['section']) && isset($_GET['booking_id'])) {
    $section = $_GET['section'];
    $booking_id = $_GET['booking_id'];

    // set default time zone to Kuching
    date_default_timezone_set('Asia/Kuching');

    // get the Kuching date and time
    $datetime = date("Y-m-d H:i:s");
    $date = date("Y-m-d");

    if ($section !== 'check_in_time' && $section !== 'check_out_time') {
        die('Invalid section');
    }

    $fetch_sql = "SELECT check_in_time, check_out_time ,check_in_date, check_out_date FROM bookings WHERE booking_id=?";
    $stmt = $conn->prepare($fetch_sql);
    $stmt->bind_param('i', $booking_id);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($exist_check_in_time, $exist_check_out_time, $exist_check_in_date, $exist_check_out_date);
    $stmt->fetch();

    // Validate the check-in and check-out time with the existing dates
    if ($section === 'check_in_time') {
        if (!empty($exist_check_out_time) && $date > $exist_check_out_date){
            header('location: ../../frontend/admin/admin_page/booking.php?error=Check-in-date cannot be after Check-out-date');
            exit();
        }
    }elseif($section === 'check_out_time'){
        if (empty($exist_check_in_time) || $exist_check_in_time === '0000-00-00 00:00:00') {
            header('location: ../../frontend/admin/admin_page/booking.php?error=Cannot set Check-Out Time without Check-In Time');
            exit();
        }

        if($datetime <= $exist_check_in_time || $date > $exist_check_out_date){
            header('location: ../../frontend/admin/admin_page/booking.php?error=Check-out-date cannot be before Check-in-date or after existing Check-Out date');
            exit();
        }
    }

    $stmt->close();

    $sql = "UPDATE bookings SET $section='$datetime' WHERE booking_id='$booking_id'";

    $result = $conn->query($sql);

    if ($result) {
        header('location: ../../frontend/admin/admin_page/booking.php');
        exit();
    } else {
        header('location: ../../frontend/admin/admin_page/booking.php?error=Check-in-date or Check-out-date update failed');
        exit();
    }
} else{
    header('location: ../../frontend/admin/admin_page/booking.php?error=Invalid request.');
}


?>