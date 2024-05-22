<?php
include 'db_conn.php';
session_start();

if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['check_in_date'], $_POST['check_out_date'], $_POST['categories'])){
        $checkInDate=$_POST['check_in_date'];
        $checkOutDate=$_POST['check_out_date'];
        $categories=$_POST['categories'];

        $validate_chk_in_date= DateTime::createFromFormat('Y-m-d', $checkInDate);
        $validate_chk_out_date= DateTime::createFromFormat('Y-m-d', $checkOutDate);
        
        if($validate_chk_in_date === false || $validate_chk_out_date === false){
            echo "Invalid date format";
        }elseif($validate_chk_in_date>=$validate_chk_out_date){
            echo "Check-in date must be before check-out date";
        }else{
            $query="
                SELECT r.room_id, r.room_number, r.price_per_night
                FROM rooms r 
                LEFT JOIN bookings b ON r.room_id = b.room_id
                AND (? < b.check_out_date) AND (? > b.check_in_date)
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
            $_SESSION['check_out_date'] = $checkOutDate;
            $_SESSION['check_in_date'] = $checkInDate;
            $_SESSION['categories'] = $categories;
            if(count($availableRooms)>0){
                foreach($availableRooms as $room){
                    echo "<div class='room'>";
                    echo "Room  " . $room['room_number']. " - $" . $room['price_per_night'] . " per night";
                    echo "<input type='radio' name='selected_room' value='" . $room['room_id'] . "'>";
                    echo "</div>";
                }
            }else{
                echo "<h2>No rooms available</h2>";
            }
        }
    }
}
?>