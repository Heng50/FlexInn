<?php
    require_once('header.php');
    include('../../backend/db_conn.php');

    $query="SELECT b.booking_id, b.room_id, r.room_number, r.categories, b.extra_bed, b.check_in_date, b.check_out_date, b.amount_paid 
    FROM bookings b
    JOIN rooms r ON b.room_id = r.room_id
    WHERE b.user_id = ?
    ORDER BY b.check_in_date
    ";

    if($stmt = $conn->prepare($query)){
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($booking_id, $room_id, $room_number, $categories, $extra_bed, $check_in_date, $check_out_date, $amount_paid);
    

?>
<?php 
    if(isset($_GET['error'])){
        echo '<div class="alert alert-danger">'.$_GET['error'].'</div>';
    }elseif(isset($_GET['success'])){
        echo '<div class="alert alert-success">'.$_GET['success'].'</div>';
    } 
?>

<div class="modal fade" id="update_booking_modal" tabindex="-1" aria-labelledby="update_booking_modal_label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal header">
                <h5 class="modal-title" id="update_booking_modal_label">Update Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
            </div>
            <div class="modal-body">
                <form id="update_booking_form" action="../../backend/update_booking.php" method="post">
                    <input type="hidden" name="booking_id" id="booking_id">
                    <input type="hidden" name="room_id" id="room_id">
                    <input type="hidden" name="check_in_date" id="check_in_date">
                    <input type="hidden" name="check_out_date" id="check_out_date">
                        <label for="extra_bed" class="form-label">Extra bed:</label>
                        <input type="number" class="form-control" name="extra_bed" id="extra_bed" required>
                    </div>
                    <button type="submit" class="btn btn-accent">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="tab-content mt-3">
    <div class="container mt-4">
        <div class="modal fade" id="CancelBookingModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="CancelBookingLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        Cancel Booking Confirmation
                    </div>

                    <div class="modal-body">
                        Are you Sure you want cancel this booking?
                    </div>

                    <div class="modal-footer">
                        <a href="../../backend/delete_booking.php?booking_id=$booking_id" class="btn btn-accent">Yes</a>
                        <button type="button" class="btn btn-accent" data-bs-dismiss="modal">No</button>
                    </div>
                </div>
            </div>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Room Number</th>
                    <th>Categories</th>
                    <th>extra bed</th>
                    <th>check in date</th>
                    <th>check out date</th>
                    <th>amount paid</th>
                    <th>Modification</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    while($stmt->fetch()){
                        echo "<tr>";
                        echo "<td>".htmlspecialchars($room_number)."</td>";
                        echo "<td>".htmlspecialchars($categories)."</td>";
                        echo "<td>".htmlspecialchars($extra_bed)."</td>";
                        echo "<td>".htmlspecialchars($check_in_date)."</td>";
                        echo "<td>".htmlspecialchars($check_out_date)."</td>";
                        echo "<td>".htmlspecialchars($amount_paid)."</td>";
                        echo "<td><button class='btn btn-accent text-white' data-bs-toggle='modal' data-bs-target='#update_booking_modal' 
                        data-booking-id='$booking_id'
                        data-room-id='$room_id'
                        data-check-in-date='$check_in_date'
                        data-check-out-date='$check_out_date'
                        data-extra-bed=$extra_bed>Update</button>";
                        echo "<button type='button' class='btn btn-accent text-white' data-bs-toggle='modal' data-bs-target='#CancelBookingModal'>Cancel Booking</button>
                        </td>";
                        echo "</tr>";
                    }
                }else{
                    echo "error";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>


<script src="../../js/bootstrap.min.js"></script>
<script src="../../js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function(){
        var update_booking_modal = document.getElementById('update_booking_modal');
        update_booking_modal.addEventListener('show.bs.modal', function(event){
            var button = event.relatedTarget;
            var booking_id = button.getAttribute('data-booking-id');
            var room_id = button.getAttribute('data-room-id');
            var check_in_date = button.getAttribute('data-check-in-date');
            var check_out_date = button.getAttribute('data-check-out-date');
            var extra_bed = button.getAttribute('data-extra-bed');

            var modal = update_booking_modal;
            modal.querySelector('#booking_id').value = booking_id;
            modal.querySelector('#room_id').value = room_id;
            modal.querySelector('#check_in_date').value = check_in_date;
            modal.querySelector('#check_out_date').value = check_out_date;
            modal.querySelector('#extra_bed').value = extra_bed;
        });
    });
</script>
<?php
    require_once('footer.php');
?>