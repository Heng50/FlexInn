<?php 
    require_once('header.php'); 
    include('../../backend/db_conn.php');
    $query = "SELECT * FROM rooms";
    $result = mysqli_query($conn, $query);
?>
<div class="container-lg">
    <?php
        if($result){
            while($row = mysqli_fetch_assoc($result)){
                echo '<div class="card shadow mb-3 mt-2 bg-primary rounded-4">';
                echo '<div class="row">';
                echo '<div class="col-sm-4 d-flex justify-content-center align-items-center" style="height:200px;">';
                echo '<img src="../image/room_image/'.htmlspecialchars($row['image_name']).'" alt="Room image" class="img-fit rounded-3 shadow-sm">';
                echo '</div>';
                echo '<div class="col-sm-8">';
                echo '<div class="card-body">';
                echo '<h3 class="card-title">'.htmlspecialchars($row['room_number']).'</h3>';
                echo '<p class="card-text"><b>Categories:</b> '.htmlspecialchars($row['categories']).'</p>';
                echo '<p class="card-text"><b>Room Detail:</b> <br>'.htmlspecialchars($row['room_detail']).'</p>';
                echo '<p class="card-text"><b>Price Per Night: </b> RM '.htmlspecialchars($row['price_per_night']).'</p>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
        }else{
            echo 'No rooms found';
        }
    ?>
</div>

<?php include('footer.php'); ?>