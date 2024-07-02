<?php 
    require_once('header.php'); 
    include('../../../backend/db_conn.php');

    $query = "SELECT b.booking_id, u.username, r.room_number, b.check_in_date, b.check_out_date, b.amount_paid
    FROM bookings b
    INNER JOIN users u ON b.user_id = u.user_id
    INNER JOIN rooms r ON b.room_id = r.room_id
    ";
    $result = mysqli_query($conn, $query);

    // fetch the rows into an array
    $bookings = [];
    if($result){
        while($row = mysqli_fetch_assoc($result)){
            $bookings[] = $row;
        }
    }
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
        <?php 
            if(isset($_GET['error'])){
                echo '<div class="alert alert-danger">'.$_GET['error'].'</div>';
            }elseif(isset($_GET['success'])){
                echo '<div class="alert alert-success">'.$_GET['success'].'</div>';
            } 
        ?>

        <div class="tab-content mt-3">
            <!-- Viewing Bookings -->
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
                                foreach($bookings as $row){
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

            <!-- Manage Bookings -->
            <div id="management" style="display:none;">
                <p>this is booking management</p>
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
                            foreach($bookings as $row){
                                echo "<tr>";
                                echo "<td>".$row['booking_id']."</td>";
                                echo "<td>".$row['username']."</td>";
                                echo "<td>".$row['room_number']."</td>";
                                echo "<td>".$row['check_in_date']."</td>";
                                echo "<td>".$row['check_out_date']."</td>";
                                echo "<td>".$row['amount_paid']."</td>";
                                echo "<td>
                                    <a href='../../../backend/admin/manage_booking.php?booking_id={$row['booking_id']} & section=check_in_time' class='btn btn-accent text-white' role='button' aria-pressed='true'> Check-In </a>

                                    <a href='../../../backend/admin/manage_booking.php?booking_id={$row['booking_id']} & section =check_out_time' class='btn btn-accent text-white' role='button' aria-pressed='true'> Check-Out </a>
                                </td>";
                                echo "<tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Report page -->
            <div id="report" style="display:none;">
                <div>
                    <form action="">
                        <select class="form-select" onchange="show_report_detail(this.value)">
                            <option value="" default>Select the date</option>
                            <option value="day">Today</option>
                            <option value="month">Month</option>
                            <option value="year">Year</option>
                        </select>
                    </form>
                </div>
                <div id="report_show">
                    
                </div>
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

    function show_report_detail(str){
        if(str == undefined){
            document.getElementById("report_show").innerHTML = "";
        }else{
            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function(){
                if(this.readyState == 4 && this.status == 200){
                    document.getElementById("report_show").innerHTML = this.responseText;
                }
            };
            xmlhttp.open("GET", "../../../backend/admin/booking_report.php?filter="+str, true);
            xmlhttp.send();
        }
    }
</script>
<?php require_once('footer.php'); ?>