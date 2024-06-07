<?php 
    include("db_conn.php");
    session_start();
    
    if(!isset($_SESSION['user_id'])){
        header("Location: ../frontend/index.php?error=session expired");
    }

    if(isset($_GET['booking_id'])){
        $booking_id = $_GET['booking_id'];
        $sql = "DELETE FROM bookings WHERE booking_id = ?";
        $stmt = $conn->prepare($sql);

        $stmt->bind_param("i", $booking_id);

        if($stmt->execute()){
            header("Location: ../frontend/home_page/bookings.php?success=booking deleted");
        }else{
            header("Location: ../frontend/home_page/bookings.php?error=booking not deleted");
        }
    }
?>