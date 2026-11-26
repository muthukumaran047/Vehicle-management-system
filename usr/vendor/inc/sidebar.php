<?php
            $aid=$_SESSION['u_id'];
            $ret="select * from tms_user where u_id=?";
            $stmt= $mysqli->prepare($ret) ;
            $stmt->bind_param('i',$aid);
            $stmt->execute() ;//ok
            $res=$stmt->get_result();
            //$cnt=1;
            while($row=$res->fetch_object())
        {
        ?>

            <ul class="sidebar navbar-nav">
                  <li class="nav-item active">
                    <a class="nav-link" href="user-dashboard.php">
                      <i class="fas fa-fw fa-tachometer-alt"></i>
                      <span>Dashboard</span>
                    </a>
                  </li>
                  
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-fw fa-user"></i>
                      <span>My Profile</span>
                    </a>

                    <div class="dropdown-menu" aria-labelledby="pagesDropdown">
                      <h6 class="dropdown-header"><?php echo $row->u_fname;?> <?php echo $row->u_lname;?></h6>
                      <a class="dropdown-item" href="user-view-profile.php">View</a>
                      <a class="dropdown-item" href="user-update-profile.php"></a>
                      <a class="dropdown-item" href="user-change-pwd.php"></a>
                    </div>
                  </li>

                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-fw fa-bus"></i>
                      <span>Vehicles</span>
                    </a>

                    <div class="dropdown-menu" aria-labelledby="pagesDropdown">
                      <h6 class="dropdown-header">Available Vehicles:</h6>
                      <a class="dropdown-item" href="usr-book-vehicle.php">View</a>
                    </div>
                  </li>

                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-fw fa-book"></i>
                      <span>Bookings</span>
                    </a>

                    <div class="dropdown-menu" aria-labelledby="pagesDropdown">
                      <h6 class="dropdown-header">Bookings:</h6>
                      <a class="dropdown-item" href="user-add-booking.php">Add</a>
                      <a class="dropdown-item" href="user-view-booking.php">View</a>
                      <a class="dropdown-item" href="user-manage-booking.php">Manage</a>
                    </div>
                  </li>
                
                  <li class="nav-item">
                    <a class="nav-link" href="user-give-feedback.php">
                      <i class="fas fa-fw fa-comments"></i>
                      <span>Feedbacks</span></a>
                  </li>
                  
                </ul>

                <style>
  /* Sidebar background */
.sidebar {
    background-color: #07294d; /* Dark blue */
}

/* Sidebar links */
.sidebar .nav-link {
    color: #ffffff; /* White text */
}

/* Sidebar hover effect */
.sidebar .nav-link:hover {
    background-color: #004c8c; /* Darker blue */
}

/* Active link */
.sidebar .nav-item.active .nav-link {
    background-color: #004c8c; /* Darker blue for active */
}

/* Dropdown background */
.sidebar .dropdown-menu {
    background-color: #07294d; /* Dark blue */
    border-color: #004c8c; /* Darker blue border */
}

/* Dropdown items - remove background hover effect */
.sidebar .dropdown-item {
    background-color: transparent !important; /* No background change */
    color: white !important; /* Default text color */
}

/* Dropdown text hover effect - yellow */
.sidebar .dropdown-item:hover {
    color: #FFD700 !important; /* Yellow text on hover */
    background-color: transparent !important; /* No background change */
}

/* Active dropdown item (Remains yellow when clicked) */
.sidebar .dropdown-item:active, 
.sidebar .dropdown-item:focus {
    color: #FFD700 !important; /* Yellow text */
    background-color: transparent !important; /* No background change */
}

</style>

<?php }?>