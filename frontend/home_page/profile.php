<?php
    require_once 'header.php';
    include '../../backend/db_conn.php' ;
    if(!isset($_SESSION['user_id'])){
        header("location:../index.php");
        exit();
    }
    $id = $_SESSION['user_id'];
    $sql = "SELECT * FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
?>
<main>
    <div class="container-lg">
        <h2 class="text-center">Profile</h2>
        <?php 
            if(isset($_GET['error'])){
                echo '<div class="alert alert-danger">'.$_GET['error'].'</div>';
            }elseif(isset($_GET['success'])){
                echo '<div class="alert alert-success">'.$_GET['success'].'</div>';
            }
        ?>
        <div class="card mb-3 rounded-4 shadow bg-primary">
            <div class="card-body ms-5 me-5">       
                <table class="table table-striped rounded-4 overflow-hidden shadow-sm" style="font-size: 18px">
                    <tr>
                        <td class="fw-bold text-start bg-secondary text-white">Username</td>
                        <td class="fw-bold bg-secondary text-white">:</td>
                        <td class="text-start"><?php echo htmlspecialchars($user['username']); ?>
                    </tr>
                    <tr>
                        <td class="fw-bold text-start bg-secondary text-white">Email</td>
                        <td class="fw-bold bg-secondary text-white">:</td>
                        <td class="text-start"><?php echo htmlspecialchars($user['email']); ?>
                    </tr>
                    <tr>
                        <td class="fw-bold text-start bg-secondary text-white">First Name</td>
                        <td class="fw-bold bg-secondary text-white">:</td>
                        <td class="text-start"><?php echo htmlspecialchars($user['first_name']); ?>
                    </tr>
                    <tr>
                        <td class="fw-bold text-start bg-secondary text-white">Last Name</td>
                        <td class="fw-bold bg-secondary text-white">:</td>
                        <td class="text-start"><?php echo htmlspecialchars($user['last_name']); ?>
                    </tr>
                    <tr>
                        <td class="fw-bold text-start bg-secondary text-white">Phone Number</td>
                        <td class="fw-bold bg-secondary text-white">:</td>
                        <td class="text-start"><?php echo htmlspecialchars($user['phone_number']); ?>
                    </tr>
                </table>

                <div class="d-flex justify-content-center">
                    <button type="button" class="btn btn-accent h6" data-bs-toggle="modal" data-bs-target="#edit_profile"
                    data-user-id="<?php echo $user['user_id']; ?>"
                    data-username="<?php echo $user['username']; ?>"
                    data-email="<?php echo $user['email']; ?>"
                    data-first-name="<?php echo $user['first_name']; ?>"
                    data-last-name="<?php echo $user['last_name']; ?>"
                    data-phone-number="<?php echo $user['phone_number']; ?>"
                    > <i class="bi bi-pencil-square"></i> Edit Profile</button>                    
                </div>
            </div>
        </div>


        <div class="modal fade" id="edit_profile" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="edit_profile" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="edit_profile">Edit Profile</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="../../backend/update_profile.php" method="post">
                            <input type="hidden" name="user_id" id="user_id">
                            <div class="mb-3">
                                <label for="username" class="form-label fw-bold">Username: </label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">Email: </label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>

                            <div class="mb-3">
                                <label for="first_name" class="form-label fw-bold">First Name: </label>
                                <input type="text" class="form-control" id="first_name" name="first_name" required>
                            </div>

                            <div class="mb-3">
                                <label for="last_name" class="form-label fw-bold">Last Name: </label>
                                <input type="text" class="form-control" id="last_name" name="last_name" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone_number" class="form-label fw-bold">Phone Number: </label>
                                <input type="text" class="form-control" id="phone_number" name="phone_number" required>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-accent text-white h6">Save Changes</button>
                            </div>

                        </form>                        
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var editProfileModal = document.getElementById('edit_profile');
            editProfileModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget
                var user_id = button.getAttribute('data-user-id');
                var username = button.getAttribute('data-username');
                var email = button.getAttribute('data-email');
                var first_name = button.getAttribute('data-first-name');
                var last_name = button.getAttribute('data-last-name');
                var phone_number = button.getAttribute('data-phone-number');

                var modal = this;
                modal.querySelector('#user_id').value = user_id;
                modal.querySelector('#username').value = username;
                modal.querySelector('#email').value = email;
                modal.querySelector('#first_name').value = first_name;
                modal.querySelector('#last_name').value = last_name;
                modal.querySelector('#phone_number').value = phone_number;
            });            
        });

    </script>
</main>
<?php include 'footer.php'; ?>