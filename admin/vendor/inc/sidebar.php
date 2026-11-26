<ul class="sidebar navbar-nav">
      <li class="nav-item active">
        <a class="nav-link" href="admin-dashboard.php">
          <i class="fas fa-fw fa-tachometer-alt"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-fw fa-users"></i>
          <span>Users</span>
        </a>

        <div class="dropdown-menu" aria-labelledby="pagesDropdown">
          <h6 class="dropdown-header">My Users:</h6>
          <a class="dropdown-item" href="admin-add-user.php"></a>
          <a class="dropdown-item" href="admin-view-user.php">View</a>
          <a class="dropdown-item" href="admin-manage-user.php">Manage</a>
        </div>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-fw fa-id-card"></i>
          <span>Drivers</span>
        </a>

        <div class="dropdown-menu" aria-labelledby="pagesDropdown">
          <h6 class="dropdown-header">My Drivers:</h6>
          <a class="dropdown-item" href="admin-add-driver.php">Add</a>
          <a class="dropdown-item" href="admin-view-driver.php">View</a>
          <a class="dropdown-item" href="admin-manage-driver.php">Manage</a>
        </div>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-fw fa-bus"></i>
          <span>Vehicles</span>
        </a>

        <div class="dropdown-menu" aria-labelledby="pagesDropdown">
          <h6 class="dropdown-header">My Vehicles:</h6>
          <a class="dropdown-item" href="admin-add-vehicle.php">Add</a>
          <a class="dropdown-item" href="admin-view-vehicle.php">View</a>
          <a class="dropdown-item" href="admin-manage-vehicle.php">Manage</a>
        </div>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-fw fa-book"></i>
          <span>Bookings</span>
        </a>
        <div class="dropdown-menu" aria-labelledby="pagesDropdown">
          <h6 class="dropdown-header">Bookings:</h6>
         
          <a class="dropdown-item" href="admin-view-booking.php">View</a>
          <a class="dropdown-item" href="admin-manage-booking.php">Manage</a>
        </div>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="pagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-fw fa-comments"></i>
          <span>Feedbacks</span>
        </a>

        <div class="dropdown-menu" aria-labelledby="pagesDropdown">
          <a class="dropdown-item" href="admin-view-feedback.php">View</a>
          <a class="dropdown-item" href="admin-publish-feedback.php">Manage</a>
        </div>
        
      </li>
      
      <li class="nav-item">
         
      </li> 
     
    </ul>

 <style>

     /* Custom sidebar styles */
.sidebar {
    background-color: #8B0000; /* Dark red color */
}

/* Sidebar links */
.sidebar .nav-link {
    color: #ffffff; /* White color for text */
}

.sidebar .nav-link:hover {
    background-color: #B22222; /* Darker red for hover */
}

/* Active link */
.sidebar .nav-item.active .nav-link {
    background-color: #B22222; /* Dark red for active link */
}

/* Dropdown background */
.sidebar .dropdown-menu {
    background-color: #8B0000; /* Dark red color for dropdown */
    border-color: #B22222; /* Darker red border for dropdown */
}

/* Dropdown items hover */
.sidebar .dropdown-item:hover {
    background-color: #B22222; /* Dark red for hover effect */
    color: #ffffff; /* White text on hover */
}

/* Sidebar Sub-Option Hover Effect */
.sidebar .dropdown-item {
    color: #ffffff; /* White text */
    transition: all 0.3s ease-in-out;
}

/* Yellow Text Hover Animation */
.sidebar .dropdown-item:hover {
    color: yellow !important; /* Yellow text on hover */
    background-color: #B22222 !important; /* Dark red background */
}

/* Show dropdown smoothly */
.sidebar .nav-item.dropdown:hover .dropdown-menu {
    opacity: 1;
    transform: translateY(0);
    display: block;
}

</style>