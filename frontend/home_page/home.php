<?php 
    require_once 'header.php'; 
    include '../../backend/db_conn.php';
?>
<main>
    <div class="container-lg">
        <?php 
            if(isset($_GET['error'])){
                echo '<div class="alert alert-danger">'.$_GET['error'].'</div>';
            }elseif(isset($_GET['success'])){
                echo '<div class="alert alert-success">'.$_GET['success'].'</div>';
            } 
        ?>
    </div>

    <div class="container-img" style="height: 40vh;">
        <img src="../image/lounge.jpg" alt="Hotel Lounge">
        <div class="center">
            <h2 class="text-white h1 bg-accent rounded-4 p-2">Convinient, Flexible.</h1>
        </div>
        <div class="bottom-center">
            <form action="../../backend/check_availability.php" method="post">
                <div class="row align-items-center bg-secondary rounded-4 p-4">
                
                    <div class="col-md-4">
                        <div class="d-flex justify-content-start align-items-center">
                            <label for="check_in_date" class="text-white fw-bold me-2">Check-in Date:</label>
                            <input type="date" id="check_in_date" name="check_in_date" class="p-2 rounded-4 fw-bold" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex justify-content-start align-items-center">
                            <label for="check_out_date" class="text-white fw-bold me-2">Check-Out Date:</label>
                            <input type="date" id="check_out_date" name="check_out_date" class="p-2 rounded-4 fw-bold" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex align-items-center pe-2">
                            <label for="categories" class="text-white fw-bold me-2">Categories:</label>
                            <select class="form-control p-2 rounded-4 text-center fw-bold" name="categories" id="categories">
                                <option value="" class="fw-bold" selected disabled hidden>Choose Room Type</option>
                                <option value="Single" class="fw-bold">Single</option>
                                <option value="Double" class="fw-bold">Double</option>
                                <option value="Twin" class="fw-bold">Twin</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn btn-accent rounded-4 fw-bold">Booking</button>
                        </div>
                    </div>                  
                    <input type="hidden" name="page" value="home.php">
                </div>
            </form>                 
        </div>
    </div>
        
    <section id="our_system" class="mt-5 border-top">
        <div class="container-lg" style="margin-top: 20px">
            <h2 class="text-decoration-underline text-center">Our System</h2>
            <div class="card-group d-flex p-3 bg-accent rounded-4">
                <div class="card bg-secondary text-white rounded-4 me-3">
                    <div class="card-body text-center">
                        <i class="bi bi-shield-check h3"></i>
                        <h5 class="card-title mt-2">Secure</h5>
                        <p class="card-text">Your data is protected with top-tier security measures.</p>
                    </div>
                </div>
                <div class="card bg-secondary text-white rounded-4 me-3">
                    <div class="card-body text-center">
                        <i class="bi bi-check-circle h3"></i>
                        <h5 class="card-title mt-2">Convinient</h5>
                        <p class="card-text">Effortless booking process for a hassle-free experience.</p>
                    </div>
                </div>
                <div class="card bg-secondary text-white rounded-4">
                    <div class="card-body text-center">
                        <i class="bi bi-person-check h3"></i>
                        <h5 class="card-title mt-2">User-Friendly</h5>
                        <p class="card-text">Intuitive and easy to navigate.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<script>
    // Get today's date in YYYY-MM-DD format
    const today = new Date().toISOString().split('T')[0];

    // Set the min attribute for the date inputs
    document.getElementById('check_in_date').setAttribute('min', today);
    document.getElementById('check_out_date').setAttribute('min', today);
</script>
<?php include 'footer.php'; ?>