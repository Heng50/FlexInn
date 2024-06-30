<?php

include('../db_conn.php');

if (isset($_GET['section']) && isset($_GET['booking_id'])) {
    $section = $_GET['section'];
    $booking_id = $_GET['booking_id'];

    // set default time zone to Kuching
    date_default_timezone_set('Asia/Kuching');

    // get the Kuching date and time
    $datetime = date("Y-m-d H:i:s");

    if ($section !== 'check_in_time' && $section !== 'check_out_time') {
        die('Invalid section');
    }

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