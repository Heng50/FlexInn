<?php
    include '../db_conn.php';
    session_start();

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        if(isset($_POST['room_number'],$_FILES['room_image'], $_POST['room_detail'], $_POST['categories'], $_POST['price_per_night'])){
            $rn = $_POST['room_number'];
            $c = $_POST['categories'];
            $rd = $_POST['room_detail'];
            $ppn = $_POST['price_per_night'];

            //check if room number already exist
            $sql = "SELECT * FROM rooms WHERE room_number = ?";
            $stmt = $conn->prepare($sql);
            if($stmt === false){
                die('Prepare failed: ' . htmlspecialchars($conn->error));
            }

            $stmt->bind_param('s', $rn);
            $stmt->execute();
            $result = $stmt->get_result();
            if($result->num_rows > 0){
                header('Location: ../../frontend/admin/admin_page/room_directory.php?error=Room number already exist.');
                exit();
            }
            $stmt->close();

            $target_dir = "../../frontend/image/room_image/";
            $target_file = $target_dir . basename($_FILES["room_image"]["name"]);

            // check if image is fake or not
            $check = getimagesize($_FILES["room_image"]["tmp_name"]);
            if($check === false){
                header('Location: ../../frontend/admin/admin_page/room_directory.php?error=File is not an image.');
                exit();
            }

            // check if the image already exists
            if(file_exists($target_file)){
                header('Location: ../../frontend/admin/admin_page/room_directory.php?error=File already exist.');
                exit();
            }

            // Save file
            if(move_uploaded_file($_FILES["room_image"]["tmp_name"], $target_file)){
                $img_name= basename($_FILES["room_image"]["name"]);

                $sql = "INSERT INTO rooms(room_number, categories, image_name, room_detail, price_per_night) VALUES(?,?,?,?,?)";
                $stmt = $conn->prepare($sql);
                if($stmt === false){
                    die('Prepare failed: ' . htmlspecialchars($conn->error));
                }
                
                $stmt->bind_param('ssssd',$rn,$c,$img_name,$rd,$ppn);

                if($stmt->execute()){
                    header('Location: ../../frontend/admin/admin_page/room_directory.php?success=Room added successfully.');
                    exit();
                }else{
                    header('Location: ../../frontend/admin/admin_page/room_directory.php?error=Fail adding room.');
                    exit();
                }
                $stmt->close();
            }else{
                header('Location: ../../frontend/admin/admin_page/room_directory.php?error=Fail uploading image.');
                exit();
            }
        }else{
            header('Location: ../../frontend/admin/admin_page/room_directory.php?error=All field are required to fill.');
            exit();
        }
    }else{
        header('Location: ../../frontend/admin/admin_page/room_directory.php?error=Invalid request method.');
        exit();
    }

?>