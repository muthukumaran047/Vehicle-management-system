<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid = $_SESSION['a_id'];
?>

<!DOCTYPE html>
<html lang="en">

<head>

  <style>
     /* Animate Image */
.animated-img {
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
}
.animated-img:hover {
    transform: scale(1.1);
    box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
}

/* Driver Name Animation */
.driver-name {
    transition: color 0.3s ease-in-out;
}
.driver-name:hover {
    color: #007bff;
}

/* Badge Styling */
.badge-info {
    font-size: 16px;
    padding: 5px 10px;
    background-color: #17a2b8;
    color: white;
    border-radius: 5px;
}
/* Modal Enhancements */
.modal-content {
    border-radius: 12px;
    box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
    border: none;
}

.modal-header {
    background-color: #007bff;
    color: white;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    padding: 15px;
}

.modal-title {
    font-weight: bold;
    font-size: 20px;
}

.modal-body {
    padding: 20px;
}

/* Image Styling */
#modalImage {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
    border: 4px solid #007bff;
    transition: transform 0.3s ease-in-out;
}

#modalImage:hover {
    transform: scale(1.1);
}

/* Driver Details Styling */
.driver-info {
    border: 2px solid #007bff;
    padding: 15px;
    border-radius: 10px;
    position: relative;
    overflow: hidden;
    animation: borderAnimation 1.5s infinite linear;
}

@keyframes borderAnimation {
    0% {
        box-shadow: 0 0 5px #007bff;
    }
    50% {
        box-shadow: 0 0 15px #007bff;
    }
    100% {
        box-shadow: 0 0 5px #007bff;
    }
}

.driver-info p {
    font-size: 16px;
    margin-bottom: 8px;
    color: #333;
}

.driver-info strong {
    color: #007bff;
}

.badge-info {
    background-color: #17a2b8;
    font-size: 14px;
    padding: 6px 12px;
    border-radius: 20px;
}

/* Button Styling */
.btn-secondary {
    background-color: #6c757d;
    border-radius: 20px;
    padding: 8px 16px;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-secondary:hover {
    background-color: #5a6268;
}

/* Responsive Styling */
@media (max-width: 768px) {
    .modal-body {
        text-align: center;
    }

    .col-md-4 {
        margin-bottom: 15px;
    }
}
thead {
        background-color: #8B0000 !important;
        color: white;
    }
    
    /* Animate Preview Button */
    .preview-btn {
        background-color: #8B0000 !important;
        border-color: #8B0000;
        color: white;
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }
    .preview-btn:hover {
        transform: scale(1.1);
        box-shadow: 0px 4px 15px rgba(139, 0, 0, 0.4);
        background-color: #A52A2A !important;
    }
    
    /* Modal Enhancements */
    .modal-content {
        border-radius: 12px;
        box-shadow: 0px 8px 20px rgba(139, 0, 0, 0.3);
        border: none;
    }
    .modal-header {
        background-color: #8B0000;
        color: white;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        padding: 15px;
    }
    .modal-title {
        font-weight: bold;
        font-size: 20px;
    }
    .modal-body {
        padding: 20px;
    }
    
    /* Image Styling */
    #modalImage, .driver-thumbnail {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #8B0000;
        transition: transform 0.3s ease-in-out;
    }
    #modalImage:hover, .driver-thumbnail:hover {
        transform: scale(1.1);
    }
    
    /* Table Image Column */
    .table td img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #8B0000;
        transition: transform 0.3s ease;
    }
    .table td img:hover {
        transform: scale(1.2);
        box-shadow: 0 0 15px rgba(139, 0, 0, 0.3);
    }
    .driver-info .row {
        margin-bottom: 8px;
        font-size: 16px;
    }
    .driver-info strong {
        font-weight: bold;
        color: #8B0000;
    }
    .driver-info span {
        color: #333;
        font-weight: 500;
    }
    </style>

</head>


<?php include('vendor/inc/head.php');?>

