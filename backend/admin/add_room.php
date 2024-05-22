<?php
    include '../db_conn.php';
    session_start();

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        if(isset($_POST['room_number'],$_POST['categories'],$_POST['price_per_night'])){
            $rn = $_POST['room_number'];
            $c = $_POST['categories'];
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

            $sql = "INSERT INTO rooms(room_number, categories, price_per_night) VALUES(?,?,?)";
            $stmt = $conn->prepare($sql);
            if($stmt === false){
                die('Prepare failed: ' . htmlspecialchars($conn->error));
            }
            $stmt->bind_param('ssd',$rn,$c,$ppn);
            if($stmt->execute()){
                header('Location: ../../frontend/admin/admin_page/room_directory.php?success=Room added successfully.');
                exit();
            }else{
                header('Location: ../../frontend/admin/admin_page/room_directory.php?error=Fail adding room.');
                exit();
            }

            $stmt->close();
        }else{
            header('Location: ../../frontend/admin/admin_page/room_directory.php?error=All field are required to fill.');
            exit();
        }
    }else{
        header('Location: ../../frontend/admin/admin_page/room_directory.php?error=Invalid request method.');
        exit();
    }

?>