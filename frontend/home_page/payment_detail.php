<?php 
    require_once 'header.php'; 
    require_once '../../backend/config.php';
    require_once '../../backend/db_conn.php';


    // if($_SERVER['REQUEST_METHOD']=='POST'){
    //     function validate($data){
    //         $data=trim($data);  //ignore the space between front and end
    //         $data=stripslashes($data); // ignore '/'
    //         $data=htmlspecialchars($data);  //
    //         return $data;
    //     }

    //     if(isset($_POST['payment_input'])){
    //         $payment_input=validate($_POST['payment_input']);
    //         if(empty($_POST['payment_input'])){
    //             $_SESSION['error'] = 'Please enter payment information';
    //         }elseif(!preg_match('/^[0-9\s-]+$/', $payment_input)){
    //             $_SESSION['error'] = 'Please enter valid payment information';
    //         }else{
    //             $_SESSION ['card_number'] = $payment_input;
    //             header('location: booking_detail.php');
    //         }
    //     }
    // }
?>
<main>
    <div class="text-center">
        <h2><?php echo $_SESSION['booking_id']; ?></h2>
        <br> 
        <h3><?php echo $_SESSION['amount_paid']; ?></h3>   
        <br>
        <!-- Display status message -->
        <div id="paymentResponse" class="hidden"></div>
    </div>
    <div class="d-flex justify-content-center">
        
        <!-- Set up a container element for the button -->
        <div id="paypal-button-container"></div>
    </div>

    <!-- Include the PayPal JavaScript SDK -->
    <script src="https://www.paypal.com/sdk/js?client-id=<?php echo PAYPAL_SANDBOX?PAYPAL_SANDBOX_CLIENT_ID:PAYPAL_PROD_CLIENT_ID; ?>&currency=MYR"></script>

    <script nonce="ETC59xmgngSW37fLMPoekgd1y4DulDyPX6wE7vwI/m6BUQgz">
        paypal.Buttons({
            style: {
                color:  'blue',
                shape:  'pill',
                label:  'pay',
                height: 40
            },

            createOrder: (data, actions) =>{
                const orderData = {
                    purchase_units:[{
                        amount :{
                            value : <?php echo $_SESSION['amount_paid']; ?>,
                            currency_code: 'MYR'
                        }
                    }]
                };

                return actions.order.create(orderData).catch(err => {
                    console.error('Order Creation Error:',err);
                    document.getElementById('paymentResponse').innerHTML = '<div class="alert alert-danger">An error occurred while creating the order.</div>';
                    document.getElementById('paymentResponse').classList.remove('hidden');
                });
            },

            onApprove: (data, actions) =>{
                return actions.order.capture().then(function(orderData){
                    console.log('Order Captured:', orderData);
                    const transaction = orderData.purchase_units[0].payments.captures[0];
                    const payer = orderData.payer;

                    let paymentDetails = {
                        user_id: <?php echo $_SESSION['user_id']; ?>,
                        booking_id: <?php echo $_SESSION['booking_id']; ?>,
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

                    console.log('Payment Details:', paymentDetails);

                    // Send payment details to the server
                    fetch('../../backend/payment_checkout.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(paymentDetails)
                    })
                    .then(response => {
                        if (!response.ok) {
                                throw new Error('Network response was not ok ' + response.statusText);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Server Response:', data); // Log the server response
                        if(data.status === 'success'){
                            window.location.href = 'home.php?success=' + encodeURIComponent('Booking Successful!');
                        }else{
                            document.getElementById('paymentResponse').innerHTML = '<div class="alert alert-danger">'+data.message+'</div>';
                            document.getElementById('paymentResponse').classList.remove('hidden');
                        }
                    })
                    .catch(err => {
                        console.error('Fetch Error:', err);
                        document.getElementById('paymentResponse').innerHTML = '<div class="alert alert-danger">An error occurred during the payment process. Please try again.</div>';
                        document.getElementById('paymentResponse').classList.remove('hidden'); 
                    });

                }).catch(err => {
                    console.error('Order Capture Error:', err);
                    document.getElementById('paymentResponse').innerHTML = '<div class="alert alert-danger">An error occurred while capturing the order.</div>';
                    document.getElementById('paymentResponse').classList.remove('hidden');
                });
            },

            onError: (err) => {
                console.error('Paypal Button Error:',err);
                document.getElementById('paymentResponse').innerHTML = '<div class="alert alert-danger">An error occurred while processing your payment.</div>';
                document.getElementById('paymentResponse').classList.remove('hidden');
            }
        }).render('#paypal-button-container');
    </script>
</main>
<?php require_once('footer.php'); ?>