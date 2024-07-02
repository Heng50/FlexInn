<?php 
    include('../../../backend/db_conn.php');
    require_once('header.php');
    $query =  "SELECT room_id, room_number, image_name, room_detail, categories, price_per_night FROM rooms";
    $result = mysqli_query($conn, $query);
    
?>

    <button class="btn btn-success mt-4" data-bs-toggle="modal" data-bs-target="#add_room">
        add room
    </button>

    <div class="modal fade" id="add_room" tab-index="-1" aria-labelledby="modal-title" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal-title">Add Room</h4>
                </div>
                <div class="modal-body">
                    <form action="../../../backend/admin/add_room.php" method="post" enctype="multipart/form-data">
                        <label for="room_number" class="form-label">Room Number</label>
                        <input type="text" name="room_number" id="room_number" class="form-control" placeholder="Enter new room name" required>

                        <label for="room_image" class="form-label">Room Image</label>
                        <input type="file" name="room_image" id="room_image" class="form-control" accept="image/*" required>

                        <label for="room_detail" class="form-label">Room detail:</label>               
                        <textarea name="room_detail" id="room_detail" rows="4" class="form-control" required></textarea>     

                        <label for="categories" class="form-label">Room Category</label>
                        <select name="categories" id="categories" class="form-select" required>
                            <option value="single">Single</option>
                            <option value="double">Double</option>
                            <option value="twin">twin</option>
                        </select>

                        <label for="price_per_night" class="form-label">Price Per Night</label>
                        <input type="number" name="price_per_night" id="price_per_night" class="form-control" required>
                </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-success" data-bs-dismiss="modal" aria-label="close">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
            </div>
        </div>
    </div>

    <?php 
        if(isset($_GET['error'])){
            echo '<div class="alert alert-danger">'.$_GET['error'].'</div>';
        }elseif(isset($_GET['success'])){
            echo '<div class="alert alert-success">'.$_GET['success'].'</div>';
        } 
    ?>


    <div class="modal fade" id="edit_room_modal" tabindex="-1" aria-labelledby="edit_room_modal_label" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="edit_room_modal_label">Edit Room</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="edit_room_form" action="../../../backend/admin/update_room.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="room_id" id="room_id">
                        <div class="mb-3">
                            <label for="room_number" class="form-label">Room Number:</label>
                            <input type="text" class="form-control" name="room_number" id="room_number" required>
                        </div>

                        <div class="mb-3">
                            <label for="room_image" class="form-label">Room Image:</label>
                            <input type="file" class="form-control" name="room_image" id="room_image" accept="image/*">
                            <img src="" alt="Current_room_image" id="current_ri" style="max-width: 100px; display:none;">
                        </div>

                        <div class="mb-3">
                            <label for="room_detail" class="form-label">Room Detail:</label>
                            <input type="text" name="room_detail" id="rd" class="form-control" rows="4" required>
                        </div>

                        <div class="mb-3">
                            <label for="categories" class="form-label">Categories:</label>
                            <select class="form-control" name="categories" id="categories" required>
                                <option value="single">Single</option>
                                <option value="double">Double</option>
                                <option value="twin">Twin</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="ppn" class="form-label">Price Per Night</label>
                            <input type="number" class="form-control" name="price_per_night" id="ppn" required>
                        </div>
                        <button type="submit" class="btn btn-accent text-white ">Save Changes</button>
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
                    <th>Room Image</th>
                    <th>Room Detail</th>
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
                            echo "<td><img src='../../../frontend/image/room_image/".htmlspecialchars($row['image_name'])."' alt='Room Image' width='100'></td>";
                            echo "<td>".htmlspecialchars($row['room_detail'])."</td>";
                            echo "<td>".htmlspecialchars($row['categories'])."</td>";
                            echo "<td>".htmlspecialchars($row['price_per_night'])."</td>";
                            echo "<td>
                                <button class='btn btn-accent text-white' data-bs-toggle='modal' data-bs-target='#edit_room_modal' 
                                data-room-id='".$row['room_id']."' data-room-number='".$row['room_number']."' 
                                data-room-image='".$row['image_name']."' data-room-detail='".$row['room_detail']."'
                                data-categories='".$row['categories']."' data-price='".$row['price_per_night']."'>
                                Edit</button>

                                <a href='../../../backend/admin/delete_room.php?room_id=".$row['room_id']."' class='btn btn-accent text-white'>Delete</a>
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
            var room_image = button.getAttribute('data-room-image');
            var room_detail = button.getAttribute('data-room-detail');
            var categories = button.getAttribute('data-categories');
            var price = button.getAttribute('data-price');

            var modal = edit_room_modal;
            modal.querySelector('#room_id').value = room_id;
            modal.querySelector('#room_number').value = room_number;
            modal.querySelector('#categories').value = categories;
            modal.querySelector('#rd').value = room_detail;
            modal.querySelector('#ppn').value = price;

            var currentImage = modal.querySelector('#current_ri');
            if (room_image) {
                currentImage.src = '../../../frontend/image/room_image/' + room_image;
                currentImage.style.display = 'block';
            } else {
                currentImage.style.display = 'none';
            }
        });
    });
</script>
<?php require_once('footer.php'); ?>