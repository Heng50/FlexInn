<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <style>
        body{
            background-color: #f2f2f2;
        }

        .form-container{
            background-color: #fff;
            border: 1px solid #ddd;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .btn-primary{
            background-color: #116BE0;
            border-color: #116BE0;
        }
    </style>
</head>
<body>
    <div class="container-fluid d-flex vh-100">
        <div class="row justify-content-center align-self-center w-100">
            <div class="col-md-6">
                <form action="../backend/Register.php" method="post" class="p-4 border rounded-3">
                <h2 class="text-center">Sign Up</h2>

                <?php 
                    if(isset($_GET['error'])){
                        echo '<div class="alert alert-danger">'.$_GET['error'].'</div>';
                    }elseif(isset($_GET['success'])){
                        echo '<div class="alert alert-success">'.$_GET['success'].'</div>';
                    } 
                ?>  
                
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