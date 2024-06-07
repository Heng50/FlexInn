<?php
    include "db_conn.php";
    if(isset($_POST['username'])&& isset($_POST['email']) && isset($_POST['password']) && isset($_POST['confirm_password'])){
        function validate($data){
            $data=trim($data);  //ignore the space between front and end
            $data=stripslashes($data); // ignore '/'
            $data=htmlspecialchars($data);  //
            return $data;
        }

        $username = validate($_POST['username']);
        $email = validate($_POST['email']);
        $password = validate($_POST['password']);
        $confirm_password = validate($_POST['confirm_password']);


        // validate password and confirm password
        if($password!==$confirm_password){
            header("Location:../frontend/sign_up.php?error=password do not match");
        }

        // validate email
        if(!filter_var($e, FILTER_VALIDATE_EMAIL)){
            header("Location: ../frontend/home_page/profile.php?error=Invalid email format");
            exit();
        }

        // validate password length minimum 8 and maximum length 16 
        if(strlen($password < 8 )||strlen($password > 16)){
            header("Location: ../frontend/sign_up.php?error=password must be between 8 and 16 characters");
            exit();
        }

        $sql = "SELECT * FROM users WHERE username=?";
        $stmt = mysqli_stmt_init($conn);
        if(!mysqli_stmt_prepare($stmt,$sql)){
            header("Location: ../frontend/sign_up.php?error=SQL error");
            exit();
        }else{
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if(mysqli_num_rows($result)>0){
                header("Location: ../frontend/sign_up.php?error=username already taken");
                exit();
            }
        }

        $sql="SELECT * FROM users WHERE email=?";
        $stmt= mysqli_stmt_init($conn);
        if(!mysqli_stmt_prepare($stmt, $sql)){
            header("Location: ../frontend/sign_up.php?error=SQL error");
            exit();
        }else{
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if(mysqli_num_rows($result)>0){
                header("Location: ../frontend/sign_up.php?error=email already taken");
                exit();
            }
        }

        $sql="INSERT INTO users(username, email, password) VALUES(?,?,?)";
        $stmt = mysqli_stmt_init($conn);
        if(!mysqli_stmt_prepare($stmt, $sql)){
            header("Location: ../frontend/sign_up.php?error=SQL error");
            exit();
        }else{
            mysqli_stmt_bind_param($stmt, "sss", $username, $email, $password);
            mysqli_stmt_execute($stmt);
            header("Location: ../frontend/index.php?error=successfully registered");
            exit();
        }

    }else{
        header("Location: ../frontend/sign_up.php");
        exit();
    }
?>