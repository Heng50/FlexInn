<?php 
    require_once('header.php'); 
    include('../../../backend/db_conn.php');

    $query =  "SELECT room_id, room_number, categories, price_per_night FROM rooms";
    $result = mysqli_query($conn, $query);
    
?>

    <form action="../../../backend/admin/add_room.php" method="post">
        <label for="room_number">Room Number</label>
        <input type="text" name="room_number" id="room_number" placeholder="Enter new room name">

        <label for="categories">Room Category</label>
        <select name="categories" id="categories">
            <option value="single">Single</option>
            <option value="double">Double</option>
            <option value="twin">twin</option>
        </select>

        <label for="price_per_night">Price Per Night</label>
        <input type="number" name="price_per_night" id="price_per_night">

        <button type="submit">submit</button>
    </form>
    <?php 
        if(isset($_GET['error'])){
            echo '<div class="alert alert-danger">'.$_GET['error'].'</div>';
        }elseif(isset($_GET['success'])){
            echo '<div class="alert alert-success">'.$_GET['success'].'</div>';
        } 
    ?>
    <!-- <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#add_room">Add Room</button>
    <div class="modal-fade" id="add_room" tabindex="-1" aria-labelledby="add_roomlabel">
        <div>
            <div>
                <div>

                </div>
            </div>
        </div>
    </div> -->
    <div class="container mt-4">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Room Number</th>
                    <th>Categories</th>
                    <th>Price Per Night</th>
                    <th>Modification</th>
                </tr>
            </thead>  
            <tbody>
                <?php
                    if(!$result){
                        echo "No result found";
                    }else{
                        while($row = mysqli_fetch_assoc($result)){
                            echo "<tr>";
                            echo "<td>".$row['room_number']."</td>";
                            echo "<td>".$row['categories']."</td>";
                            echo "<td>".$row['price_per_night']."</td>";
                            echo "<td><a href='room_edit.php?id=".$row['room_id']."'>Edit</a></td>";
                            echo "</tr>";
                        }
                    }
                ?>
            </tbody>   
        </table>
    </div>

<?php require_once('footer.php'); ?>