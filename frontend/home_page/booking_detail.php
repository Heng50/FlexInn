<?php 
    require_once 'header.php'; 
    include '../../backend/db_conn.php';
    require_once '../../backend/config.php';

    function validate($data){
        $data=trim($data);  //ignore the space between front and end
        $data=stripslashes($data); // ignore '/'
        $data=htmlspecialchars($data);  //
        return $data;
    }

    $check_in_date = validate($_SESSION['check_in_date']);
    $check_out_date = validate($_SESSION['check_out_date']);

    $sql = "SELECT room_number, price_per_night FROM rooms WHERE room_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $_SESSION['room_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $room = $result->fetch_assoc();

    $check_in = new DateTime($check_in_date);
    $check_out = new DateTime($check_out_date);
    $interval = $check_in->diff($check_out);
    $days = $interval->days;

    $price = $room['price_per_night'];
    $extra_bed_price = 60;
    $extra_bed = 0;
    $amount_paid = ($price * $days) + ($extra_bed_price * $extra_bed);

    $checkInDate = new DateTime($_SESSION['check_in_date']);
    $formattedCheckInDate = $checkInDate->format('d M Y');
    
    $checkOutDate = new DateTime($_SESSION['check_out_date']);
    $formattedCheckOutDate = $checkOutDate->format('d M Y');


?>
<main>
    <div class="container mt-4">
        <div class="card rounded-4 shadow-lg border border-3 border-secondary bg-primary">
            <div class="card-header bg-secondary text-white h6 text-center m-3 rounded-3">
                Booking Confirmation
            </div>                

            <div class="card-body ms-5" style="font-size: 20px">
                <div class="row mb-2">
                    <div class="col-3"><b>Username</b></div>
                    <div class="col-1"><b>:</b></div>
                    <div class="col-8"><?php echo $_SESSION['username']; ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-3"><b>Check-In Date</b></div>
                    <div class="col-1"><b>:</b></div>
                    <div class="col-8"><?php echo $formattedCheckInDate; ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-3"><b>Check-Out Date</b></div>
                    <div class="col-1"><b>:</b></div>
                    <div class="col-8"><?php echo $formattedCheckOutDate; ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-3"><b>Categories</b></div>
                    <div class="col-1"><b>:</b></div>
                    <div class="col-8"><?php echo $_SESSION['categories']; ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-3"><b>Room Number</b></div>
                    <div class="col-1"><b>:</b></div>
                    <div class="col-8"><?php echo $room['room_number']; ?></div>
                </div>

                <div class="row mb-2">
                    <div class="col-3 "><b>Amount Paid</b></div>
                    <div class="col-1">:</div>
                    <div class="col-8"><?php echo "RM " . htmlspecialchars($amount_paid) ?></div>
                </div>
            </div>
        </div>
        <div class="d-grid col-6 mx-auto">
            <form action="../../backend/booking.php" method="post" class="text-center">
                <button type="submit" class="btn btn-accent text-white mt-3 btn-lg h6">Proceed to Payment</button>
            </form>
        </div>

    </div>
</main>
<?php require_once 'footer.php'; ?>