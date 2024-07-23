<?php
    include('../db_conn.php');

    date_default_timezone_set('Asia/Kuching');

    if (isset($_POST['start_date']) && isset($_POST['end_date'])) {
        $startDate = $_POST['start_date'];
        $endDate = $_POST['end_date'];
    
        // Query for booking summary within date range
        $query_summary = "SELECT COUNT(*) AS total_bookings, SUM(amount_paid) AS total_revenue, AVG(amount_paid) AS avg_daily_rate
                          FROM bookings
                          WHERE check_in_date BETWEEN ? AND ? AND booking_status != 'Cancelled'";
        
        $query_occupancy = "SELECT COUNT(DISTINCT b.room_id) AS occupied_rooms, COUNT(r.room_id) AS total_rooms
                            FROM bookings b
                            INNER JOIN rooms r ON b.room_id = r.room_id
                            WHERE b.check_in_date BETWEEN ? AND ? AND booking_status != 'Cancelled'";
    
        // Detailed booking information within date range
        $query_booking_data = "SELECT b.booking_id, u.username, r.room_number, r.categories, b.check_in_date, b.check_out_date, b.amount_paid
                               FROM bookings b
                               INNER JOIN users u ON b.user_id = u.user_id
                               INNER JOIN rooms r ON b.room_id = r.room_id
                               WHERE b.check_in_date BETWEEN ? AND ? AND booking_status != 'Cancelled'";
    
        // Prepare and execute queries
        $stmt_summary = $conn->prepare($query_summary);
        $stmt_summary->bind_param("ss", $startDate, $endDate);
        $stmt_summary->execute();
        $result_summary = $stmt_summary->get_result();
    
        $stmt_occupancy = $conn->prepare($query_occupancy);
        $stmt_occupancy->bind_param("ss", $startDate, $endDate);
        $stmt_occupancy->execute();
        $result_occupancy = $stmt_occupancy->get_result();
    
        $stmt_booking_data = $conn->prepare($query_booking_data);
        $stmt_booking_data->bind_param("ss", $startDate, $endDate);
        $stmt_booking_data->execute();
        $result_booking_data = $stmt_booking_data->get_result();
    }else{

        // get filter value
        $filter = isset($_GET['filter']) ? $_GET['filter'] : "all";

        // switch query statement base on filter
        switch ($filter) {
            case 'day':
                // Query for booking summary
                $query_summary = "SELECT COUNT(*) AS total_bookings, SUM(amount_paid) AS total_revenue, AVG(amount_paid) AS avg_daily_rate
                FROM bookings
                WHERE check_in_date = CURDATE() AND booking_status != 'Cancelled'";

                $query_occupancy = "SELECT COUNT(DISTINCT b.room_id) AS occupied_rooms, COUNT(r.room_id) AS total_rooms
                FROM bookings b
                INNER JOIN rooms r ON b.room_id = r.room_id
                WHERE b.check_in_date = CURDATE()  AND booking_status != 'Cancelled'";


                // detail booking information
                $query_booking_data = "SELECT b.booking_id, u.username, r.room_number, r.categories, b.check_in_date, b.check_out_date, b.amount_paid
                FROM bookings b
                INNER JOIN users u ON b.user_id = u.user_id
                INNER JOIN rooms r ON b.room_id = r.room_id
                WHERE b.check_in_date = CURDATE()  AND booking_status != 'Cancelled'";

                break;

            case 'month':
                // Query for booking summary
                $query_summary = "SELECT COUNT(*) AS total_bookings, SUM(amount_paid) AS total_revenue, AVG(amount_paid) AS avg_daily_rate
                FROM bookings
                WHERE YEAR(check_in_date) = YEAR(CURDATE()) AND MONTH(check_in_date) = MONTH(CURDATE()) AND booking_status != 'Cancelled'";

                $query_occupancy = "SELECT COUNT(DISTINCT b.room_id) AS occupied_rooms, COUNT(r.room_id) AS total_rooms
                FROM bookings b
                INNER JOIN rooms r ON b.room_id = r.room_id
                WHERE YEAR(b.check_in_date) = YEAR(CURDATE()) AND MONTH(b.check_in_date) = MONTH(CURDATE()) AND b.booking_status != 'Cancelled'";


                // detail booking information
                $query_booking_data = "SELECT b.booking_id, u.username, r.room_number, r.categories, b.check_in_date, b.check_out_date, b.amount_paid
                FROM bookings b
                INNER JOIN users u ON b.user_id = u.user_id
                INNER JOIN rooms r ON b.room_id = r.room_id
                WHERE YEAR(b.check_in_date) = YEAR(CURDATE()) AND MONTH(b.check_in_date) = MONTH(CURDATE()) AND booking_status != 'Cancelled'";

                break;

            case 'year':
                // Query for booking summary
                $query_summary = "SELECT COUNT(*) AS total_bookings, SUM(amount_paid) AS total_revenue, AVG(amount_paid) AS avg_daily_rate
                FROM bookings
                WHERE YEAR(check_in_date) = YEAR(CURDATE()) AND booking_status != 'Cancelled'";

                $query_occupancy = "SELECT COUNT(DISTINCT b.room_id) AS occupied_rooms, COUNT(r.room_id) AS total_rooms
                FROM bookings b
                INNER JOIN rooms r ON b.room_id = r.room_id
                WHERE YEAR(b.check_in_date) = YEAR(CURDATE()) AND b.booking_status != 'Cancelled'";


                // detail booking information
                $query_booking_data = "SELECT b.booking_id, u.username, r.room_number, r.categories, b.check_in_date, b.check_out_date, b.amount_paid
                FROM bookings b
                INNER JOIN users u ON b.user_id = u.user_id
                INNER JOIN rooms r ON b.room_id = r.room_id
                WHERE YEAR(b.check_in_date) = YEAR(CURDATE()) AND b.booking_status != 'Cancelled'";
                break;

            default:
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
    }

    // Fetch results
    $row_summary = $result_summary->fetch_assoc();
    $row_occupancy = $result_occupancy->fetch_assoc();

    if($row_occupancy['total_rooms'] > 0){
        $occupancy_rate = ($row_occupancy['occupied_rooms'] / $row_occupancy['total_rooms']) * 100;
    }else{
        $occupancy_rate = 0; // Handle division by zero case
    }

    echo "<h2 class='text-center'>Booking Report</h2>";
    echo "<div class='container-lg' style='font-size:20px'>";
    echo "<p><b>Total bookings: </b> " . $row_summary['total_bookings'] . "</p>";
    echo "<p><b>Total revenue: </b>RM " . number_format($row_summary['total_revenue'], 2) . "</p>";
    echo "<p><b>Average daily rate: </b>RM " . number_format($row_summary['avg_daily_rate'], 2) . "</p>";
    echo "<p><b>Occupancy rate: </b> " . number_format($occupancy_rate, 2) . "%</p>";
    echo "</div>";

    if ($result_booking_data->num_rows > 0) {
        echo "<table class='table shadow'>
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
            $checkOutDate = new DateTime($row['check_out_date']);
            $formattedCheckOutDate = $checkOutDate->format('d M Y');
        
            $checkInDate = new DateTime($row['check_in_date']);
            $formattedCheckInDate = $checkInDate->format('d M Y');

            echo "<tr>
                    <td>" . $row["booking_id"] . "</td>
                    <th>" . $row["username"] . "</th>
                    <td>" . $row["room_number"] . "</td>
                    <td>" . $row["categories"] . "</td>
                    <td>" . $formattedCheckInDate . "</td>
                    <td>" . $formattedCheckOutDate . "</td>
                    <td>RM " . number_format($row["amount_paid"], 2) . "</td>
                </tr>";
        }
    }else{
        echo "<div class='h5 mt-2 text-center'>No bookings available.</div>";
    }

    echo "</tbody></table>";
    

    // free results
    mysqli_free_result($result_summary);
    mysqli_free_result($result_occupancy);
    mysqli_free_result($result_booking_data);
    
?>