<?php 
    require_once('header.php'); 
    include('../../../backend/db_conn.php');

    $query = "SELECT b.booking_id, u.username, r.room_number, b.check_in_date, b.check_out_date, b.amount_paid, b.booking_status, b.check_in_time, b.check_out_time
    FROM bookings b
    INNER JOIN users u ON b.user_id = u.user_id
    INNER JOIN rooms r ON b.room_id = r.room_id
    ORDER BY b.booking_status = 'Cancelled', b.check_in_date DESC";
    $result = mysqli_query($conn, $query);

    // fetch the rows into an array
    $bookings = [];
    if($result){
        while($row = mysqli_fetch_assoc($result)){

            $checkOutDate = new DateTime($row['check_out_date']);
            $formattedCheckOutDate = $checkOutDate->format('d M Y');
        
            $checkInDate = new DateTime($row['check_in_date']);
            $formattedCheckInDate = $checkInDate->format('d M Y');
        
            // Add the formatted dates to the $row array
            $row['check_in_date'] = $formattedCheckInDate;
            $row['check_out_date'] = $formattedCheckOutDate;

            // stor the updated $row in $bookings array
            $bookings[] = $row;
        }
    }
?>
<main>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid bg-secondary rounded-4">
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#sub-nav" aria-controls="sub-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="sub-nav">
                <ul class="navbar-nav ms-auto me-auto">
                    <li class="nav-item me-4 fw-bold">
                        <a class="nav-link 
                        <?php if($current_page =='view_booking.php') echo 'active'?> text-white" 
                        href="#" onclick="show_viewing()">View</a>
                    </li>
                    <li class="nav-item me-4 fw-bold">
                        <a class="nav-link text-white" href="#" onclick="show_management()">Management</a>
                    </li>
                    <li class="nav-item fw-bold">
                        <a class="nav-link text-white" href="#" onclick="show_report()">Report</a>
                    </li>
                </ul>                    
            </div>
        </div>
    </nav>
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
            <div class="container mt-2">
                <table class="table shadow">
                    <thead>
                        <tr class="bg-secondary text-white">
                            <th>Booking ID</th>
                            <th>Username</th>
                            <th>Room Number</th>
                            <th>Check In Date</th>
                            <th>Check Out Date</th>
                            <th>Amount Paid</th>
                            <th>Booking Status</th>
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
                                echo "<th>".$row['username']."</th>";
                                echo "<td>".$row['room_number']."</td>";
                                echo "<td>".$row['check_in_date']."</td>";
                                echo "<td>".$row['check_out_date']."</td>";
                                echo "<td>RM " . number_format($row["amount_paid"], 2) . "</td>";
                                echo "<td>".$row['booking_status']."</td>";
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
            <table class="table shadow">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Username</th>
                        <th>Room Number</th>
                        <th>Check In Date</th>
                        <th>Check Out Date</th>
                        <th>Check In Time</th>
                        <th>Check Out Time</th>
                        <th>Amount Paid</th>
                        <th>Action</th>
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
                            echo "<th>".$row['username']."</th>";
                            echo "<td>".$row['room_number']."</td>";
                            echo "<td>".$row['check_in_date']."</td>";
                            echo "<td>".$row['check_out_date']."</td>";
                            echo "<td>".$row['check_in_time']."</td>";
                            echo "<td>".$row['check_out_time']."</td>";
                            echo "<td class='text-center'>RM " . number_format($row["amount_paid"], 2) . "</td>";
                            echo "<td>
                                <a href='../../../backend/admin/manage_booking.php?booking_id={$row['booking_id']} & section=check_in_time' class='btn btn-accent text-white' role='button' aria-pressed='true'> <i class='bi bi-calendar-check'></i> Check-In </a>

                                <a href='../../../backend/admin/manage_booking.php?booking_id={$row['booking_id']} & section=check_out_time' class='btn btn-accent text-white' role='button' aria-pressed='true'> <i class='bi bi-calendar-x'></i> Check-Out </a>
                            </td>";
                            echo "<tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <!-- Report page -->
        <div id="report" class="container-lg" style="display:none;">
            <div class="row align-items-center">
                <div class="col-md-3 d-flex align-items-center">
                    <label for="start_date" class="fw-bold me-2">Start date:</label>
                    <input type="date" id="start_date" name="start_date" class="p-2 rounded-4 fw-bold me-3">
                </div>
                <div class="col-md-3 d-flex align-items-center">
                    <label for="end_date" class="fw-bold me-2">End date:</label>
                    <input type="date" id="end_date" name="end_date" class="p-2 rounded-4 fw-bold">
                </div>
                <div class="col-md-3 d-flex align-items-center">
                    <button class="btn btn-accent text-white fw-bold" onclick="filterByDateRange()"><i class="bi bi-filter"></i> Filter</button>
                </div>
                <div class="col-md-3">
                    <select class="form-select fw-bold text-center" style="width:100%;" onchange="filterByPresetDate(this.value)">
                        <option value="" class="fw-bold" default>Select the date</option>
                        <option value="day" class="fw-bold">Today</option>
                        <option value="month" class="fw-bold">Month</option>
                        <option value="year" class="fw-bold">Year</option>
                    </select>
                </div>
            </div>
            <div id="report_show" class="mt-4">
                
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

    // function show_report_detail(str){
    //     if(str == undefined){
    //         document.getElementById("report_show").innerHTML = "";
    //     }else{
    //         var xmlhttp = new XMLHttpRequest();
    //         xmlhttp.onreadystatechange = function(){
    //             if(this.readyState == 4 && this.status == 200){
    //                 document.getElementById("report_show").innerHTML = this.responseText;
    //             }
    //         };
    //         xmlhttp.open("GET", "../../../backend/admin/booking_report.php?filter="+str, true);
    //         xmlhttp.send();
    //     }
    // }
    function filterByDateRange() {
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;

        if (!startDate || !endDate) {
            showErrorMessage('Please select both start and end dates.');
            return;
        }

        const formData = new FormData();
        formData.append('start_date', startDate);
        formData.append('end_date', endDate);

        fetch('../../../backend/admin/booking_report.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById('report_show').innerHTML = data;
        })
        .catch(error => {
            console.error('Error:', error);
            showErrorMessage('An error occurred while fetching the report.');
        });
    }

    function filterByPresetDate(filter) {
        fetch(`../../../backend/admin/booking_report.php?filter=${filter}`, {
            method: 'GET'
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById('report_show').innerHTML = data;
        })
        .catch(error => {
            console.error('Error:', error);
            showErrorMessage('An error occurred while fetching the report.');
        });
    }

    function showErrorMessage(message) {
        const errorAlert = `<div class="alert alert-danger alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>`;
        document.getElementById('report_show').innerHTML = errorAlert;
    }
</script>
</main>
<?php require_once 'footer.php'; ?>