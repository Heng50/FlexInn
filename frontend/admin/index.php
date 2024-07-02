<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../css/main.min.css">
</head>
<body>
    <div class="container-fluid d-flex vh-100 bg-primary">
        <div class="row justify-content-center align-self-center w-100">
            <div class="col-md-6">
                <form action="../../backend/admin/admin_login.php" method="post" class="p-4 border rounded-3 bg-secondary">
                <h2 class="mb-4 text-center">Admin</h2>

                <div class="mb-3">
                    <label for="">Username:</label>
                    <input type="text" name="username" class="form-control">
                </div>
                
                <div class="mb-3">
                    <label for="">Password:</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success">Login</button>                
                </div>


                <?php if (isset($_GET['error'])) { ?>

                    <p class="text-danger mt-3"><?php echo $_GET['error']; ?></p>

                <?php } ?> 
                </form>                
            </div>

        </div>
    </div>
</body>
</html>