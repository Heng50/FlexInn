<?php
    include('../db_conn.php');

    date_default_timezone_set('Asia/Kuching');

    // get filter value
    $filter = isset($_GET['filter']) ? $_GET['filter'] : "all";

    // switch query statement base on filter
    switch ($filter) {
        case 'day':
            $_check = 'this is day';
            // Query for booking summary
            $query_summary = "SELECT COUNT(*) AS total_bookings, SUM(amount_paid) AS total_revenue, AVG(amount_paid) AS avg_daily_rate
            FROM bookings
            WHERE check_in_date = CURDATE()";

            $query_occupancy = "SELECT COUNT(DISTINCT b.room_id) AS occupied_rooms, COUNT(r.room_id) AS total_rooms
            FROM bookings b
            INNER JOIN rooms r ON b.room_id = r.room_id
            WHERE b.check_in_date = CURDATE()";


            // detail booking information
            $query_booking_data = "SELECT b.booking_id, u.username, r.room_number, r.categories, b.check_in_date, b.check_out_date, b.amount_paid
            FROM bookings b
            INNER JOIN users u ON b.user_id = u.user_id
            INNER JOIN rooms r ON b.room_id = r.room_id
            WHERE b.check_in_date = CURDATE()";

            break;

        case 'month':
            $_check = 'this is month';
            // Query for booking summary
            $query_summary = "SELECT COUNT(*) AS total_bookings, SUM(amount_paid) AS total_revenue, AVG(amount_paid) AS avg_daily_rate
            FROM bookings
            WHERE YEAR(check_in_date) = YEAR(CURDATE()) AND MONTH(check_in_date) = MONTH(CURDATE())";

            $query_occupancy = "SELECT COUNT(DISTINCT b.room_id) AS occupied_rooms, COUNT(r.room_id) AS total_rooms
            FROM bookings b
            INNER JOIN rooms r ON b.room_id = r.room_id
            WHERE YEAR(b.check_in_date) = YEAR(CURDATE()) AND MONTH(b.check_in_date) = MONTH(CURDATE())";


            // detail booking information
            $query_booking_data = "SELECT b.booking_id, u.username, r.room_number, r.categories, b.check_in_date, b.check_out_date, b.amount_paid
            FROM bookings b
            INNER JOIN users u ON b.user_id = u.user_id
            INNER JOIN rooms r ON b.room_id = r.room_id
            WHERE YEAR(b.check_in_date) = YEAR(CURDATE()) AND MONTH(b.check_in_date) = MONTH(CURDATE())";

            break;

        case 'year':
            $_check = 'this is year';
            // Query for booking summary
            $query_summary = "SELECT COUNT(*) AS total_bookings, SUM(amount_paid) AS total_revenue, AVG(amount_paid) AS avg_daily_rate
            FROM bookings
            WHERE YEAR(check_in_date) = YEAR(CURDATE())";

            $query_occupancy = "SELECT COUNT(DISTINCT b.room_id) AS occupied_rooms, COUNT(r.room_id) AS total_rooms
            FROM bookings b
            INNER JOIN rooms r ON b.room_id = r.room_id
            WHERE YEAR(b.check_in_date) = YEAR(CURDATE())";


            // detail booking information
            $query_booking_data = "SELECT b.booking_id, u.username, r.room_number, r.categories, b.check_in_date, b.check_out_date, b.amount_paid
            FROM bookings b
            INNER JOIN users u ON b.user_id = u.user_id
            INNER JOIN rooms r ON b.room_id = r.room_id
            WHERE YEAR(b.check_in_date) = YEAR(CURDATE())";
            break;

        default:
            $_check = 'this is default';
            $query_summary = "SELECT COUNT(*) AS total_bookings, SUM(amount_paid) AS total_revenue, AVG(amount_paid) AS avg_daily_rate
            FROM bookings";

            $query_occupancy = "SELECT COUNT(DISTINCT b.room_id) AS occupied_rooms, COUNT(r.room_id) AS total_rooms
            FROM bookings b
            INNER JOIN rooms r ON b.room_id = r.room_id";

            $query_booking_data = "SELECT b.booking_id, u.username, r.room_number, r.categories, b.check_in_date, b.check_out_date, b.amount_paid
            FROM bookings b
            INNER JOIN users u ON b.user_id = u.user_id
            INNER JOIN rooms r ON b.room_id = r.room_id
            WHERE YEAR(b.check_in_date) = YEAR(CURDATE())";
            break;
    }

    // Execute queries
    $result_summary = $conn->query($query_summary);
    $result_occupancy = $conn->query($query_occupancy);
    $result_booking_data = $conn->query($query_booking_data);

    // Fetch results
    $row_summary = $result_summary->fetch_assoc();
    $row_occupancy = $result_occupancy->fetch_assoc();

    if($row_occupancy['total_rooms'] > 0){
        $occupancy_rate = ($row_occupancy['occupied_rooms'] / $row_occupancy['total_rooms']) * 100;
    }else{
        $occupancy_rate = 0; // Handle division by zero case
    }

    
    echo "<h4>". $_check ."</h4>";
    echo "<h2>Booking Report</h2>";
    echo "<p>Total bookings: " . $row_summary['total_bookings'] . "</p>";
    echo "<p>Total revenue: RM " . number_format($row_summary['total_revenue'], 2) . "</p>";
    echo "<p>Average daily rate: RM " . number_format($row_summary['avg_daily_rate'], 2) . "</p>";
    echo "<p>Occupancy rate: " . number_format($occupancy_rate, 2) . "%</p>";

    if ($result_booking_data->num_rows > 0) {
        echo "<table class='table table-striped'>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Username</th>
                        <th>Room Number</th>
                        <th>Room Type</th>
                        <th>Check In Date</th>
                        <th>Check Out Date</th>
                        <th>Amount Paid</th>
                    </tr>
                </thead>
                <tbody>";

        // output each booking row
        while($row = $result_booking_data->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row["booking_id"] . "</td>
                    <td>" . $row["username"] . "</td>
                    <td>" . $row["room_number"] . "</td>
                    <td>" . $row["categories"] . "</td>
                    <td>" . $row["check_in_date"] . "</td>
                    <td>" . $row["check_out_date"] . "</td>
                    <td>RM " . number_format($row["amount_paid"], 2) . "</td>
                </tr>";
        }
    }else{
        echo "<h4>No bookings</h4>";
    }

    echo "</tbody></table>";
    

    // free results
    mysqli_free_result($result_summary);
    mysqli_free_result($result_occupancy);
    mysqli_free_result($result_booking_data);


    
?>