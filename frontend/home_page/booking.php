<?php require_once('header.php') ?>

    <form id="booking" action="../../backend/booking.php" method="post">
        <p>First name</p>
        <input type="text" id="firstName" name="firstName">

        <p>Last Name</p>
        <input type="text" id="lastName" name="lastName">

        <p>Phone number</p>
        <input type="tel" id="phone_number" name="phone_number">

        <p>Email</p>
        <input type="email" id="email" name="email" autocomplete="email">

        <p>Payment Method</p>
        <select id="payment_method" name="payment_method">
            <option value="" selected disabled hidden>Choose Payment Method</option>
            <option value="creditCard">Credit Card</option>
            <option value="onlinePayment">Online Payment</option>
        </select>

        <div id="credit_card" style="display:none">
            <label for="credit_card_input">Credit Card Number:</label>
            <input type="text" id="credit_card_input" name="credit_card_input">
        </div>

        <div id="online_payment" style="display:none">
            <label for="online_payment_input">Online Payment Information: </label>
            <input type="text" id="online_payment_input" name="online_payment">
        </div>

        <input type="submit" value="submit">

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
    })
</script>
<?php require_once('footer.php') ?>