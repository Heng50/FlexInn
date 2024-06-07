<?php 
    require_once('header.php'); 
    include('../../../backend/db_conn.php');

    $query = "SELECT b.booking_id, u.username, r.room_number, b.check_in_date, b.check_out_date, b.amount_paid
    FROM bookings b
    INNER JOIN users u ON b.user_id = u.user_id
    INNER JOIN rooms r ON b.room_id = r.room_id
    ";
    $result = mysqli_query($conn, $query);
?>
    <div class="container mt-4">
        <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link 
            <?php if($current_page =='view_booking.php') echo 'active'?>" 
            href="#" onclick="show_viewing()">View</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="show_management()">Management</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="show_report()">Report</a>
        </li>
        </ul>
        <div class="tab-content mt-3">
            <div id="viewing">
                <div class="container mt-4">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Username</th>
                                <th>Room Number</th>
                                <th>Check In Date</th>
                                <th>Check Out Date</th>
                                <th>Amount Paid</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if(!$result){
                                echo "No result found";
                            }else{
                                while($row = mysqli_fetch_assoc($result)){
                                    echo "<tr>";
                                    echo "<td>".$row['booking_id']."</td>";
                                    echo "<td>".$row['username']."</td>";
                                    echo "<td>".$row['room_number']."</td>";
                                    echo "<td>".$row['check_in_date']."</td>";
                                    echo "<td>".$row['check_out_date']."</td>";
                                    echo "<td>".$row['amount_paid']."</td>";
                                    echo "<tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div id="management" style="display:none;">
                <p>this is management</p>
            </div>

            <div id="report" style="display:none;">
                <p>this is report</p>
            </div>
        </div>
        
    </div>
    

<script>
    
    function show_viewing(){
        document.getElementById("viewing").style.display = "block";
        document.getElementById("management").style.display = "none";
        document.getElementById("report").style.display = "none";
    }

    function show_management(){
        document.getElementById("management").style.display = "block";
        document.getElementById("viewing").style.display = "none";
        document.getElementById("report").style.display = "none";
    }

    function show_report(){
        document.getElementById("management").style.display = "none";
        document.getElementById("viewing").style.display = "none";
        document.getElementById("report").style.display = "block";
    }
</script>
<?php require_once('footer.php'); ?>