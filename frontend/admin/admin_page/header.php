<?php 
session_start();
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