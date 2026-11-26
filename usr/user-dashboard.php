<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['u_id'];

// Image upload handling
if (isset($_POST['submit'])) {
    // ... [keep existing image upload logic] ...
    // Modify echo statements to use Bootstrap alerts
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('vendor/inc/head.php'); ?>

    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-bg: #f8f9fa;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
        }

        .dashboard-card {
            background: white;
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .card-icon {
            font-size: 2.5rem;
            color: var(--secondary-color);
            margin-bottom: 15px;
        }

        .data-table {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }

        .data-table thead {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(52, 152, 219, 0.05);
        }

        .status-badge {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 500;
        }

        .vehicle-img {
            width: 80px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid #dee2e6;
            transition: all 0.3s ease-in-out;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .vehicle-img:hover {
            transform: scale(1.8);
            z-index: 100;
            border-color: #3498db;
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }

        /* Image container styling */
        td .vehicle-img {
            display: block;
            margin: 0 auto;
            background-color: #fff;
            padding: 2px;
        }

        .animated-entrance {
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .custom-alert {
            border-radius: 10px;
            border-left: 5px solid;
        }
           /* Add all the CSS from above here */
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.table thead {
    animation: fadeInDown 0.5s ease-in-out;
}
/* Breadcrumb Animation */
.breadcrumb {
    animation: fadeInDown 0.5s ease-in-out;
}
/* Table Row Hover Effect */
.table-hover tbody tr {
    transition: all 0.3s ease-in-out;
}

.table-hover tbody tr:hover {
    background-color: #f8f9fa;
    transform: scale(1.02);
    box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
}
.btn-primary {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  background: linear-gradient(to right, #0a5fa4, #07294d);
  border: none;
}

.btn-primary:hover {
  transform: scale(1.05);
  box-shadow: 0 4px 10px rgba(0, 78, 151, 0.3);
}

/* Secondary Button */
.btn-secondary {
  background-color: #6c757d;
  border-radius: 20px;
  padding: 8px 16px;
  font-weight: bold;
  transition: background-color 0.3s ease, transform 0.3s ease;
}

.btn-secondary:hover {
  background-color: #5a6268;
}

    </style>

</head>

<body id="page-top">
    <?php include('vendor/inc/nav.php'); ?>
    
    <div id="wrapper">
        <?php include('vendor/inc/sidebar.php'); ?>
        
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid px-4">
                    <!-- Alerts Section -->
                    <?php if(isset($success)): ?>
                    <div class="alert alert-success custom-alert animated-entrance mt-4">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if(isset($error)): ?>
                    <div class="alert alert-danger custom-alert animated-entrance mt-4">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Dashboard Cards -->
                    <div class="row mt-4 animated-entrance">
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="dashboard-card text-center p-4">
                                <i class="fas fa-user-circle card-icon"></i>
                                <h5 class="text-secondary">MY PROFILE</h5>
                                <a href="user-view-profile.php" class="btn btn-outline-primary btn-sm mt-2">
                                    Manage Profile <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="dashboard-card text-center p-4">
                                <i class="fas fa-calendar-check card-icon"></i>
                                <h5 class="text-secondary">MY BOOKINGS</h5>
                                <a href="user-view-booking.php" class="btn btn-outline-success btn-sm mt-2">
                                    View Bookings <i class="fas fa-list ml-2"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="dashboard-card text-center p-4">
                                <i class="fas fa-times-circle card-icon"></i>
                                <h5 class="text-secondary">CANCEL BOOKING</h5>
                                <a href="user-manage-booking.php" class="btn btn-outline-danger btn-sm mt-2">
                                    Manage Bookings <i class="fas fa-sliders-h ml-2"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="dashboard-card text-center p-4">
                                <i class="fas fa-bus card-icon"></i>
                                <h5 class="text-secondary">BOOK VEHICLE</h5>
                                <a href="usr-book-vehicle.php" class="btn btn-outline-warning btn-sm mt-2">
                                    New Booking <i class="fas fa-plus ml-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Vehicles Table -->
                    <div class="card shadow mb-4 animated-entrance">
                        <div class="card-header py-3 bg-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="m-0 font-weight-bold text-primary">
                                    <i class="fas fa-bus mr-2"></i>Available Vehicles
                                </h5>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="filterDropdown" data-toggle="dropdown">
                                        <i class="fas fa-filter"></i> Filter By
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="#">All Vehicles</a>
                                        <a class="dropdown-item" href="#">Available Only</a>
                                        <a class="dropdown-item" href="#">By Capacity</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover data-table" id="dataTable">
                                    <thead class="text-white">
                                        <tr>
                                            <th>#</th>
                                            <th>Vehicle Image</th>
                                            <th>Vehicle Name</th>
                                            <th>Reg No.</th>
                                            <th>Seats</th>
                                            <th>Driver</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        $ret = "SELECT * FROM tms_vehicle";
                                        $stmt = $mysqli->prepare($ret);
                                        $stmt->execute();
                                        $res = $stmt->get_result();
                                        $cnt = 1;
                                        while($row = $res->fetch_object()) {
                                        ?>

                                        <tr>
                                            <td><?php echo $cnt; ?></td>
                                            <td>
                                                <?php
                                                // Get the image path from database
                                                $imagePath = $row->v_dpic;
                                                
                                                // If the path starts with 'admin/', remove it
                                                if (strpos($imagePath, 'admin/') === 0) {
                                                    $imagePath = substr($imagePath, 6);
                                                }
                                                
                                                // Construct the correct path
                                                $imageFullPath = "../admin/" . $imagePath;
                                                ?>
                                                <img src="<?php echo htmlspecialchars($imageFullPath); ?>" 
                                                     class="vehicle-img" 
                                                     alt="Vehicle Image"
                                                     onerror="this.src='../admin/vendor/img/default.jpg';"
                                                     data-toggle="tooltip" 
                                                     title="Click to enlarge">
                                            </td>
                                            <td class="font-weight-bold"><?php echo $row->v_name; ?></td>
                                            <td><span class="badge badge-info"><?php echo $row->v_reg_no; ?></span></td>
                                            <td><?php echo $row->v_pass_no; ?></td>
                                            <td><?php echo $row->v_driver; ?></td>
                                            <td>
                                                <?php if ($row->v_status == "Available"): ?>
                                                    <span class="status-badge bg-success text-white"><?php echo $row->v_status; ?></span>
                                                <?php else: ?>
                                                    <span class="status-badge bg-danger text-white"><?php echo $row->v_status; ?></span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php $cnt++; } ?>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php include('vendor/inc/footer.php'); ?>
        </div>
    </div>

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
          <a class="btn btn-danger" href="user-logout.php">Logout</a>
        </div>
      </div>
    </div>
  </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JavaScript -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Custom Scripts -->

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#dataTable').DataTable({
                "language": {
                    "paginate": {
                        "previous": "<i class='fas fa-chevron-left'></i>",
                        "next": "<i class='fas fa-chevron-right'></i>"
                    }
                },
                "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                       "<'row'<'col-sm-12'tr>>" +
                       "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
            });

            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();

            // Add smooth scroll to top
            $('.scroll-to-top').click(function() {
                $('html, body').animate({scrollTop:0}, 'slow');
                return false;
            });
        });

        // Add animation to alerts
        $('.custom-alert').delay(3000).fadeOut('slow');
    </script>

</body>

</html>