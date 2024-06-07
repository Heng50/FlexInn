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
    <script src="../../js/bootstrap.bundle.min.js"></script>
</head>
<body>

     <nav class="navbar navbar-expand-lg navbar-light bg-light">
          <div class="container-lg">
               <a href="#" class="navbar-brand">
               <img src="" alt="Logo" width="30">
               Bootstrap
               </a>

               <!-- Toggle button for mobile nav -->
               <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#main-nav" aria-controls="main-nav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
               </button>


               <div class="collapse navbar-collapse justify-content-end align-center" id="main-nav">
                    <ul class="navbar-nav">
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
                         <li class="nav-item">
                              <a class="nav-link <?php
                                   if ($current_page =='bookings.php') echo 'active'; ?>" href="bookings.php">Bookings</a>                     
                         </li>
                    </ul>
                    <div class="dropdown">
                         <img src="../image/User_Profile.png" alt="User Profile" class="img-thumbnail dropdown-toggle" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false"
                         style="
                              width: 50px;
                              height: 50px;
                              cursor: pointer;
                         ">
                         <ul class="dropdown-menu dropdown-menu-end" aria-labelby="dropdownMenuButton">
                              <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                              <li><a class="dropdown-item" href="#">History</a></li>
                              <li><a class="dropdown-item" href="#">Settings</a></li>

                              <li><hr class="dropdown-divider"></li>
                              <li><a class="dropdown-item" href="../../backend/logout.php">Logout</a></li>
                         </ul>
                    </div>
               </div>
          </div>
     </nav>

     <section id=intro>
          <div class="container-lg">
<?php 
}else{
     header("Location: ../index.php");
     exit();
}
?>