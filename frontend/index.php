<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <div class="row justify-content center">
            <div class="col-md-5">
                <form action="../backend/login.php" method="post" class="p-4 border rounded-3">
                    <h2>login</h2>
                    <?php if (isset($_GET['error'])) { ?>

                        <p class="text-danger"><?php echo $_GET['error']; ?></p>

                    <?php } ?> 

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" id="username" placeholder="User Name" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" placeholder="Password" class="form-control">
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Login</button>
                    </div>

                    
                    <p class="mt-3 text-center">Don't have account? <a href="sign_up.php">Sign Up</a></p>
                    
                </form>
            </div>
        </div>
    </div>
    

    
</body>
</html>