<?php
    require_once('header.php');


    if($_SERVER['REQUEST_METHOD']=='POST'){
        if(isset($_POST['selected_room'])){
            function validate($data){
                $data=trim($data);  //ignore the space between front and end
                $data=stripslashes($data); // ignore '/'
                $data=htmlspecialchars($data);  //
                return $data;
            }

            $_SESSION['room_id'] = validate($_POST['selected_room']);
        
            header('Location: payment_detail.php');
            exit();
        }else{
            $_SESSION['error']="something went wrong";
        }
    }

?>
    <div class="container">
        <form action="../../backend/check_availability.php" method="post">
            <input type="hidden" name="page" value="room_selection.php">
            <label for="check_in_date">Check-in Date:</label>
            <input type="date" id="check_in_date" name="check_in_date" value="<?php echo $_SESSION['check_in_date'];?>" required>
            <label for="check_out_date">Check-Out Date:</label>
            <input type="date" id="check_out_date" name="check_out_date" value="<?php echo $_SESSION['check_out_date'];?>" required>
            <div class="form-group">
                <label for="categories">categories:</label>
                <select class="form-control" name="categories" id="categories" value="<?php echo $_SESSION['check_out_date'];?>">
                    <option value="" selected disabled hidden>Choose Room Type</option>
                    <option value="Single" <?php if($_SESSION['categories'] == "Single") echo "selected"; ?>>Single</option>
                    <option value="Double" <?php if($_SESSION['categories'] == "Double") echo "selected"; ?>>Double</option>
                    <option value="Twin" <?php if($_SESSION['categories'] == "Twins") echo "selected"; ?>>Twin</option>
                </select>
            </div>
            <?php 
                if(isset($_SESSION['error'])){
                    echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>';
                    unset($_SESSION['error']);
                }   
            ?>
            <button type="submit">Search</button>
        </form>
        
        <form id="booking" action="" method="post">
            <input type="hidden" id="check_in_date_hidden" name="check_in_date">
            <input type="hidden" id="check_out_date_hidden" name="check_out_date">
            <input type="hidden" id="categories_hidden" name="categories">
            
            <?php
                if(isset($_SESSION['available_rooms']) && count($_SESSION['available_rooms']) > 0 ){
                    foreach($_SESSION['available_rooms'] as $room){
                        ?>
                        <div class="room">
                            <h3>Room <?php echo $room['room_number']; ?></h3>
                            <p>Room Type: <?php echo $room['room_number']; ?></p>
                            <p>Price: <?php echo $room['price_per_night']; ?></p>
                            <p class="card-text">Room Detail: <br><?php echo htmlspecialchars($room['room_detail']); ?></p>
                            <input type="radio" name="selected_room" value="<?php echo $room['room_id']; ?>">
                        </div>
                        <?php
                    }
                }else{
                    ?>
                    <h2>No room available</h2>
                    <?php
                }
            ?>

            <input type="submit" class="btn btn-accent text-white" value="Proceed to payment">

        </form>
    </div>
    
<!-- <script>

    document.getElementById('search_form').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent form submission
        
        // Get form data
        var formData = new FormData(this);
        
        // Send AJAX request to check availability
        fetch('../../backend/check_availability.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById('availableRooms').innerHTML = data; // Display available rooms
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });
</script> -->
<?php require_once('footer.php') ?>