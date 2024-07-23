<?php
    require_once 'header.php';
    include_once '../../backend/db_conn.php';
    require_once('../../backend/config.php');

    $query="SELECT b.booking_id, b.room_id, r.room_number, r.categories, b.extra_bed, b.check_in_date, b.check_out_date, b.amount_paid 
    FROM bookings b
    JOIN rooms r ON b.room_id = r.room_id
    WHERE b.user_id = ? AND b.booking_status != 'Cancelled'
    ORDER BY b.check_in_date
    ";

    if($stmt = $conn->prepare($query)){
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($booking_id, $room_id, $room_number, $categories, $extra_bed, $check_in_date, $check_out_date, $amount_paid);
        if ($stmt->num_rows > 0) {
        
?>

<main>
    <?php 
        if(isset($_GET['error'])){
            echo '<div class="alert alert-danger">'.$_GET['error'].'</div>';
        }elseif(isset($_GET['success'])){
            echo '<div class="alert alert-success">'.$_GET['success'].'</div>';
        } 
    ?>
    <div id="paymentResponse" class="hidden"></div>

    <!-- Edit Room Modal -->
    <div class="modal fade" id="update_booking_modal" tabindex="-1" aria-labelledby="update_booking_modal_label" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="update_booking_modal_label">Add-On</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                </div>
                <div class="modal-body">
                    <form id="update_booking_form" action="../../backend/update_booking.php" method="post">
                        <input type="hidden" name="booking_id" id="booking_id">

                        <!-- if not use these information , delete this information -->
                        <input type="hidden" name="room_id" id="room_id">
                        <input type="hidden" name="check_in_date" id="check_in_date">
                        <input type="hidden" name="check_out_date" id="check_out_date">
                        <label for="extra_bed" class="form-label fw-bold">Extra bed:</label>
                        <input type="number" class="form-control" name="extra_bed" id="extra_bed" min="1" required>
                        <!-- <button type="submit" class="btn btn-accent">Update</button> -->
                    </form>
                </div>
                <div class="modal-footer">
                    <!-- PayPal Button Container -->
                    <div id="paypal-button-container" style="width: 100%;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cancel Booking Modal -->
    <div class="tab-content">
        <div class="container mt-4">
            <div class="modal fade" id="CancelBookingModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="CancelBookingLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            Cancel Booking Confirmation
                        </div>

                        <div class="modal-body">
                            <form id="CancelBookingForm" action="../../backend/delete_booking.php" method="post">
                                <input type="hidden" name="booking_id" id="booking_id">
                                <p id="debug_booking_id"></p> <!-- Paragraph to display the booking_id -->
                                Are you Sure you want cancel this booking?
                            </form>
                        </div>

                        <div class="modal-footer">
                                <button type="submit" form="CancelBookingForm" class="btn btn-accent text-white">Yes</button>
                            <button type="button" class="btn btn-accent text-white" data-bs-dismiss="modal">No</button>
                        </div>
                    </div>
                </div>
            </div>


            <table class="table shadow">
                <thead>
                    <tr>
                        <th>Room Number</th>
                        <th>Categories</th>
                        <th>Extra Bed</th>
                        <th>Check-In Date</th>
                        <th>Check-Out Date</th>
                        <th>Amount Paid</th>
                        <th>Modification</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        while($stmt->fetch()){
                            $checkOutDate = new DateTime($check_out_date);
                            $formattedCheckOutDate = $checkOutDate->format('d M Y');
                    
                            $checkInDate = new DateTime($check_in_date);
                            $formattedCheckInDate = $checkInDate->format('d M Y');
                    
                            echo "<tr>";
                            echo "<td class='fw-bold'>".htmlspecialchars($room_number)."</td>";
                            echo "<td>".htmlspecialchars($categories)."</td>";
                            echo "<td>".htmlspecialchars($extra_bed)."</td>";
                            echo "<td>".htmlspecialchars($formattedCheckInDate)."</td>";
                            echo "<td>".htmlspecialchars($formattedCheckOutDate)."</td>";
                            echo "<td class='text-center'>RM ".number_format(htmlspecialchars($amount_paid),2)."</td>";
                            echo "<td><button class='btn btn-accent text-white fw-bold' data-bs-toggle='modal' data-bs-target='#update_booking_modal' 
                            data-booking-id='$booking_id'
                            data-room-id='$room_id'
                            data-check-in-date='$check_in_date'
                            data-check-out-date='$check_out_date'
                            data-extra-bed=$extra_bed><i class='bi bi-pencil-square'></i> Update</button>";
                            echo "<button type='button' class='btn btn-accent text-white ms-2 fw-bold' data-bs-toggle='modal' data-bs-target='#CancelBookingModal' data-booking-id='".$booking_id."'><i class='bi bi-x-circle'></i> Cancel Booking</button>
                            </td>";
                            echo "</tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
        } else {
            echo "<div class='container mt-4'><div class='h4 mt-2 text-center'>No bookings available.</div></div>";
        }
    } else {
        echo "Error preparing statement.";
    }
    ?>
</main>
<script src="https://www.paypal.com/sdk/js?client-id=<?php echo PAYPAL_SANDBOX?PAYPAL_SANDBOX_CLIENT_ID:PAYPAL_PROD_CLIENT_ID; ?>&currency=MYR"></script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const updateBookingModal = document.getElementById('update_booking_modal');
        updateBookingModal.addEventListener('show.bs.modal', (event) => {
            const button = event.relatedTarget;
            const booking_id = button.getAttribute('data-booking-id');
            const room_id = button.getAttribute('data-room-id');
            const check_in_date = button.getAttribute('data-check-in-date');
            const check_out_date = button.getAttribute('data-check-out-date');
            let extra_bed = button.getAttribute('data-extra-bed');

            extra_bed = (extra_bed && extra_bed > 0) ? extra_bed : 1;

            const modal = updateBookingModal;
            modal.querySelector('#booking_id').value = booking_id;
            modal.querySelector('#room_id').value = room_id;
            modal.querySelector('#check_in_date').value = check_in_date;
            modal.querySelector('#check_out_date').value = check_out_date;
            modal.querySelector('#extra_bed').value = extra_bed; // Set to 1 if no value provided
        });

        // no solve yet
        // const closeModalAndRemoveBackdrop = (modal_id) => {
        //     // Select the modal element
        //     const modalElement = document.getElementById(modal_id);
        //     const myModal = new bootstrap.Modal(modalElement);

        //     // Close the modal directly
        //     myModal.hide();

        //     // Remove the backdrop element
        //     const backdrops = document.getElementsByClassName('modal-backdrop');
        //     Array.from(backdrops).forEach(backdrop => {
        //         if (backdrop) {
        //             backdrop.parentNode.removeChild(backdrop);
        //         }
        //     });
        // };

        // const handle_refund = (transaction_id, amount) => {
        //     fetch('../../backend/refund_payment.php', {
        //         method: 'POST',
        //         headers: {
        //             'Content-Type': 'application/json'
        //         },
        //         body: JSON.stringify({
        //             transaction_id: transaction_id,
        //             amount: amount
        //         })
        //     }).then(response => response.json())
        //     .then(refund_data => {
        //         if (refund_data.success) {
        //             console.log('Payment refunded successfully');
        //             document.getElementById('paymentResponse').innerHTML = '<div class="alert alert-success">Payment refunded successfully.</div>';
        //         } else {
        //             console.error('Failed to refund payment:', refund_data.error);
        //             document.getElementById('paymentResponse').innerHTML = '<div class="alert alert-danger">Failed to refund payment: ' + refund_data.error + '</div>';
        //         }
        //         document.getElementById('paymentResponse').classList.remove('hidden');
        //     }).catch(error => {
        //         console.error('Error during refund process:', error);
        //         document.getElementById('paymentResponse').innerHTML = '<div class="alert alert-danger">Error during refund process: ' + error + '</div>';
        //         document.getElementById('paymentResponse').classList.remove('hidden');
        //     });
        // };

        paypal.Buttons({
            style: {
                color:  'blue',
                shape:  'pill',
                label:  'pay',
                height: 40
            },
    
            createOrder: (data, actions) => {
                const extra_bed_quantity = document.getElementById('extra_bed').value;
                const extra_bed_cost = 60.00; // Cost per extra bed
                const total_amount = (extra_bed_quantity * extra_bed_cost).toFixed(2);

                if (total_amount <= 0) {
                    document.getElementById('paymentResponse').innerHTML = '<div class="alert alert-danger">Amount must be greater than zero.</div>';
                    document.getElementById('paymentResponse').classList.remove('hidden');
                    return;
                }

                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: total_amount // Total amount based on the quantity of extra beds
                        }
                    }]
                });
            },
    
            onApprove: (data, actions)=> {
                return actions.order.capture().then((details) => {
                    const transaction =  details.purchase_units[0].payments.captures[0];
                    const payer = details.payer;
                    const orderData = details;

                    const payment_details = {
                        user_id: <?php echo $_SESSION['user_id']; ?>,
                        booking_id: document.getElementById('booking_id').value,
                        transaction_id: transaction.id,
                        order_id: orderData.id,
                        payment_method: 'PayPal',
                        amount: transaction.amount.value,
                        currency: transaction.amount.currency_code,
                        status: transaction.status,
                        payer_email: payer.email_address,
                        payer_id: payer.payer_id,
                        merchant_id: orderData.purchase_units[0].payee.merchant_id,
                        merchant_email: orderData.purchase_units[0].payee.email_address,
                        created_at: transaction.create_time,
                        updated_at: transaction.update_time
                    };

                    // Send payment details to the server
                    fetch('../../backend/save_payment.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payment_details)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            // After payment update the booking
                            fetch('../../backend/update_booking.php',{
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    booking_id: document.getElementById('booking_id').value,
                                    extra_bed: document.getElementById('extra_bed').value,
                                    room_id: document.getElementById('room_id').value,
                                    check_in_date: document.getElementById('check_in_date').value,
                                    check_out_date: document.getElementById('check_out_date').value
                                })
                            })
                            .then(response => response.json())
                            .then(updateData => {
                                if (updateData.success) {
                                    window.location.href = 'bookings.php?success=Booking updated successfully';
                                } else {
                                    // Handle booking update failure
                                    window.location.href = 'bookings.php?error=Booking update failed';
                                }
                            }).catch(error => { 
                                console.error('Error during booking update:', error);

                                // handle_refund(transaction.id, transaction.amount.value);

                                window.location.href = 'bookings.php?error=Booking update failed';
                            });
                        } else {
                            console.error('Failed to save payment details:',data.message);
                            window.location.href = 'bookings.php?error=' + encodeURIComponent(data.message);
                        }

                        // Close the modal and remove the backdrop
                        // closeModalAndRemoveBackdrop(updateBookingModal);

                    }).catch(error => {
                        console.error('Error:', error);
                        window.location.href = 'bookings.php?error=An error occurred during the payment process';

                        // Close the modal and remove the backdrop
                        // closeModalAndRemoveBackdrop(updateBookingModal);
                    });
                });
            },

            onError: (error) => {
                console.error('Error during PayPal payment process:', error);
                window.location.href = 'bookings.php?error=An error occurred during the payment process. Please try again.';

                // Close the modal
                // closeModalAndRemoveBackdrop(updateBookingModal);
            }
        }).render('#paypal-button-container');
    });


    document.addEventListener('DOMContentLoaded', () => {
        const cancelBookingModal = document.getElementById('CancelBookingModal');
        cancelBookingModal.addEventListener('show.bs.modal', (event) => {
            const button = event.relatedTarget;
            const booking_id = button.getAttribute('data-booking-id');

            const modal = cancelBookingModal;

            modal.querySelector('#booking_id').value = booking_id;
            modal.querySelector('#debug_booking_id').textContent = 'Booking ID: ' + bookingId; // Display the booking_id
        });
    });

</script>
<?php
    require_once('footer.php');
?>