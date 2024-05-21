<?php require_once('header.php'); ?>

    <p>Username: <?php echo $_SESSION['username']; ?></p>
    <p>Check In: <?php echo $_SESSION['check_in_date']; ?></p>
    <p>Check Out: <?php echo $_SESSION['check_out_date']; ?></p>
    <p>Categories: <?php echo $_SESSION['categories']; ?></p>
    <p>Room ID: <?php echo $_SESSION['room_id']; ?></p>
    <p>Card Number: <?php echo $_SESSION['card_number']; ?></p>
    <form action="../../backend/booking.php" method="post">
        <button type="submit">confirm Booking</button>
    </form>

<?php require_once('footer.php'); ?>