<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

// Fetch driver details
if (isset($_GET['u_id'])) {
    $u_id = intval($_GET['u_id']);
    $result = $mysqli->query("SELECT * FROM tms_user WHERE u_id = $u_id");
    $driver = $result->fetch_assoc();
}

// Handle Update Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $u_id = intval($_POST['u_id']);
    $u_fname = $_POST['u_fname'];
    $u_lname = $_POST['u_lname'];
    $u_age = $_POST['u_age'];
    $u_phone = $_POST['u_phone'];
    $u_addr = $_POST['u_addr'];
    $u_email = $_POST['u_email'];
    $u_licence = $_POST['u_licence'];
    $u_experience = $_POST['u_experience'];

    // Get existing driver image
    $result = $mysqli->query("SELECT driver_image FROM tms_user WHERE u_id = $u_id");
    $driverData = $result->fetch_assoc();
    $existing_image = $driverData['driver_image'];

    // Handle Image Upload
    if (!empty($_FILES['driver_image']['name'])) {
        $target_dir = "images/drivers/";
        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $allowed_types = ["jpg", "jpeg", "png", "gif"];
        $file_ext = strtolower(pathinfo($_FILES['driver_image']['name'], PATHINFO_EXTENSION));
        
        if (in_array($file_ext, $allowed_types)) {
            $new_filename = uniqid('driver_', true) . '.' . $file_ext;
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['driver_image']['tmp_name'], $target_file)) {
                chmod($target_file, 0644); // Set proper file permissions
            } else {
                $error_msg = "Failed to upload image. Error: " . $_FILES['driver_image']['error'];
            }
        } else {
            $error_msg = "Invalid file type. Allowed types: JPG, JPEG, PNG, GIF";
        }
    } else {
        $target_file = $existing_image; // Use existing image if no new image is uploaded
    }

    // Update driver details
    $query = "UPDATE tms_user SET u_fname=?, u_lname=?, u_age=?, u_phone=?, u_addr=?, u_email=?, u_licence=?, u_experience=?, driver_image=? WHERE u_id=?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('ssissssisi', $u_fname, $u_lname, $u_age, $u_phone, $u_addr, $u_email, $u_licence, $u_experience, $target_file, $u_id);

    if ($stmt->execute()) {
        $success_msg = "Driver Updated Successfully";
        // Fetch updated image path to display immediately
        $updated_driver = $mysqli->query("SELECT driver_image FROM tms_user WHERE u_id = $u_id")->fetch_assoc();
        $updated_image = $updated_driver['driver_image'];
    } else {
        $error_msg = "Update Failed. Try Again!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include('vendor/inc/head.php');?>

<head>

  <style>

     body {
            background-color: #1e1e2d;
            color: white;
        }

        .card {
            background:rgb(60, 42, 42);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(255, 0, 0, 0.2);
            transition: transform 0.3s ease-in-out;
        }

        .card:hover {
            transform: scale(1.02);
        }

        .btn-custom {
            background: darkred;
            color: white;
            border-radius: 5px;
            transition: 0.3s ease;
        }

        .btn-custom:hover {
            background: red;
            color: #fff;
        }

        .form-control {
            background: #3a3a4d;
            border: none;
            color: white;
        }

        .form-control:focus {
            box-shadow: 0 0 10px rgba(255, 0, 0, 0.5);
        }

        .breadcrumb a {
            color: white;
            text-decoration: none;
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
        box-shadow: 0 0 5pxrgba(189, 18, 18, 0.89);
    }
    50% {
        box-shadow: 0 0 15pxrgb(231, 23, 23);
    }
    100% {
        box-shadow: 0 0 5pxrgb(175, 30, 30);
    }
}

.driver-info p {
    font-size: 16px;
    margin-bottom: 8px;
    color: #333;
}

.driver-info strong {
    color:rgba(184, 37, 37, 0.84);
}

.badge-info {
    background-color:rgb(184, 23, 23);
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
    #modalImage {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #8B0000;
        transition: transform 0.3s ease-in-out;
    }
    #modalImage:hover {
        transform: scale(1.1);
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
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Drivers</a></li>
                <li class="breadcrumb-item active">Update Driver</li>
            </ol>

            <?php if (isset($success_msg)) { ?>
                <div class="alert alert-success" id="success-alert">
                    <?php echo $success_msg; ?>
                </div>
                <script>
                    setTimeout(function () {
                        document.getElementById("success-alert").style.display = "none";
                    }, 3000);
                </script>
            <?php } ?>

            <?php if (isset($error_msg)) { ?>
                <div class="alert alert-danger">
                    <?php echo $error_msg; ?>
                </div>
            <?php } ?>

            <div class="card mb-3">
                <div class="card-header">
                    <i class="fas fa-user-edit"></i> Update Driver
                </div>

                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="u_id" value="<?php echo $driver['u_id']; ?>">

                        <!-- Driver Photo Upload -->
                        <div class="form-group text-center mb-4">
                            <label>Driver Photo</label><br>
                            <?php if (!empty($driver['driver_image'])): ?>
                                <img src="<?php echo htmlspecialchars($driver['driver_image']); ?>" 
                                     alt="Current Driver Photo" 
                                     class="rounded-circle mb-3" 
                                     style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #8B0000;">
                            <?php else: ?>
                                <img src="images/drivers/default.png" 
                                     alt="Default Photo" 
                                     class="rounded-circle mb-3" 
                                     style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #8B0000;">
                            <?php endif; ?>
                            <div class="mt-3">
                                <input type="file" class="form-control-file" id="driver_image" name="driver_image" accept="image/*">
                                <small class="form-text text-muted">Upload a new photo (JPG, PNG, or GIF)</small>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" name="u_fname" class="form-control" value="<?php echo $driver['u_fname']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" name="u_lname" class="form-control" value="<?php echo $driver['u_lname']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Age</label>
                            <input type="number" name="u_age" class="form-control" value="<?php echo $driver['u_age']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="u_phone" class="form-control" value="<?php echo $driver['u_phone']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" name="u_addr" class="form-control" value="<?php echo $driver['u_addr']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="u_email" class="form-control" value="<?php echo $driver['u_email']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>License Number</label>
                            <input type="text" name="u_licence" class="form-control" value="<?php echo $driver['u_licence']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Experience</label>
                            <input type="text" name="u_experience" class="form-control" value="<?php echo $driver['u_experience']; ?>" required>
                        </div>

                      

                        <button type="submit" class="btn btn-primary">Update Driver</button>
                    </form>
                </div>
            </div>
        </div>

          <!-- End Form-->
        <?php 
    ?>
        </div>
      </div>
       
      <hr>
     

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
 <!--INject Sweet alert js-->
 <script src="vendor/js/swal.js"></script>

 <script>
function previewFile(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('previewImage');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

</body>

</html>
