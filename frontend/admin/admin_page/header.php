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
</head>
<body class="bg-primary">
    <div class="container-fluid">
          <h1>Hello, <?php echo $_SESSION['admin_name']; ?></h1>
          <a href="../../../backend/admin/admin_logout.php" class="btn btn-accent text-white">Logout</a>
          <nav class="navbar navbar-expand-lg navbar-light bg-secondary">
               <div class="container-fluid">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                         <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-end align-center" id="main-nav">
                         <ul class="nav nav-tabs ms-auto">
                              <li class="nav-item" >
                                   <a class="nav-link <?php
                                        if ($current_page =='admin_home.php') echo 'active'; ?>" href="admin_home.php">Home</a>
                              </li>
                              <li class="nav-item">
                                   <a class="nav-link <?php
                                        if ($current_page =='room_directory.php') echo 'active'; ?>" href="room_directory.php">Room Directory</a>
                              </li>
                              <li class="nav-item">
                                   <a class="nav-link <?php
                                        if ($current_page =='booking.php') echo 'active'; ?>" href="booking.php">Booking</a>                     
                              </li>
                         </ul>
                    </div>
               </div>
          </nav>
     </div>
     <div class="container-fluid">
<?php 
}else{
    header("Location: ../index.php?error=cannot get in");
    exit();
}
?>