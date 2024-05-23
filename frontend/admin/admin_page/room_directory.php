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


    <div class="modal fade" id="edit_room_modal" tabindex="-1" aria-labelledby="edit_room_modal_label" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="edit_room_modal_label">Edit Room</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="edit_room_form" action="../../../backend/admin/update_room.php" method="post">
                        <input type="hidden" name="room_id" id="room_id">
                        <div class="mb-3">
                            <label for="room_number" class="form-label">Room Number:</label>
                            <input type="text" class="form-control" name="room_number" id="room_number" required>
                        </div>
                        <div class="mb-3">
                            <label for="categories" class="form-label">Categories:</label>
                            <select class="form-control" name="categories" id="categories">
                                <option value="single">Single</option>
                                <option value="double">Double</option>
                                <option value="twin">Twin</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="ppn" class="form-label">Price Per Night</label>
                            <input type="number" class="form-control" name="price_per_night" id="ppn" required>
                        </div>
                        <button type="submit" class="btn btn-success">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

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
                            echo "<td>
                            <button class='btn btn-success' data-bs-toggle='modal' data-bs-target='#edit_room_modal' data-room-id='".$row['room_id']."' data-room-number='".$row['room_number']."' data-categories='".$row['categories']."' data-price='".$row['price_per_night']."'>
                            Edit</button>
                            <a href='../../../backend/admin/delete_room.php?room_id=".$row['room_id']."'>Delete</a>
                            </td>";
                            echo "</tr>";
                        }
                    }
                ?>
            </tbody>   
        </table>
    </div>

<script src="../../../js/bootstrap.min.js"></script>
<script src="../../../js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded',function(){
        var edit_room_modal = document.getElementById('edit_room_modal');
        edit_room_modal.addEventListener('show.bs.modal',function(event){
            var button = event.relatedTarget;
            var room_id = button.getAttribute('data-room-id');
            var room_number = button.getAttribute('data-room-number');
            var categories = button.getAttribute('data-categories');
            var price = button.getAttribute('data-price');

            var modal = edit_room_modal;
            modal.querySelector('#room_id').value = room_id;
            modal.querySelector('#room_number').value = room_number;
            modal.querySelector('#categories').value = categories;
            modal.querySelector('#ppn').value = price;
        });
    });
</script>
<?php require_once('footer.php'); ?>