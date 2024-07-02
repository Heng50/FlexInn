<?php require_once('header.php'); 
    if($_SERVER['REQUEST_METHOD']=='POST'){
        function validate($data){
            $data=trim($data);  //ignore the space between front and end
            $data=stripslashes($data); // ignore '/'
            $data=htmlspecialchars($data);  //
            return $data;
        }

        if(isset($_POST['payment_input'])){
            $payment_input=validate($_POST['payment_input']);
            if(empty($_POST['payment_input'])){
                $_SESSION['error'] = 'Please enter payment information';
            }elseif(!preg_match('/^[0-9\s-]+$/', $payment_input)){
                $_SESSION['error'] = 'Please enter valid payment information';
            }else{
                $_SESSION ['card_number'] = $payment_input;
                header('location: booking_detail.php');
            }
        }
    }
?>
    <div class="container">
        <?php if(isset($_SESSION['error'])){
            echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>';
            unset($_SESSION['error']);
        }; ?>
        <form action="" method="post">
            <div class="form-group">
                <label for="payment_input"> Card Number: </label>
                <input type="text" id="payment_input" name="payment_input" class="form-control">
            </div>
            
            <button type="submit" class="btn btn-accent text-white mt-3">Proceed</button>
        </form>
    </div>
<?php require_once('footer.php'); ?>