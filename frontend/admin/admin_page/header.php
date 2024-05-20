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
    <link rel="stylesheet" href="../../../css/bootstrap.min.css">
</head>
<body>
    <div class="col-md-12">
        <h1>Hello, <?php echo $_SESSION['admin_name']; ?></h1>

        <div class="row">
               <div class="col-md-12">
                    <nav>
                         <ul class="nav nav-tabs mt-4">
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
                    </nav>
               </div>
          </div>

        <a href="../../../backend/admin/admin_logout.php">Logout</a>
    </div>
</body>
</html>
<?php 
}else{
    header("Location: ../index.php?error=cannot get in");
    exit();
}
?>