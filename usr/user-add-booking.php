<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['u_id'];
?>

<!DOCTYPE html>
<html lang="en">
<?php include("vendor/inc/head.php"); ?>

<head>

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
            transition: transform 0.3s ease;
        }

        .vehicle-img:hover {
            transform: scale(1.8);
            z-index: 100;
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
/* Button Hover and Click Animation */
.btn-outline-success {
    transition: all 0.3s ease-in-out;
}

.btn-outline-success:hover {
    transform: translateY(-3px);
    box-shadow: 0px 4px 10px rgba(0, 128, 0, 0.3);
}

.btn-outline-success:active {
    transform: translateY(0);
    box-shadow: none;
}
/* Card Header Animation */
.card-header {
    animation: fadeInDown 0.5s ease-in-out;
}
/* Page Fade-In Animation */
body {
    animation: fadeIn 0.8s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}
/* Vehicle Image Hover Effect */
.table img {
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    border-radius: 8px;
}

.table img:hover {
    transform: scale(1.1);
    box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
    cursor: pointer;
}
/* Breadcrumb Pulse Animation */
.breadcrumb-item.active {
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
    100% {
        transform: scale(1);
    }
}
/* Final Layout Adjustments */
.card {
    border-radius: 12px;
    box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease-in-out;
}

.card:hover {
    box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
}

.table-responsive {
    border-radius: 12px;
    overflow: hidden;
}
body {
  background-color: #f8f9fc;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Card Styling */
.card {
  border: none;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  animation: fadeInUp 0.8s ease-in-out;
}


/*------------------------
  Button Styling
-------------------------*/
.btn-primary {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  background: linear-gradient(to right,  #07294d ,rgb(66, 121, 181));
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

/*------------------------
  Modal Enhancements
-------------------------*/
.modal-content {
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
  border: none;
}

.modal-header {
  background: linear-gradient(to right, #07294d, #0a5fa4);
  color: #fff;
  border-top-left-radius: 12px;
  border-top-right-radius: 12px;
  padding: 15px;
}

.modal-title {
  font-weight: bold;
  font-size: 20px;
}

/* Modal slide-in animation */
.modal.fade .modal-dialog {
  transform: translate(0, -50px);
  transition: transform 0.3s ease-out;
}

.modal.fade.show .modal-dialog {
  transform: translate(0, 0);
}

/* Image inside Modal */
#modalVehicleImage {
  width: 150px;
  height: 150px;
  object-fit: cover;
  border-radius: 50%;
  border: 4px solid #07294d;
  transition: transform 0.3s ease-in-out;
}

#modalVehicleImage:hover {
  transform: scale(1.1);
}

/*------------------------
  Responsive Enhancements
-------------------------*/
@media (max-width: 768px) {
  .modal-body {
    text-align: center;
  }
  .col-md-4 {
    margin-bottom: 15px;
  }
}
    </style>

</head>

<body id="page-top">
    <?php include("vendor/inc/nav.php"); ?>
    <div id="wrapper">
        <?php include("vendor/inc/sidebar.php"); ?>
        <div id="content-wrapper">
            <div class="container-fluid">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="user-dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Add Booking</li>
                </ol>
                <div class="card mb-3">
                    <div class="card-header"><i class="fas fa-bus"></i> Available Vehicles</div>
                    <div class="card-body">
                        <div class="table-responsive">
                        <table class="table table-hover data-table" id="dataTable" width="100%">

                        <thead class="text-white">
                                    <tr>
                                        <th>#</th>
                                        <th>Vehicle Image</th>
                                        <th>Vehicle Name</th>
                                        <th>Reg No.</th>
                                        <th>Seats</th>
                                        <th>Driver</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    error_reporting(E_ALL);
                                    ini_set('display_errors', 1);
                                    
                                    $query = "SELECT * FROM tms_vehicle WHERE v_status = 'Available'";
                                    $stmt = $mysqli->prepare($query);
                                    if (!$stmt) {
                                        die("Prepare failed: " . $mysqli->error);
                                    }
                                    
                                    $result = $stmt->execute();
                                    if (!$result) {
                                        die("Execute failed: " . $stmt->error);
                                    }
                                    
                                    $res = $stmt->get_result();
                                    if ($res->num_rows === 0) {
                                        echo '<tr><td colspan="7" class="text-center">No available vehicles found</td></tr>';
                                    }
                                    
                                    $cnt = 1;
                                    while ($row = $res->fetch_object()) {
                                    ?>

                                    <tr>
                                        <td><?php echo $cnt; ?></td>
                                        <td>
                                            <?php
                                            // Get the image path from database
                                            $imagePath = $row->v_dpic;
                                            
                                            // If the path starts with 'admin/', remove it since we're already going up one directory
                                            if (strpos($imagePath, 'admin/') === 0) {
                                                $imagePath = substr($imagePath, 6); // Remove 'admin/'
                                            }
                                            
                                            // Construct the correct path
                                            $imageFullPath = "../admin/" . $imagePath;
                                            ?>
                                            <img src="<?php echo htmlspecialchars($imageFullPath); ?>" 
                                                 alt="Vehicle Image" 
                                                 width="100" 
                                                 height="60"
                                                 class="img-thumbnail"
                                                 onerror="this.src='../admin/vendor/img/default.jpg';"
                                                 style="object-fit: cover;">









                                        </td>
                                        <td><?php echo htmlspecialchars($row->v_name); ?></td>
                                        <td><?php echo htmlspecialchars($row->v_reg_no); ?></td>
                                        <td><?php echo htmlspecialchars($row->v_pass_no); ?> Passengers</td>
                                        <td><?php echo htmlspecialchars($row->v_driver); ?></td>
                                        <td>
                                            <a href="user-confirm-booking.php?v_id=<?php echo $row->v_id; ?>" class="btn btn-outline-success">
                                                <i class="fa fa-clipboard"></i> Book Vehicle
                                            </a>
                                        </td>
                                    </tr>
                                    <?php $cnt++; } ?>
                                </tbody>
                            </table>

                        </div>
                    </div>
                    <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
                </div>
            </div>
            <?php include("vendor/inc/footer.php"); ?>
        </div>
    </div>
    <!-- Scroll to Top Button -->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal -->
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

    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Core plugin JavaScript -->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <!-- Page level plugin JavaScript -->
    <script src="vendor/datatables/jquery.dataTables.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.js"></script>
    <!-- Custom scripts for all pages -->
    <script src="vendor/js/sb-admin.min.js"></script>
    <!-- Demo scripts for this page -->
    <script src="vendor/js/demo/datatables-demo.js"></script>

    <script>
        // Add this script to enable smooth scrolling
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});
</script>

</body>

</html>