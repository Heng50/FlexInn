<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <form action="../../backend/admin/admin_login.php" method="post">
        <h2 class="mb-4">Admin</h2>

        <div class="form-group">
            <label for="">Username:</label>
            <input type="text" name="username" class="form-control">
        </div>
        
        <div class="form group">
            <label for="">Password:</label>
            <input type="password" name="password" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Login</button>

        <?php if (isset($_GET['error'])) { ?>

            <p class="text-danger mt-3"><?php echo $_GET['error']; ?></p>

        <?php } ?> 
        </form>
    </div>
    
</body>
</html>