<?php require_once('header.php'); ?>

    <p>Check In: <?php echo $_SESSION['check_in_date']; ?></p>
    <p>Check Out: <?php echo $_SESSION['check_out_date']; ?></p>
    <p>Categories: <?php echo $_SESSION['categories']; ?></p>
    <p>Room ID: <?php echo $_SESSION['room_id']; ?></p>
    <p>Payment method: <?php echo $_SESSION['payment_method']; ?></p>
    <p>Payment input: <?php echo $_SESSION['payment_input']; ?></p>
    <form action="booking.php" method="post">
        <button type="submit">confirm Booking</button>
    </form>

<?php require_once('footer.php'); ?>