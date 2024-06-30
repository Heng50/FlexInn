<?php
    include('../db_conn.php');

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        if(isset($_POST['room_id'], $_POST['room_number'], $_POST['room_detail'], $_POST['categories'], $_POST['price_per_night'])){
            $rid = $_POST['room_id'];
            $rn = $_POST['room_number'];
            $rd = $_POST['room_detail'];
            $c = $_POST['categories'];
            $ppn = $_POST['price_per_night'];

            $sql_check = "SELECT room_id FROM rooms WHERE room_number = ? AND room_id !=?";
            $stmt_check = $conn->prepare($sql_check);
            $stmt_check->bind_param("si", $rn, $rid);
            $stmt_check->execute();
            $stmt_check->store_result();

            if($stmt_check->num_rows > 0){
                header('Location: ../../frontend/admin/admin_page/room_directory.php?error=Room Number Already Exists.');
            }

            $stmt_check->close();

            if(isset($_FILES['room_image']) && $_FILES['room_image']['error'] == 0){
                $target_dir = "../../frontend/image/room_image/";
                $target_file = $target_dir . basename($_FILES["room_image"]["name"]);
                
                // check if image file is fake or not
                $check = getimagesize($_FILES["room_image"]["tmp_name"]);
                if($check === false){
                    header('Location: ../../frontend/admin/admin_page/room_directory.php?error=File is not an image.');
                    exit();
                }

                // check if file already exists
                if(file_exists($target_file)){
                    header('Location: ../../frontend/admin/admin_page/room_directory.php?error=File already exists.');
                    exit();
                }

                // check file size (limit to 2MB)
                if($_FILES["room_image"]["size"] > 2000000){
                    header('Location: ../../frontend/admin/admin_page/room_directory.php?error=File is too large.');
                    exit();
                }

                // get the current image name to delete the old image later
                $sql_get_image = "SELECT image_name FROM rooms WHERE room_id = ?";
                $stmt_get_image = $conn->prepare($sql_get_image);
                $stmt_get_image->bind_param("i", $rid);
                $stmt_get_image->execute();
                $stmt_get_image->bind_result($current_image);
                $stmt_get_image->fetch();
                $stmt_get_image->close();

                if(!move_uploaded_file($_FILES["room_image"]["tmp_name"], $target_file)){
                    header('Location: ../../frontend/admin/admin_page/room_directory.php?error=Error uploading file');
                    exit();
                }

                $img_name = basename($_FILES["room_image"]["name"]);

                // delete the old image
                if($current_image && file_exists($target_dir . $current_image)){
                    unlink($target_dir . $current_image);
                }
                
                //update room with image
                $sql = "UPDATE rooms SET room_number = ?, categories = ?, room_detail = ?, image_name = ?, price_per_night = ? WHERE room_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt-> bind_param("ssssdi", $rn, $c, $rd, $img_name, $ppn, $rid);
            }else{

                // update without image
                $sql = "UPDATE rooms SET room_number = ?, categories = ?, room_detail = ?, price_per_night = ? WHERE room_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt-> bind_param("sssdi", $rn, $c, $rd, $ppn, $rid);                
            }

            if($stmt->execute()){
                header('Location: ../../frontend/admin/admin_page/room_directory.php?success=Room Update Successfully.');
            }else{
                header('Location: ../../frontend/admin/admin_page/room_directory.php?error=Error updating room.');
            }

            $stmt->close();
        }else{
            header('Location: ../../frontend/admin/admin_page/room_directory.php?error=Please fill in all.');
        }
    }else{
        header('Location: ../../frontend/admin/admin_page/room_directory.php');
    }
?>