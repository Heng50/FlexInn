<!-- <?php
    require('db.conn');
    session_start();
    if($_SERVER['REQUEST_METHOD']=='POST'){
        if(!empty($_SESSION['check_in_date'],$_SESSION['check_out_date'],$_SESSION['categories'],$_SESSION['room_id'],$_SESSION['payment_method'],$_SESSION['payment_input'])){
            
            $query = "INSERT INTO bookings (user_id,room_id,extra_bed,check_in_date,check_out_date,amount paid) VALUES (?,?,?,?,?,?)";

        }else{
            echo "Please fill all the fields";
        }
    }
?> -->