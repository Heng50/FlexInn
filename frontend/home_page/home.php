<?php require_once('header.php'); ?>

    <img src="../image/lounge.jpg" class="img-fluid" alt="Hotel Lounge" >
    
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
    <button class="btn btn-primary mt-3" onclick="window.location.href ='room_selection.php'">Booking</button>

<?php include('footer.php'); ?>