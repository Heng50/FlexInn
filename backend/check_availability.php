<?php
include 'db_conn.php';
session_start();

if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['check_in_date'], $_POST['check_out_date'], $_POST['categories'],$_POST['page'])){
        $checkInDate=$_POST['check_in_date'];
        $checkOutDate=$_POST['check_out_date'];
        $categories=$_POST['categories'];

        $page=$_POST['page']; // receive the sending data page

        $validate_chk_in_date= DateTime::createFromFormat('Y-m-d', $checkInDate);
        $validate_chk_out_date= DateTime::createFromFormat('Y-m-d', $checkOutDate);
        
        if($validate_chk_in_date === false || $validate_chk_out_date === false){
            header("Location: ../frontend/home_page/$page?error=Invalid Date Format.");
            exit();
        }elseif($validate_chk_in_date>=$validate_chk_out_date){
            header("Location: ../frontend/home_page/$page?error=Check-in date must be before Check-Out Date");
            exit();
        }else{
            $query="
                SELECT r.room_id, r.room_number, r.price_per_night, r.room_detail, r.image_name, r.categories 
                FROM rooms r 
                LEFT JOIN bookings b ON r.room_id = b.room_id
                AND (? < b.check_out_date) AND (? > b.check_in_date) AND b.booking_status != 'Cancelled'
                WHERE r.categories = ? AND b.room_id IS NULL 
            ";
            $stmt = $conn->prepare($query);
            if ($stmt === false) {
                die('Prepare failed: ' . htmlspecialchars($conn->error));
            }

            $stmt->bind_param('sss',$checkInDate,$checkOutDate,$categories);
            $stmt->execute();
            $result= $stmt->get_result();

            $availableRooms=[];
            while($row=$result->fetch_assoc()){
                $availableRooms[]=$row;
            }

            $_SESSION['available_rooms']= $availableRooms;
            $_SESSION['check_out_date'] = $checkOutDate;
            $_SESSION['check_in_date'] = $checkInDate;
            $_SESSION['categories'] = $categories;

            header("Location: ../frontend/home_page/room_selection.php");
            exit();
        }
    }else{
        header("Location: ../frontend/home_page/$page?error=Please Fill All The Field");
        exit();
    }
}
?>