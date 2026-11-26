<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  
  
?>

<!DOCTYPE html>
<html lang="en">

<head>

  <!-- Meta Tags & Title -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Vehicles</title>
  
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
  <!-- Font Awesome (if not already included) -->
  <link rel="stylesheet" href="vendor/fontawesome/css/all.min.css">
  <!-- Optional: Animate.css for extra animations -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
  /*------------------------
  Global Enhancements
-------------------------*/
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
/*------------------------
  Button Styling
-------------------------*/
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

<!-- Head Section -->
<?php include ('vendor/inc/head.php'); ?>
<body id="page-top">

  <!-- Navbar -->
  <?php include ('vendor/inc/nav.php'); ?>
  <!-- End Navbar -->

  <div id="wrapper">
    <!-- Sidebar -->
    <?php include('vendor/inc/sidebar.php'); ?>
    <!-- End Sidebar -->

    <div id="content-wrapper">
      <div class="container-fluid">
        <ol class="breadcrumb animate__animated animate__fadeInDown">
          <li class="breadcrumb-item"><a href="user-dashboard.php">Dashboard</a></li>
          <li class="breadcrumb-item">Vehicle</li>
          <li class="breadcrumb-item active">View Vehicle</li>
        </ol>

        <div class="card mb-3 animate__animated animate__fadeInUp">
          <div class="card-header bg-primary text-white">
            <i class="fas fa-bus"></i> Available Vehicles
          </div>

          <div class="card-body">
            <div class="table-responsive">
             <table class="table table-hover data-table" id="dataTable" width="100%">
                <thead class="text-white">
                  <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Company</th>
                    <th>Registration No</th>
                    <th>Driver</th>
                    <th>Passengers</th>
                    <th>Category</th>
                    <th>Fuel Type</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                <?php
$query = "SELECT * FROM tms_vehicle"; // Fetch all vehicles
$stmt = $mysqli->prepare($query);
$stmt->execute();
$result = $stmt->get_result();
$cnt = 1;

while ($row = $result->fetch_object()) {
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
             alt="Vehicle Image" 
             width="80" 
             height="50" 
             class="img-thumbnail"
             onerror="this.src='../admin/vendor/img/default.jpg';"
             style="object-fit: cover;">
    </td>
    
    <td><?php echo htmlspecialchars($row->v_name ?? "Not Available"); ?></td>
    <td><?php echo htmlspecialchars($row->v_company ?? "Not Available"); ?></td>
    <td><?php echo htmlspecialchars($row->v_reg_no ?? "Not Available"); ?></td>
    <td><?php echo htmlspecialchars($row->v_driver ?? "Not Available"); ?></td>
    <td><?php echo htmlspecialchars($row->v_pass_no ?? "Not Available"); ?></td>
    <td><?php echo htmlspecialchars($row->v_category ?? "Not Available"); ?></td>
    <td><?php echo htmlspecialchars($row->v_fuel ?? "Not Available"); ?></td>
    <td>
        <button class="btn btn-primary btn-sm vehicle-preview-btn" 
                data-toggle="modal" 
                data-target="#vehicleModal"
                data-image="<?php 
                    $modalImagePath = $row->v_dpic;
                    if (strpos($modalImagePath, 'admin/') === 0) {
                        $modalImagePath = substr($modalImagePath, 6);
                    }
                    echo htmlspecialchars($modalImagePath ?? 'vendor/img/default.jpg'); 
                ?>"
                data-name="<?php echo htmlspecialchars($row->v_name ?? 'Not Available'); ?>"
                data-company="<?php echo htmlspecialchars($row->v_company ?? 'Not Available'); ?>"
                data-regno="<?php echo htmlspecialchars($row->v_reg_no ?? 'Not Available'); ?>"
                data-driver="<?php echo htmlspecialchars($row->v_driver ?? 'Not Available'); ?>"
                data-passengers="<?php echo htmlspecialchars($row->v_pass_no ?? 'Not Available'); ?>"
                data-category="<?php echo htmlspecialchars($row->v_category ?? 'Not Available'); ?>"
                data-fuel="<?php echo htmlspecialchars($row->v_fuel ?? 'Not Available'); ?>">
            Preview
        </button>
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

      <!-- Vehicle Preview Modal -->
      <div class="modal fade" id="vehicleModal" tabindex="-1" role="dialog" aria-labelledby="vehicleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="vehicleModalLabel">Vehicle Details</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>

            <div class="modal-body">
                <div class="row align-items-center">
                    <!-- Vehicle Image on the Left -->
                    <div class="col-md-4 text-center">
                        <img id="modalVehicleImage" src="images/default.png" alt="Vehicle Image" width= "80" height="50"class="img-fluid rounded shadow-lg animated-img">
                        <p class="mt-2"><strong>Registration No:</strong> <span id="modalRegNo" class="badge badge-info"></span></p>
                    </div>
                    <!-- Vehicle Details on the Right -->
                    <div class="col-md-8">
                        <h4 class="vehicle-name"><strong><span id="modalVehicleName"></span></strong></h4>
                        <p><strong>Company:</strong> <span id="modalCompany"></span></p>
                        <p><strong>Driver:</strong> <span id="modalDriver"></span></p>
                        <p><strong>Passengers:</strong> <span id="modalPassengers"></span></p>
                        <p><strong>Category:</strong> <span id="modalCategory"></span></p>
                        <p><strong>Fuel Type:</strong> <span id="modalFuel"></span></p>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Sticky Footer -->
      <?php include("vendor/inc/footer.php"); ?>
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
  <!-- DataTables plugins -->
  <script src="vendor/datatables/jquery.dataTables.js"></script>
  <script src="vendor/datatables/dataTables.bootstrap4.js"></script>
  <!-- Custom scripts for all pages -->
  <script src="vendor/js/sb-admin.min.js"></script>
  <!-- Demo scripts for this page -->
  <script src="vendor/js/demo/datatables-demo.js"></script>

  <script>
  
  
  $(document).ready(function () {
    $(".vehicle-preview-btn").click(function () {
    var imageUrl = $(this).data("image");
    
    // Fix image path for modal preview
    if (imageUrl && imageUrl !== "images/") {
        // If path starts with 'admin/', remove it
        if (imageUrl.startsWith('admin/')) {
            imageUrl = imageUrl.substring(6);
        }
        imageUrl = "../admin/" + imageUrl;
    } else {
        imageUrl = "../admin/vendor/img/default.jpg";
    }
    
    $("#modalVehicleImage").attr("src", imageUrl);

       
    $("#modalVehicleName").text($(this).data("name"));
    $("#modalCompany").text($(this).data("company"));
    $("#modalRegNo").text($(this).data("regno"));
    $("#modalDriver").text($(this).data("driver"));
    $("#modalPassengers").text($(this).data("passengers"));
    $("#modalCategory").text($(this).data("category"));
    $("#modalFuel").text($(this).data("fuel"));
  });
});
</script>

</body>

</html>
