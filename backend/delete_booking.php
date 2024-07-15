<?php 
    include("db_conn.php");
    session_start();
    
    if(!isset($_SESSION['user_id'])){
        header("Location: ../frontend/index.php?error=Session Expired");
    }

    if(isset($_POST['booking_id'])){
        $booking_id = $_POST['booking_id'];
        $sql = "UPDATE bookings SET booking_status='Cancelled' WHERE booking_id = ?";
        $stmt = $conn->prepare($sql);

        $stmt->bind_param("i", $booking_id);

        if($stmt->execute()){
            header("Location: ../frontend/home_page/bookings.php?success=Booking Cancelled");
            exit();
        }else{
            header("Location: ../frontend/home_page/bookings.php?error=Booking Not Deleted");
            exit();
        }
    }else{
        header("Location: ../frontend/home_page/bookings.php?error=Request failed");
        exit();
    }
?>