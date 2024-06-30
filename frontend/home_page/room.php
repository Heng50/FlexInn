<?php 
    require_once('header.php'); 
    include('../../backend/db_conn.php');
    $query = "SELECT * FROM rooms";
    $result = mysqli_query($conn, $query);
?>
<div class="overflow">
<?php
    if($result){
        while($row = mysqli_fetch_assoc($result)){
            echo '<div class="card mt-3">';
            echo '<div class="row g-0">';
            echo '<div class="col-md-4">';
            echo '<img src="../image/room_image/'.htmlspecialchars($row['image_name']).'" class="img-thumbnail rounded-start" alt="Room image">';
            echo '</div>';
            echo '<div class="col-md-8 bg-light">';
            echo '<div class="card-body">';
            echo '<h3 class="card-title">'.htmlspecialchars($row['room_number']).'</h3>';
            echo '<p class="card-text">Categories: '.htmlspecialchars($row['categories']).'</p>';
            echo '<p class="card-text">Room Detail: <br>'.htmlspecialchars($row['room_detail']).'</p>';
            echo '<p class="card-text">Price Per Night: $'.htmlspecialchars($row['price_per_night']).'</p>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
    }else{
        echo 'No rooms found';
    }
?>


<?php include('footer.php'); ?>