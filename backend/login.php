<?php
    session_start(); 
    include "db_conn.php";
    
    if(isset($_POST['username']) && isset($_POST['password'])){
        function validate($data){
            $data=trim($data);
            $data=stripslashes($data);
            $data=htmlspecialchars($data);
            return $data;
        }

        $username = validate($_POST['username']);
        $pass = validate($_POST['password']);

        if (empty(($username) && ($pass))){
            header("Location:.../frontend/index.php?error=Please fill in all before proceed");
            exit();
        }else{
            $sql = "SELECT * FROM users WHERE username='$username' AND password='$pass'";
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) === 1) {
                $row = mysqli_fetch_assoc($result);
                if ($row['username'] === $username && $row['password'] === $pass) {
                    echo "Logged in!";
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['id'] = $row['id'];
                    header("Location: ../frontend/home.php");  
                    exit();   
                }else{
                    header("Location: .../frontend/index.php?error=Incorect User name or password");
                    exit();
                }
            } else {
                header("Location: .../frontend/index.php?error=Incorect User name or password");
                exit();
            }
        }
    }else{
        header("Location: .../frontend/index.php");
        exit();
    }
    
?>