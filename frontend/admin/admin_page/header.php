<?php 
session_start();

$current_page = basename($_SERVER['PHP_SELF']); //get the current php name

if (isset($_SESSION['admin_id']) && isset($_SESSION['admin_name'])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin_page</title>
    <link rel="stylesheet" href="../../../css/main.min.css">
    <link rel="icon" href="../../image/Logo-head.svg" type="image/svg+xml">
    <link rel="stylesheet" href="../../../node_modules/bootstrap-icons/font/bootstrap-icons.css">
    <style>
          footer{
               position: relative;
               bottom: 0;
               width: 100%;
               margin-top: 20px;
          }

          .table thead th {
               color: white !important;
               background-color: var(--bs-secondary) !important; /* Bootstrap primary color */
          }

          .chip-completed{
               display: inline-block;
               color: var(--bs-sucess);
               padding: 0 10px;
               height: 30px;
               font-size: 13px;
               line-height: 30px;
               border-radius: 25px;
               background-color: #b1f79c;
          }

          .chip-cancelled{
               display: inline-block;
               color: var(--bs-accent);
               padding: 0 10px;
               height: 30px;
               font-size: 13px;
               line-height: 30px;
               border-radius: 25px;
               background-color: #faa489;
          }

          .form-select option:hover {
            background-color: red; /* Custom option background color on hover */
            color: white; /* Custom option text color on hover */
          }

          .img-fit{
               width: 90%;
               height: 100%;
               object-fit: cover;
          }
     </style>
</head>
<body class="bg-primary">
<header>
     <div class="container-fluid">
          <div class="row text-align-center text-center bg-secondary">
               <div class="col-10 mt-2">
                    <h1 class="text-white">Hello, <?php echo $_SESSION['admin_name']; ?> </h1>
               </div>
               <div class="col-2" style="margin-top: 12px;">
                    <a href="../../../backend/admin/admin_logout.php" class="btn btn-accent text-white h6">Logout</a>
               </div>
          </div>
     
     
          <nav class="navbar navbar-expand-lg">
               <div class="container-fluid">
                    <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#main-nav" aria-controls="main-nav" aria-expanded="false" aria-label="Toggle navigation">
                         <span class="navbar-toggler-icon"></span>
                    </button>
     
                    <div class="collapse navbar-collapse" id="main-nav">
                         <ul class="navbar-nav ms-auto me-auto">
                              <li class="nav-item h5 me-4">
                                   <a class="nav-link <?php
                                        if ($current_page =='admin_home.php') echo 'active'; ?>" href="admin_home.php ">Home</a>
                              </li>
                              <li class="nav-item h5 me-4">
                                   <a class="nav-link <?php
                                        if ($current_page =='room_directory.php') echo 'active'; ?>" href="room_directory.php">Room Directory</a>
                              </li>
                              <li class="nav-item h5">
                                   <a class="nav-link <?php
                                        if ($current_page =='booking.php') echo 'active'; ?>" href="booking.php">Booking</a>                     
                              </li>
                         </ul>
                    </div>
               </div>
          </nav>
     </div>
</header>
<div class="container-fluid">
<?php 
}else{
    header("Location: ../index.php?error=cannot get in");
    exit();
}
?>