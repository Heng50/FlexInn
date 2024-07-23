<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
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
<body class="bg-primary">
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

    <div class="container-fluid d-flex vh-100 justify-content-center align-items-center">
        <div class="card bg-primary border border-secondary border-4 shadow rounded-4" style="width:35%;">
            <div class="card-body">
                <form action="../backend/Register.php" method="post">
                <h2 class="text-center text-secondary mt-3 mb-3">Sign Up</h2>
                
                <div class="input-group mb-3">
                    <span class="input-group-text" id="username"><i class="bi bi-person-fill"></i></span>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Enter the new username" aria-describedly="username" required>
                </div>
                <div class="input-group mb-3">
                    <span class="input-group-text" id="email"><i class="bi bi-envelope-fill"></i></span>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter the new E-mail" aria-describedly="email" required>
                </div>
                
                
                <div class="input-group mb-3">
                    <span class="input-group-text" id="password"><i class="bi bi-key-fill"></i></span>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter the new password" aria-describedly="password" required>
                </div>
                
                <div class="input-group mb-3">
                    <span class="input-group-text" id="confirm_password"><i class="bi bi-key"></i></span>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Enter the confirm password" aria-describedly="confirm_password" required>
                </div>
                
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-accent fw-bold mt-3" style="font-size: 20px">Sign up</button>
                </div>

                <p class="mt-3 text-center text-secondary fw-bold">Already Have Account? <a href="index.php" class="text-secondary">Login</a></p>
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