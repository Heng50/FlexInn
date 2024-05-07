<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form action="../backend/Register.php" method="post" class="p-4 border rounded-3">
                <h2>Sign Up</h2>

                <?php if (isset($_GET['error'])) { ?>

                    <p class="text-danger mb-3"><?php echo $_GET['error']; ?></p>

                <?php } ?>
                
                
                
                <div class="mb-3">
                    <label for="username" class="form-label">Username:</label>
                    <input type="text" id="username" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>
                
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password: </label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                </div>
                
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Sign up</button>
                </div>

                <p class="mt-3 text-center">Already have account? <a href="index.php">login</a></p>
                </form>
            </div>
        </div>
    </div>
    
</body>
</html>