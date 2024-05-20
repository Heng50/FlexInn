<?php 

session_start();
$current_page = basename($_SERVER['PHP_SELF']); //get the current php name

if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {

?>

<!DOCTYPE html>
<html>
<head>
    <title>HOME</title>
    <link rel="stylesheet" href="../../css/bootstrap.min.css">
</head>
<body>
     <div class="container">
          <div class="row">
               <div class="col-md-12">
                    <h1>Hello, <?php echo $_SESSION['username']; ?></h1>
                    <a href="../../backend/logout.php">Logout</a>
               </div>
          <div>
          <div class="row">
               <div class="col-md-12">
                    <nav>
                         <ul class="nav nav-tabs mt-4">
                              <li class="nav-item" >
                                   <a class="nav-link <?php
                                        if ($current_page =='home.php') echo 'active'; ?>" href="home.php">Home</a>
                              </li>
                              <li class="nav-item">
                                   <a class="nav-link <?php
                                        if ($current_page =='room.php') echo 'active'; ?>" href="room.php">Room</a>
                              </li>
                              <li class="nav-item">
                                   <a class="nav-link <?php
                                        if ($current_page =='about_us.php') echo 'active'; ?>" href="about_us.php">About Us</a>                     
                              </li>
                         </ul>
                    </nav>
               </div>
          </div>
     </div>
</body>
</html>
<?php 
}else{
     header("Location: ../index.php");
     exit();
}
?>