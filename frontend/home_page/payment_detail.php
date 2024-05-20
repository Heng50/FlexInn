<?php require_once('header.php'); 
    if($_SERVER['REQUEST_METHOD']=='POST'){
        function validate($data){
            $data=trim($data);  //ignore the space between front and end
            $data=stripslashes($data); // ignore '/'
            $data=htmlspecialchars($data);  //
            return $data;
        }

        if(isset($_POST['payment_method'])){
            $payment_method = $_POST['payment_method'];
            if($payment_method === 'creditCard' && !empty($_POST['credit_card_input'])){
                $_SESSION ['payment_method'] = $payment_method;
                $credit_card_input = validate($_POST['credit_card_input']);
                $_SESSION ['payment_input'] = $credit_card_input;
            }elseif($payment_method === 'onlinePayment' && !empty($_POST['online_payment_input'])){
                $_SESSION ['payment_method'] = $payment_method;
                $online_payment_input = validate($_POST['online_payment_input']);
                $_SESSION ['payment_input'] = $online_payment_input;
            }else{
                echo "Invalid Payment Method";
            }

            header('location: booking_detail.php');
        }
    }
?>

    <form action="" method="post">
        <select name="payment_method" id="payment_method">
        <option value="" selected disabled hidden>Choose Payment Method</option>
            <option value="onlinePayment">Online Payment</option>
            <option value="creditCard">Credit card</option>
        </select>

        <div id="credit_card" class="form-group" style="display:none">
                <label for="credit_card_input">Credit Card Number:</label>
                <input type="text" id="credit_card_input" name="credit_card_input" class="form-control">
            </div>

            <div id="online_payment" class="form-group" style="display:none">
                <label for="online_payment_input">Online Payment Information: </label>
                <input type="text" id="online_payment_input" name="online_payment" class="form-control">
        </div>
        
        <button type="submit">Proceed</button>
    </form>
    
<script>
    const payment_method= document.getElementById('payment_method');
    const credit_card_input = document.getElementById('credit_card');
    const online_payment_input = document.getElementById('online_payment');

    payment_method.addEventListener('change',function(){
        const selected = this.value;

        if(selected === 'creditCard'){
            credit_card_input.style.display = 'block';
            online_payment_input.style.display= 'none';
        }else if (selected === 'onlinePayment'){
            credit_card_input.style.display = 'none';
            online_payment_input.style.display = 'block';
        }else{
            credit_card_input.style.display = 'none';
            online_payment_input.style.display = 'none';
        }
    });
</script>
<?php require_once('footer.php'); ?>