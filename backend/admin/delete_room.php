<?php
    include('../db_conn.php');
    session_start();

    if(!isset($_SESSION['admin_id'])){
        header("Location: ../../frontend/admin/index.php");
    }

    if(isset($_GET['room_id'])){
        $room_id = $_GET['room_id'];

        $sql = "DELETE FROM rooms WHERE room_id = ?";
        $stmt = $conn->prepare($sql);

        $stmt->bind_param("i", $room_id);

        if($stmt->execute()){
            header("Location: ../../frontend/admin/admin_page/room_directory.php?success=Deletion Successful.");
        }else{
            header("Location: ../../frontend/admin/admin_page/room_directory.php?error=Deletion Failed.");
        }
        $stmt->close();
    }

?>