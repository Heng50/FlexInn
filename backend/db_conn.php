<?php 

    $sname="localhost";
    $unmae="root";
    $password="";

    $db_name="try_out";

    $conn= mysqli_connect($sname,$unmae,$password,$db_name);

    if(!$conn){
        echo "Connection Failed";
    }

?>