<?php
    include('db_conn.php');
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $uid = $_POST['user_id'];
        $un = $_POST['username'];
        $e = $_POST['email'];
        $fn = $_POST['first_name'];
        $ln = $_POST['last_name'];
        $pn = $_POST['phone_number'];

        // validate email
        if(!filter_var($e, FILTER_VALIDATE_EMAIL)){
            header("Location: ../frontend/home_page/profile.php?error=Invalid Email Format");
            exit();
        }

        //validate phone number
        if(!preg_match("/^[0-9]{10,12}$/", $pn)){
            header("Location: ../frontend/home_page/profile.php?error=Invalid Phone Number Format");
            exit();
        }

        $sql= "UPDATE users SET 
        username=?,
        email=?,
        first_name=?,
        last_name=?,
        phone_number=?
        WHERE user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $un, $e, $fn, $ln, $pn, $uid);
        
        if($stmt->execute()){
            $_SESSION['username'] = $un;
            header("Location: ../frontend/home_page/profile.php?success=Profile Update Successful");
            exit();
        }else{
            header("Location: ../frontend/home_page/profile.php?error=Profile Update Failed");
            exit();
        }
        
    }else{
        header("Location: ../frontend/home_page/profile.php?error=Request Error");
        exit();
    }
?>
