<?php
    ob_start();
    require_once 'header.php';

    if($_SERVER['REQUEST_METHOD']=='POST'){
        if(isset($_POST['room_id'])){
            function validate($data){
                $data=trim($data);  //ignore the space between front and end
                $data=stripslashes($data); // ignore '/'
                $data=htmlspecialchars($data);  //
                return $data;
            }

            $_SESSION['room_id'] = validate($_POST['room_id']);
            // $_SESSION['error']=$_SESSION['room_id'];
            header('Location: payment_detail.php');
            exit();
        }else{
            $_SESSION['error']="something went wrong";

        }
    }
?>
<div class="container-lg">
    <form action="../../backend/check_availability.php" method="post">
            <input type="hidden" name="page" value="room_selection.php"> 

            <div class="row align-items-center bg-secondary rounded p-3 mb-4 mt-5"> 
                <div class="col-md-4">
                    <div class="d-flex align-items-center">
                        <label for="check_in_date" class="text-white me-2 fw-bold">Check-in Date:</label>
                        <input type="date" id="check_in_date" name="check_in_date" value="<?php echo $_SESSION['check_in_date'];?>" class="p-2 rounded-3 fw-bold" required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="d-flex align-items-center">
                        <label for="check_out_date" class="text-white me-2 fw-bold">Check-Out Date:</label>
                        <input type="date" id="check_out_date" name="check_out_date" value="<?php echo $_SESSION['check_out_date'];?>" class="p-2 rounded-3 fw-bold" required>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="d-flex align-items-center">
                        <label for="categories" class="text-white me-2 fw-bold">Categories:</label>
                        <select class="form-control p-2 rounded-3 text-center fw-bold" name="categories" id="categories" value="<?php echo $_SESSION['check_out_date'];?>">
                            <option value="" selected disabled hidden>Choose Room Type</option>
                            <option value="Single" <?php if($_SESSION['categories'] == "Single") echo "selected"; ?> class="fw-bold">Single</option>
                            <option value="Double" <?php if($_SESSION['categories'] == "Double") echo "selected"; ?> class="fw-bold">Double</option>
                            <option value="Twin" <?php if($_SESSION['categories'] == "Twin") echo "selected"; ?> class="fw-bold">Twin</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="d-flex justify-content-center">
                        <button type="submit" class="btn btn-accent text-white fw-bold"><i class="bi bi-search"></i> Search</button>
                    </div>
                </div>
            </div>
        </form>

        <?php 
            if(isset($_SESSION['error'])){
                echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>';
                unset($_SESSION['error']);
            }elseif(isset($_GET['error'])){
                echo '<div class="alert alert-danger">'.$_GET['error'].'</div>';
            }
        ?>
            
            <?php
                if(isset($_SESSION['available_rooms']) && count($_SESSION['available_rooms']) > 0 ){
                    foreach($_SESSION['available_rooms'] as $room){
                        ?>
                        <form id="booking" action="room_selection.php" method="post">
                            <input type="hidden" id="check_in_date_hidden" name="check_in_date">
                            <input type="hidden" id="check_out_date_hidden" name="check_out_date">
                            <input type="hidden" id="categories_hidden" name="categories">
                            <div class="card mt-3 shadow rounded-4">
                                <div class="row no-gutters">
                                    <div class="col-md-4 d-flex justify-content-center align-items-center">
                                        <img src="../image/room_image/<?php echo $room['image_name']; ?>" alt="Room Image" class="img-fit rounded-3">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <input type="hidden" name="room_id" value="<?php echo $room['room_id']; ?>">

                                            <h3>Room <?php echo $room['room_number']; ?></h3>

                                            <p><b>Room Type:</b> <?php echo $room['categories']; ?></p>

                                            <p><b>Price: </b>RM <?php echo number_format($room['price_per_night'],2); ?></p>

                                            <p class="card-text"><b>Room Detail: </b><br><?php echo htmlspecialchars($room['room_detail']); ?></p>

                                            <button type="submit" class="btn btn-accent text-white fw-bold" style="position: absolute; bottom: 16px; right: 25px;">Select</button>
                                        </div>
                                    </div>
                            </div>
                        </div>
                        </form>
                        <?php
                    }
                }else{
                    ?>
                    <h2>No room available</h2>
                    <?php
                }
            ?>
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
<?php require_once 'footer.php'; ?>