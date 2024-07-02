<?php 
    require_once('header.php'); 
    include('../../backend/db_conn.php');
?>
    <?php 
        if(isset($_GET['error'])){
            echo '<div class="alert alert-danger">'.$_GET['error'].'</div>';
        }elseif(isset($_GET['success'])){
            echo '<div class="alert alert-success">'.$_GET['success'].'</div>';
        } 
    ?>
    <img src="../image/lounge.jpg" class="img-fluid" alt="Hotel Lounge" >
    <form action="../../backend/check_availability.php" method="post">
        <input type="hidden" name="page" value="home.php">
        <label for="check_in_date">Check-in Date:</label>
        <input type="date" id="check_in_date" name="check_in_date" required>
        <label for="check_out_date">Check-Out Date:</label>
        <input type="date" id="check_out_date" name="check_out_date" required>
        <div class="form-group">
            <label for="categories">categories:</label>
            <select class="form-control" name="categories" id="categories">
                <option value="" selected disabled hidden>Choose Room Type</option>
                <option value="Single">Single</option>
                <option value="Double">Double</option>
                <option value="Twin">Twin</option>
            </select>
        </div>
        <?php if (!empty($error)) { ?>
            <p class="text-danger"><?php echo htmlspecialchars($error); ?></p>
        <?php } ?>
        <button type="submit" class="btn btn-secondary mt-3">Booking</button>
    </form>
    
    <div class="card-group d-flex">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Card title</h5>
                <p class="card-text">Secure</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Card title</h5>
                <p class="card-text">Convinient</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body justidy-align-items-center">
                <h5 class="card-title">Card title</h5>
                <p class="card-text">Idk yet</p>
            </div>
        </div>
    </div>


<?php include('footer.php'); ?>