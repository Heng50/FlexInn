<?php
    include('../db_conn.php');
    session_start();

    if(!isset($_SESSION['admin_id'])){
        header("Location: ../../frontend/admin/index.php");
    }

    if(isset($_GET['room_id'])){
        $room_id = $_GET['room_id'];

        $sql = "SELECT image_name FROM rooms WHERE room_id =?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $room_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $image_name = $row['image_name'];

            $sql = "DELETE FROM rooms WHERE room_id = ?";
            $stmt = $conn->prepare($sql);

            $stmt->bind_param("i", $room_id);

            if($stmt->execute()){
                // Delete the image file
                $target_dir = "../../frontend/image/room_image/";
                $target_file = $target_dir . basename($image_name);

                if(file_exists($target_file)){
                    unlink($target_file);
                }
                
                header("Location: ../../frontend/admin/admin_page/room_directory.php?success=Deletion Successful.");
            }else{
                header("Location: ../../frontend/admin/admin_page/room_directory.php?error=Deletion Failed.");
            }
        }else{
            header('Location: ../../frontend/admin/admin_page/room_directory.php?error=Image not found');
        }
        $stmt->close();
    }

?>