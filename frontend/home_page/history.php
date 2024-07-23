<?php
    include 'header.php';
    include '../../backend/db_conn.php';
    if(!isset($_SESSION['user_id'])){
        header("location:../index.php");
        exit();
    }
    $id = $_SESSION['user_id'];
    $sql = "SELECT b.booking_id, r.room_number, r.categories, b.check_in_date, b.check_out_date, b.amount_paid, b.booking_status FROM bookings b
    INNER JOIN users u ON b.user_id = u.user_id
    INNER JOIN rooms r ON b.room_id = r.room_id
    WHERE u.user_id = ?
    ORDER BY b.check_in_date DESC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
?>
<main>
    <div class="container">
        <?php
        if($result->num_rows > 0){
        ?>
        <h2 class="text-center">History</h2>
        

        <table class="table table-accent mt-3 shadow">
            <thead class="text-center">
                <tr>
                    <th>Booking ID</th>
                    <th>Room Number</th>
                    <th>Categories</th>
                    <th>Check-In Date</th>
                    <th>Check-Out Date</th>
                    <th>Amount Paid</th>
                    <th>Booking Status</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            while($row = $result->fetch_assoc()){ 
                $booking_id = $row['booking_id'];
                $room_number = $row['room_number'];
                $categories = $row['categories'];
                $check_in_date = $row['check_in_date'];
                $check_out_date = $row['check_out_date'];
                $amount_paid = $row['amount_paid'];
                $booking_status = $row['booking_status'];

                $checkOutDate = new DateTime($check_out_date);
                $formattedCheckOutDate = $checkOutDate->format('d M Y');
        
                $checkInDate = new DateTime($check_in_date);
                $formattedCheckInDate = $checkInDate->format('d M Y');
            ?>
                <tr>
                    <td><?php echo $booking_id; ?></td>
                    <td class="h6"><?php echo $room_number; ?></td>
                    <td><?php echo $categories; ?></td>
                    <td><?php echo $formattedCheckInDate; ?></td>
                    <td><?php echo $formattedCheckOutDate; ?></td>
                    <td>RM <?php echo number_format($amount_paid,2); ?></td>
                    <td><?php echo $booking_status; ?></td>
                </tr>
                <?php
            } ?>
            </tbody>
        </table>
            <?php 
        }else{
            echo "<h4 class='text-center mt-4'>No bookings found.</h4>";
        }
        ?>
    </div>
</main>
<?php include 'footer.php'; ?>
