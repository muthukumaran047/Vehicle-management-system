<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['a_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Vehicle Booking System Transport Saccos, Matatu Industry">
  <meta name="author" content="MartDevelopers">

  <title>Vehicle Booking System - Admin Dashboard</title>

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Page level plugin CSS-->
  <link href="vendor/datatables/dataTables.bootstrap4.css" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="vendor/css/sb-admin.css" rel="stylesheet">
    
 <style>

    /* Update navbar background with dark red gradient */
.navbar {
  background: linear-gradient(90deg, #8B0000 0%, #B22222 100%); /* Dark red gradient */
  color: white;
}

/* Adjust the color of navbar brand and links */
.navbar-brand, .nav-link {
  color: white !important; /* Ensure text color is white for contrast */
}

/* Hover effect for navbar links */
.nav-link:hover {
  color: #ffcc00 !important; /* Gold color on hover */
}

/* Adjust navbar toggler icon color (for mobile view) */
.navbar-toggler-icon {
  background-color: white; /* Ensure toggler icon is white */
}

/* Modify active nav-link style */
.nav-link.active {
  color: #ffcc00 !important; /* Active link in gold color */
  font-weight: bold;
}

/* Title section color for page consistency */
.page-title {
  background: linear-gradient(90deg, #8B0000 0%, #B22222 100%); /* Dark red gradient */
  color: white;
  padding: 20px;
  border-radius: 5px;
}

  /* Dark Red Table Header with Animation */
  .table thead {
    background: linear-gradient(90deg, #8B0000, #B22222); /* Dark Red Gradient */
    color: white;
    transition: all 0.3s ease-in-out;
  }
  
  /* Hover Effect on Rows */
  .table tbody tr:hover {
    background-color: rgba(178, 34, 34, 0.2); /* Light red hover effect */
    transition: all 0.3s ease-in-out;
  }
  
  /* Table Borders and Spacing */
  .table {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
  }

  /* Table Padding and Font */
  .table th, .table td {
    padding: 15px;
    font-size: 16px;
    text-align: center;
  }
  /* Fade-in Animation for Table */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.table-responsive {
  animation: fadeIn 1s ease-in-out;
}

/* Dark Red Table Header with Animation */
.table thead {
  background: linear-gradient(90deg, #8B0000, #B22222); /* Dark Red Gradient */
  color: white;
  transition: background 0.5s ease-in-out; /* Smooth Transition */
}

/* Header Hover Animation */
.table thead:hover {
  background: linear-gradient(90deg, #B22222, #8B0000); /* Reverse Gradient */
}

/* Table Styles */
.table {
  width: 100%;
  background: white;
  border-collapse: separate;
  border-spacing: 0;
  margin-bottom: 0;
  border: 1px solid #dee2e6;
}

/* Table Container */
.table-responsive {
  margin: 15px;
  background: white;
  border-radius: 8px;
  box-shadow: 0 0 20px rgba(0,0,0,0.1);
  overflow-x: auto;
}

/* Table Header */
.table th {
  background: linear-gradient(45deg, #8b0000, #660000);
  color: white;
  font-weight: bold;
  padding: 12px 15px;
  text-align: center;
  font-size: 14px;
  text-transform: uppercase;
  letter-spacing: 0.03em;
  border-bottom: 3px solid #8b0000;
}

/* Table Cells */
.table td {
  padding: 12px 15px;
  text-align: center;
  vertical-align: middle;
  font-size: 14px;
  border-bottom: 1px solid #dee2e6;
  color: #333;
}

/* Table Rows */
.table tbody tr {
  height: 70px;
  transition: all 0.2s ease;
  background: white;
}

/* Zebra Striping */
.table tbody tr:nth-child(even) {
  background-color: #f8f9fc;
}

/* Row Hover Effect */
.table tbody tr:hover {
  background-color: #fff5f5 !important;
  transform: translateY(-2px);
  box-shadow: 0 2px 8px rgba(139, 0, 0, 0.15);
}

/* Table Borders and Spacing */
.table {
  border-radius: 10px; /* Rounded Corners */
  overflow: hidden;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Soft Shadow */
}

.table td, .table th {
  padding: 12px 15px;
  text-align: center;
}

/* Badge Animation */
@keyframes pulse {
  0% { transform: scale(1); }
  50% { transform: scale(1.1); }
  100% { transform: scale(1); }
}

.badge-warning {
  background-color: #ffcc00;
  color: #000;
  animation: pulse 1.5s infinite;
}

.badge-success {
  background-color: #28a745;
  color: white;
  animation: pulse 1.5s infinite;
}

/* Image Styling */
.animated-img {
    padding: 3px;
    background-color: #fff;
    border: 2px solid #dee2e6;
    border-radius: 8px;
    width: 80px;
    height: 50px;
    object-fit: cover;
    transition: all 0.3s ease-in-out;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.animated-img:hover {
    transform: scale(1.15);
    border-color: #8b0000;
    box-shadow: 0 4px 12px rgba(139, 0, 0, 0.3);
}

/* Prevent image distortion */
td img {
    max-width: 80px;
    max-height: 50px;
    display: block;
    margin: 0 auto;
}
  /* Card Animation */
  .stat-card {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        transform: translateY(0);
        border: none;
        border-radius: 15px;
        overflow: hidden;
        position: relative;
    }

    .stat-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(139, 0, 0, 0.2);
    }

    .stat-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 50%;
        height: 100%;
        background: linear-gradient(
            90deg,
            transparent,
            rgba(255, 255, 255, 0.2),
            transparent
        );
        transition: 0.5s;
    }

    .stat-card:hover::before {
        left: 100%;
    }

    /* Icon Animation */
    .card-body-icon {
        transition: all 0.3s ease;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    /* Gradient Background */
    .bg-danger {
        background: linear-gradient(135deg, #8B0000, #B22222) !important;
    }

    /* Badge Animation */
    .badge-pulse {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    /* Table Enhancements */
    .table-hover-animation tbody tr {
        transition: all 0.3s ease;
    }

    .table-hover-animation tbody tr:hover {
        transform: translateX(10px);
        box-shadow: 0 5px 15px rgba(139, 0, 0, 0.1);
    }

    /* Header Animation */
    .page-title {
        animation: slideIn 1s ease;
    }

    @keyframes slideIn {
        from { transform: translateY(-50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

</style>

</head>

<body id="page-top">

 <!--Start Navigation Bar-->
  <?php include("vendor/inc/nav.php");?>
  <!--Navigation Bar-->

  <div id="wrapper">

    <!-- Sidebar -->
    <?php include("vendor/inc/sidebar.php");?>
    <!--End Sidebar-->
    <div id="content-wrapper">

      <div class="container-fluid">

        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">Dashboard</a>
          </li>
          <li class="breadcrumb-item active">Overview</li>
        </ol>

        <!-- Icon Cards-->
        <div class="row">
          <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card text-white bg-danger o-hidden h-100">
              <div class="card-body">
                <div class="card-body-icon">
                  <i class="fas fa-fw fa-users"></i>
                </div>

                <?php
                  //code for summing up number of users 
                  $result ="SELECT count(*) FROM tms_user where u_category = 'User'";
                  $stmt = $mysqli->prepare($result);
                  $stmt->execute();
                  $stmt->bind_result($user);
                  $stmt->fetch();
                  $stmt->close();
                ?>

                <div class="mr-5"><span class="badge badge-danger"><?php echo $user;?></span> Users</div>
              </div>
              <a class="card-footer text-white clearfix small z-1" href="admin-view-user.php">
                <span class="float-left">View Details</span>
                <span class="float-right">
                  <i class="fas fa-angle-right"></i>
                </span>
              </a>
            </div>
          </div>

          <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card text-white bg-danger o-hidden h-100">
              <div class="card-body">
                <div class="card-body-icon">
                  <i class="fas fa-fw fa fa-id-card"></i>
                </div>

                <?php
                  //code for summing up number of drivers
                  $result ="SELECT count(*) FROM tms_user where u_category = 'Driver'";
                  $stmt = $mysqli->prepare($result);
                  $stmt->execute();
                  $stmt->bind_result($driver);
                  $stmt->fetch();
                  $stmt->close();
                ?>

                <div class="mr-5"><span class="badge badge-danger"><?php echo $driver;?></span> Drivers</div>
              </div>
              <a class="card-footer text-white clearfix small z-1" href="admin-view-driver.php">
                <span class="float-left">View Details</span>
                <span class="float-right">
                  <i class="fas fa-angle-right"></i>
                </span>
              </a>
            </div>
          </div>

          <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card text-white bg-danger o-hidden h-100">
              <div class="card-body">
                <div class="card-body-icon">
                  <i class="fas fa-fw fa fa-bus"></i>
                </div>

                <?php
                  //code for summing up number of vehicles
                  $result ="SELECT count(*) FROM tms_vehicle";
                  $stmt = $mysqli->prepare($result);
                  $stmt->execute();
                  $stmt->bind_result($vehicle);
                  $stmt->fetch();
                  $stmt->close();
                ?>

                <div class="mr-5"><span class="badge badge-danger"><?php echo $vehicle;?></span> Vehicles</div>
              </div>
              <a class="card-footer text-white clearfix small z-1" href="admin-view-vehicle.php">
                <span class="float-left">View Details</span>
                <span class="float-right">
                  <i class="fas fa-angle-right"></i>
                </span>
              </a>
            </div>
          </div>

          <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card text-white bg-danger o-hidden h-100">
              <div class="card-body">
                <div class="card-body-icon">
                  <i class="fas fa-fw fa fa-address-book"></i>
                </div>

                <?php
                  //code for summing up number of booking 
                  $result ="SELECT count(*) FROM tms_user where u_car_book_status = 'Approved' || u_car_book_status = 'Pending' ";
                  $stmt = $mysqli->prepare($result);
                  $stmt->execute();
                  $stmt->bind_result($book);
                  $stmt->fetch();
                  $stmt->close();
                ?>

                <div class="mr-5"><span class="badge badge-danger"><?php echo $book;?></span> Bookings</div>
              </div>
              <a class="card-footer text-white clearfix small z-1" href="admin-view-booking.php">
                <span class="float-left">View Details</span>
                <span class="float-right">
                  <i class="fas fa-angle-right"></i>
                </span>
              </a>
            </div>
          </div>
        </div>

        <!--Bookings-->
        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa-table"></i>
            Bookings</div>
          <div class="card-body">
            <div class="table-responsive">
            <table class="table table-hover data-table" id="dataTable">
            <thead class="text-white">
                  <tr>
                    <th>#</th>
                    <th>Image</th> <!-- New Column for Vehicle Image -->
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Vehicle Type</th>
                    <th>Reg No</th>
                    <th>Booking Date</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>

                  <?php
                  // Fetch bookings with vehicle image
                  $ret = "SELECT u.u_fname, u.u_lname, u.u_phone, u.u_car_type, u.u_car_regno, u.u_car_bookdate, u.u_car_book_status, v.v_dpic
                          FROM tms_user u 
                          JOIN tms_vehicle v ON u.u_car_regno = v.v_reg_no 
                          WHERE u.u_car_book_status = 'Approved' OR u.u_car_book_status = 'Pending'";
                  $stmt = $mysqli->prepare($ret);
                  $stmt->execute();
                  $res = $stmt->get_result();
                  $cnt = 1;
                  while ($row = $res->fetch_object()) {
                    echo "<tr>";
                    echo "<td>{$cnt}</td>";
                    // Display the vehicle image with proper handling
                    echo "<td><img src='images/vehicles/" . htmlspecialchars($row->v_dpic ? basename($row->v_dpic) : 'default.png') . "' 
                              alt='Vehicle Image' 
                              width='80' 
                              height='50' 
                              class='animated-img'
                              onerror=\"this.src='vendor/img/default.jpg';\"
                              style='object-fit: cover; border: 2px solid #dee2e6; border-radius: 8px;'></td>";
                    echo "<td>{$row->u_fname} {$row->u_lname}</td>";
                    echo "<td>{$row->u_phone}</td>";
                    echo "<td>{$row->u_car_type}</td>";
                    echo "<td>{$row->u_car_regno}</td>";
                    echo "<td>{$row->u_car_bookdate}</td>";
                    echo "<td>";
                    if ($row->u_car_book_status == "Pending") {
                      echo '<span class="badge badge-warning">' . $row->u_car_book_status . '</span>';
                    } else {
                      echo '<span class="badge badge-success">' . $row->u_car_book_status . '</span>';
                    }
                    echo "</td>";
                    echo "</tr>";
                    $cnt++;
                  }
                  ?>

                </tbody>
              </table>
            </div>
          </div>
          <div class="card-footer small text-muted">
            <?php
              date_default_timezone_set("Africa/Nairobi");
              echo "Generated : " . date("h:i:sa");
            ?> 
        </div>
        </div>
        
      </div>

      <!-- /.container-fluid -->

      <!-- Sticky Footer -->
      <?php include("vendor/inc/footer.php");?>

    </div>
    <!-- /.content-wrapper -->

  </div>
  <!-- /#wrapper -->

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- Logout Modal-->
  <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">Your Account is Logout.</div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
          <a class="btn btn-danger" href="admin-logout.php">Logout</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Page level plugin JavaScript-->
  <script src="vendor/chart.js/Chart.min.js"></script>
  <script src="vendor/datatables/jquery.dataTables.js"></script>
  <script src="vendor/datatables/dataTables.bootstrap4.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="vendor/js/sb-admin.min.js"></script>

  <!-- Demo scripts for this page-->
  <script src="vendor/js/demo/datatables-demo.js"></script>
  <script src="vendor/js/demo/chart-area-demo.js"></script>

  <script>

  // Animate numbers count-up
    document.addEventListener('DOMContentLoaded', function() {
        const counters = document.querySelectorAll('.display-4 span');
        counters.forEach(counter => {
            const animate = () => {
                const value = +counter.innerText;
                const data = +counter.getAttribute('data-to');
                const time = value < 100 ? 1000 : 2000;
                
                if (value < data) {
                    counter.innerText = Math.ceil(value + (data / time));
                    setTimeout(animate, 1);
                } else {
                    counter.innerText = data;
                }
            };
            animate();
        });
    });

    // Initialize DataTable with custom styling
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "dom": '<"row"<"col-md-6"l><"col-md-6"f>>rt<"row"<"col-md-6"i><"col-md-6"p>>',
            "language": {
                "paginate": {
                    "previous": "<i class='fas fa-chevron-left'></i>",
                    "next": "<i class='fas fa-chevron-right'></i>"
                }
            }
        });
    });

  </script>
  
</body>

</html>