<body id="page-top">
  <?php include("vendor/inc/nav.php");?>

  <div id="wrapper">
    <?php include('vendor/inc/sidebar.php');?>
    <div id="content-wrapper">
      <div class="container-fluid">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Drivers</a></li>
          <li class="breadcrumb-item active">View Drivers</li>
        </ol>

        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa-users"></i> Registered Users
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover table-bordered data-table" id="dataTable">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Email</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                $ret = "SELECT * FROM tms_user WHERE u_category = 'Driver'";
                $stmt = $mysqli->prepare($ret);
                $stmt->execute();
                $res = $stmt->get_result();
                $cnt = 1;
                while ($row = $res->fetch_object()) {
                ?>
                <tr>
                    <td><?php echo $cnt; ?></td>
                    <td>
                        <img src="<?php echo htmlspecialchars($row->driver_image ?? 'images/drivers/default.jpg'); ?>" 
                             alt="Driver Image" 
                             class="driver-thumbnail"
                             onerror="this.src='images/drivers/default.jpg';">
                    </td>
                    <td><?php echo htmlspecialchars($row->u_fname . ' ' . $row->u_lname); ?></td>
                    <td><?php echo htmlspecialchars($row->u_phone ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($row->u_addr ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($row->u_email ?? 'N/A'); ?></td>
                    <td>
                        <button class="btn btn-primary btn-sm preview-btn" 
                                data-toggle="modal" 
                                data-target="#driverModal" 
                                data-name="<?php echo htmlspecialchars($row->u_fname . ' ' . $row->u_lname); ?>"
                                data-age="<?php echo htmlspecialchars($row->u_age ?? 'Not Available'); ?>"
                                data-contact="<?php echo htmlspecialchars($row->u_phone ?? 'Not Available'); ?>"
                                data-license="<?php echo htmlspecialchars($row->u_licence ?? 'Not Available'); ?>"
                                data-experience="<?php echo htmlspecialchars($row->u_experience ?? 'Not Available'); ?>"
                                data-address="<?php echo htmlspecialchars($row->u_addr ?? 'Not Available'); ?>"
                                data-email="<?php echo htmlspecialchars($row->u_email ?? 'Not Available'); ?>"
                                data-image="<?php echo htmlspecialchars($row->driver_image ?? 'images/drivers/default.jpg'); ?>">
                            <i class="fas fa-eye"></i> Preview
                        </button>
                    </td>
                </tr>
                <?php 
                    $cnt++;
                } 
                ?>

                </tbody>
              </table>

            </div>
          </div>
          <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
        </div>
      </div>

       <!-- Preview Modal -->
  <div class="modal fade" id="driverModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Driver Details</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="text-center mb-4">
            <img id="modalImage" src="" alt="Driver Image" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
            <h4 class="driver-name">
              <strong><span id="modalName"></span></strong>
            </h4>
          </div>
          <hr>
          <div class="driver-info">
            <div class="row">
              <div class="col-6 text-right"><strong>License No:</strong></div>
              <div class="col-6 text-left"><span id="modalLicense"></span></div>
            </div>
            <div class="row">
              <div class="col-6 text-right"><strong>Age:</strong></div>
              <div class="col-6 text-left"><span id="modalAge"></span></div>
            </div>
            <div class="row">
              <div class="col-6 text-right"><strong>Contact:</strong></div>
              <div class="col-6 text-left"><span id="modalContact"></span></div>
            </div>
            <div class="row">
              <div class="col-6 text-right"><strong>Experience:</strong></div>
              <div class="col-6 text-left"><span id="modalExperience"></span> Years</div>
            </div>
            <div class="row">
              <div class="col-6 text-right"><strong>Address:</strong></div>
              <div class="col-6 text-left"><span id="modalAddress"></span></div>
            </div>
            <div class="row">
              <div class="col-6 text-right"><strong>Email:</strong></div>
              <div class="col-6 text-left"><span id="modalEmail"></span></div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

      <?php include("vendor/inc/footer.php");?>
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
          <a class="btn btn-danger" href="admin-logout.php">Logout</a>
        </div>
      </div>
    </div>
  </div>

  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="vendor/datatables/jquery.dataTables.js"></script>
  <script src="vendor/datatables/dataTables.bootstrap4.js"></script>
  <script src="js/sb-admin.min.js"></script>

  <script>
$(".preview-btn").click(function () {
    $("#modalImage").attr("src", $(this).data("image"));
    $("#modalName").text($(this).data("name"));
    $("#modalAge").text($(this).data("age"));
    $("#modalContact").text($(this).data("contact"));
    $("#modalLicense").text($(this).data("license"));
    $("#modalExperience").text($(this).data("experience"));
    $("#modalAddress").text($(this).data("address"));
    $("#modalEmail").text($(this).data("email"));
});


  </script>

</body>

</html>
