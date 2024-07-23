<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../css/main.min.css">
    <link rel="stylesheet" href="../node_modules/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="icon" href="image/Logo-head.svg" type="image/svg+xml">
    
    <style>
        body {
            background-image: url('image/background.svg');
            background-size: cover; /* Adjust as needed */
            background-repeat: no-repeat;
            background-position: center center;
        }
    </style>
</head>
<body>
<div class="toast-container top-0 start-50 translate-middle-x">
    <?php 
    if(isset($_GET['error'])){
        echo '
        <div id="errorToast" class="toast align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="5000">
            <div class="d-flex">
                <div class="toast-body">
                    ' . htmlspecialchars($_GET['error']) . '
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>';
    } elseif(isset($_GET['success'])){
        echo '
        <div id="successToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="5000">
            <div class="d-flex">
                <div class="toast-body">
                    ' . htmlspecialchars($_GET['success']) . '
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>';
    }
    ?> 
</div>
    
    <div class="container-fluid d-flex vh-100 shadow justify-content-center align-items-center">
        <div class="card bg-primary border border-secondary border-4 shadow rounded-4" style="width: 35%;">
            <div class="card-body">
                <form action="../backend/login.php" method="post" class="">
                    <h2 class="text-center mt-3 mb-3 text-secondary">Login</h2>
                    
                    <div class="input-group mb-3">
                        <!-- <label for="username" class="form-label fw-bold">Username :</label> -->
                        <span class="input-group-text" id="username"><i class="bi bi-person-fill"></i></span>
                        <input type="text" name="username" id="username" placeholder="Enter the username" class="form-control" aria-describedby="username">
                    </div>

                    <div class="input-group mb-3">
                        <!-- <label for="password" class="form-label text-white fw-bold">Password :</label> -->
                        <span class="input-group-text" id="password"><i class="bi bi-key-fill"></i></span>
                        <input type="password" name="password" id="password" placeholder="Enter the password" class="form-control" aria-describedly="username">
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-accent fw-bold mt-3" style="font-size: 20px">Login</button>                        
                    </div>


                    
                    <p class="mt-3 text-center text-secondary fw-bold">Don't have account? <a href="sign_up.php" class="text-secondary">Sign Up</a></p>
                    
                </form>

            </div>
        </div>
    </div>
    <script src="../node_modules/@popperjs/core/dist/umd/popper.min.js"></script>
    <script src="../node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize and show toast if exists
            var errorToastEl = document.getElementById('errorToast');
            if (errorToastEl) {
                var errorToast = new bootstrap.Toast(errorToastEl);
                errorToast.show();
            }
            
            var successToastEl = document.getElementById('successToast');
            if (successToastEl) {
                var successToast = new bootstrap.Toast(successToastEl);
                successToast.show();
            }
        });
    </script>
</body>
</html>