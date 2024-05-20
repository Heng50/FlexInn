<?php require_once('header.php'); ?>
    <div class="container mt-4">
        <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link 
            <?php if($current_page =='view_booking.php') echo 'active'?>" 
            href="#" onclick="show_viewing()">View</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="show_management()">Management</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="show_report()">Report</a>
        </li>
        </ul>
        <div class="tab-content mt-3">
            <div id="viewing">
                <p>this is view</p>
            </div>
            <div id="management" style="display:none;">
                <p>this is management</p>
            </div>

            <div id="report" style="display:none;">
                <p>this is report</p>
            </div>
        </div>
        
    </div>
    

<script>
    
    function show_viewing(){
        document.getElementById("viewing").style.display = "block";
        document.getElementById("management").style.display = "none";
        document.getElementById("report").style.display = "none";
    }

    function show_management(){
        document.getElementById("management").style.display = "block";
        document.getElementById("viewing").style.display = "none";
        document.getElementById("report").style.display = "none";
    }

    function show_report(){
        document.getElementById("management").style.display = "none";
        document.getElementById("viewing").style.display = "none";
        document.getElementById("report").style.display = "block";
    }
</script>
<?php require_once('footer.php'); ?>