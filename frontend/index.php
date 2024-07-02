<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../css/main.min.css">
    <style>
    </style>
</head>
<body >
    <div class="container-fluid d-flex vh-100 bg-primary">
        <div class="row justify-content-center align-self-center w-100">
            <div class="col-md-5">
                <form action="../backend/login.php" method="post" class="p-4 border rounded-3 bg-secondary shadow-lg">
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
                        <button type="submit" class="btn btn-accent">Login</button>
                    </div>

                    
                    <p class="mt-3 text-center">Don't have account? <a href="sign_up.php">Sign Up</a></p>
                    
                </form>
            </div>
        </div>
    </div>
    
</body>
</html>