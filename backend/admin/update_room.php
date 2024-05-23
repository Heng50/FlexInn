<?php
    include('../db_conn.php');

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        if(isset($_POST['room_id']) && isset($_POST['room_number']) && isset($_POST['categories']) && isset($_POST['price_per_night'])){
            $rid = $_POST['room_id'];
            $rn = $_POST['room_number'];
            $c = $_POST['categories'];
            $ppn = $_POST['price_per_night'];

            $sql_check = "SELECT room_id FROM rooms WHERE room_number = ? AND room_id !=?";
            $stmt_check = $conn->prepare($sql_check);
            $stmt_check->bind_param("si", $rn, $rid);
            $stmt_check->execute();
            $stmt_check->store_result();

            if($stmt_check->num_rows > 0){
                header('Location: ../../frontend/admin/admin_page/room_directory.php?error=Room number already exists');
            }else{
                $sql = "UPDATE rooms SET room_number = ?, categories = ?, price_per_night = ? WHERE room_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt-> bind_param("ssdi", $rn, $c, $ppn, $rid);
                if($stmt->execute()){
                    header('Location: ../../frontend/admin/admin_page/room_directory.php?success=Room update successfully');
                }else{
                    header('Location: ../../frontend/admin/admin_page/room_directory.php?error=Error updating room');
                }
            }
        }else{
            header('Location: ../../frontend/admin/admin_page/room_directory.php?error=Please fill in all');
        }
    }else{
        header('Location: ../../frontend/admin/admin_page/room_directory.php');
    }
?>