<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
            <div class="col-md-5">
                <form action="../backend/login.php" method="post" class="p-4 border rounded-3">
                    <h2 class="text-center">Login</h2>
                    <?php 
                    if(isset($_GET['error'])){
                        echo '<div class="alert alert-danger">'.$_GET['error'].'</div>';
                    }elseif(isset($_GET['success'])){
                        echo '<div class="alert alert-success">'.$_GET['success'].'</div>';
                    }           
                    ?> 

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