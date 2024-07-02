<?php require_once('header.php'); ?>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                Booking Confirmation
            </div>
            <div class="card-body">
                <p>Username: <?php echo $_SESSION['username']; ?></p>
                <p>Check In: <?php echo $_SESSION['check_in_date']; ?></p>
                <p>Check Out: <?php echo $_SESSION['check_out_date']; ?></p>
                <p>Categories: <?php echo $_SESSION['categories']; ?></p>
                <p>Room ID: <?php echo $_SESSION['room_id']; ?></p>
                <p>Card Number: <?php echo $_SESSION['card_number']; ?></p>
            </div>
        </div>
        <div class="d-grid gap-2 col-6 mx-auto">
            <form action="../../backend/booking.php" method="post" class="text-center">
                <button type="submit" class="btn btn-accent text-white mt-2 btn-lg">Confirm Booking</button>
            </form>
        </div>
    </div>
<?php require_once('footer.php'); ?>