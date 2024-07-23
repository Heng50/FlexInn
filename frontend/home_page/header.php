<?php 
ob_start();
session_start();
$current_page = basename($_SERVER['PHP_SELF']); //get the current php name

if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
     header("Location: ../index.php");
     exit();
}
?>

<!DOCTYPE html>
<html>
<head>
     <meta http-equiv="Content-Security-Policy" content="
     default-src 'self'; 
     script-src 'self' 'unsafe-eval' 'unsafe-inline' https://www.paypal.com https://*.paypal.com; 
     style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; 
     font-src 'self' https://fonts.gstatic.com; 
     connect-src 'self' https://www.sandbox.paypal.com; 
     img-src 'self' data: https://www.paypalobjects.com; 
     frame-src 'self' https://www.sandbox.paypal.com;">
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME</title>
    <link rel="stylesheet" href="../../css/main.min.css">
    <link rel="icon" href="../image/Logo-head.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../../node_modules/bootstrap-icons/font/bootstrap-icons.css">
    <script src="../../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <style>
          footer{
               position: relative;
               bottom: 0;
               width: 100%;
               margin-top: 40px;
          }

          .container-img{
               position: relative;
               text-align: center;
               width: 100%;
          }

          .container-img img {
               width: 100%;
               height: 100%;
               object-fit: cover;
          }

          .center{
               position: absolute;
               top: 45%;
               left: 50%;
               transform: translate(-50%, -50%); 
          }

          .bottom-center{
               position: absolute;
               width: 80%;
               top: 97%;
               left: 50%;
               transform: translate(-50%, -50%); 
          }

          .table td{
               padding: 1rem;
               text-align: center;
          }

          .table th{
               background-color: var(--bs-secondary);
               color: white;
               vertical-align: center;
          }

          .img-fit{
               width: 95%;
               height: 95%;
               object-fit: cover;
          }

          .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            z-index: 1000;
            display: none;
          }

          .overlay.hidden {
               display: none;
          }

          #paypal-button-container{
               max-width: 400px; /* Adjust the max-width as needed */
               min-width:200px;
               width: 100%;
          }
    </style>
</head>
<body class="bg-primary">
<header>
     <nav class="navbar navbar-expand-lg navbar-light  fw-bold p-2">
          <div class="container-lg">
               <div class="d-flex justify-content-start">
                    <a href="home.php" class="navbar-brand">
                         <img src="../image/Logo-head.svg" alt="Logo" width="125" height="100%">
                         <span class="brand-name text-secondary">FlexInn</span>         
                    </a>
               </div>

               <!-- Toggle button for mobile nav -->
               <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#main-nav" aria-controls="main-nav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
               </button>


               <div class="collapse navbar-collapse justify-content-end align-center" id="main-nav">
                    <ul class="navbar-nav">
                         <li class="nav-item me-4">
                              <a class="nav-link <?php
                                   if ($current_page =='room.php') echo 'active'; ?>" href="room.php">Rooms</a>
                         </li>
                         <li class="nav-item me-4">
                              <a class="nav-link <?php
                                   if ($current_page =='about_us.php') echo 'active'; ?>" href="about_us.php">About Us</a>                     
                         </li>
                         <li class="nav-item me-4">
                              <a class="nav-link <?php
                                   if ($current_page =='bookings.php') echo 'active'; ?>" href="bookings.php">Bookings</a>                     
                         </li>
                    </ul>
                    <div class="dropdown">
                         <img src="../image/User_Profile.png" alt="User Profile" class="img-thumbnail dropdown-toggle rounded-circle ms-3" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false"
                         style="
                              width: 50px;
                              height: 50px;
                              cursor: pointer;
                         ">
                         <ul class="dropdown-menu dropdown-menu-end" aria-labelby="dropdownMenuButton">
                              <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                              <li><a class="dropdown-item" href="history.php">History</a></li>

                              <li><hr class="dropdown-divider"></li>
                              <li><a class="dropdown-item" href="../../backend/logout.php">Logout</a></li>
                         </ul>
                    </div>
               </div>
          </div>
     </nav>
</header>
