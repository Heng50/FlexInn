<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../css/main.min.css">
    <link rel="stylesheet" href="../../node_modules/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="icon" href="../image/Logo-head.svg" type="image/svg+xml">
    <style>
        body {
            background-image: url('../image/background.svg');
            background-size: cover; /* Adjust as needed */
            background-repeat: no-repeat;
            background-position: center center;
        }
    </style>
</head>
<body>
    <div class="container-fluid d-flex vh-100 shadow justify-content-center align-items-center">
        <div class="card bg-primary border border-secondary border-4 shadow rounded-4" style="width: 35%;">
            <div class="card-body">
                <form action="../../backend/admin/admin_login.php" method="post" class="p-4 border rounded-3 bg-secondary">
                <h2 class="mb-4 text-center text-white">Admin</h2>

                <div class="input-group mb-3">
                    <span class="input-group-text" id="username"><i class="bi bi-person-fill"></i></span>
                    <input type="text" name="username" id="username" class="form-control" placeholder="Enter your username" aria-describedby="username">
                </div>
                
                <div class="input-group mb-3">
                    <span class="input-group-text" id="password"><i class="bi bi-key-fill"></i></span>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" aria-describedby="password">
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-accent h6 mt-2">Login</button>                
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