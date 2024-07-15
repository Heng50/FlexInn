<?php 
    require_once 'header.php'; 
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
    <div class="container">
        <!-- <?php if(isset($_SESSION['error'])){
            echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>';
            unset($_SESSION['error']);
        }; ?>
        <form action="" method="post">
            <div class="form-group">
                <label for="payment_input"> Card Number: </label>
                <input type="text" id="payment_input" name="payment_input" class="form-control">
            </div> -->
        <h4 class="text-center p-3">Payment Detail</h4>
        <div class="d-flex justify-content-center">
            <img src="../image/LEE WEI HENG_QR.jpg" alt="Bank QR" width="350px" height="350px" class="p-2 border border-secondary border-3 rounded-4">
        </div>
        <div class="d-flex justify-content-center">
            <a href="booking_detail.php" class="btn btn-accent btn-lg text-white mt-3 ps-4 pe-4 h5">Proceed</a>            
        </div>

            <!-- <button type="submit" name="payment_input" class="btn btn-accent text-white mt-3">Proceed</button>
        </form> -->
    </div>
</main>
<?php require_once('footer.php'); ?>