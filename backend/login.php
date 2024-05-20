<?php
    session_start(); 
    include "db_conn.php";
    
    if(isset($_POST['username']) && isset($_POST['password'])){
        function validate($data){
            $data=trim($data);  //ignore the space between front and end
            $data=stripslashes($data); // ignore '/'
            $data=htmlspecialchars($data);  //
            return $data;
        }

        $username = validate($_POST['username']);
        $pass = validate($_POST['password']);

        if (empty($username) || empty($pass)){
            header("Location:.../frontend/index.php?error=Please fill in all before proceed");
            exit();
        }else{
            $sql = "SELECT * FROM users WHERE username=? AND password=?";
            $stmt = mysqli_stmt_init($conn);
            if (!mysqli_stmt_prepare($stmt, $sql)){
                header("Location: ../frontend/index.php?error=SQL error");
                exit();
            }else{
                mysqli_stmt_bind_param($stmt, "ss", $username, $pass);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                if ($row=mysqli_fetch_assoc($result)) {
                        echo "Logged in!";
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['user_id'] = $row['user_id'];
                    echo $_SESSION['user_id'];
                    header("Location: ../frontend/home_page/home.php");  
                    exit();   
                }else {
                    header("Location: ../frontend/index.php?error=Incorect User name or password");
                    exit();
                }
            }
        }
    }else{
        header("Location: .../frontend/index.php");
        exit();
    }
    
?>