<?php 
    require_once('header.php') ;

    $error='';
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
            $error="something wrong";
        }
    }

?>
    <p>Check In: <?php echo $_SESSION['check_in_date']; ?></p>
    <p>Check Out: <?php echo $_SESSION['check_out_date']; ?></p>
    <p>Categories: <?php echo $_SESSION['categories']; ?></p>
    <p>Room ID: <?php echo $_SESSION['room_id']; ?></p>
    <div class="container">
        <form id="search_form" action="../../backend/check_availability.php" method="post">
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
            <button type="submit">Search</button>
        </form>
        
        <form id="booking" action="" method="post">
            <input type="hidden" id="check_in_date_hidden" name="check_in_date">
            <input type="hidden" id="check_out_date_hidden" name="check_out_date">
            <input type="hidden" id="categories_hidden" name="categories">
            <div id="availableRooms" class="container">
            </div>

            <input type="submit" class="btn btn-primary" value="submit">

        </form>
    </div>
    
<script>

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
</script>
<?php require_once('footer.php') ?>