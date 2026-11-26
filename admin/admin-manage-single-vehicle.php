<?php
session_start();
include('vendor/inc/config.php'); // Database connection
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

// Fetch driver details
if (isset($_GET['v_id'])) {
    $v_id = intval($_GET['v_id']);  // Correct variable name
    $result = $mysqli->query("SELECT * FROM tms_vehicle WHERE v_id = $v_id");

    if (!$result) {
        die("Error fetching vehicle details: " . $mysqli->error); // Debugging
    }

    $driver = $result->fetch_assoc();
}


// Handle Update Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $v_id = $_GET['v_id'];
    $v_name = $_POST['v_name'];
    $v_company = $_POST['v_company'];
    $v_reg_no = $_POST['v_reg_no'];
    $v_category = $_POST['v_category'];
    $v_fuel = $_POST['v_fuel'];
    $v_status = $_POST['v_status'];
    $v_driver = $_POST['v_driver'];

    // Handle file upload
    $target_dir = "images/vehicles/"; // Folder to store vehicle images
    $absolute_path = __DIR__ . "/images/vehicles/";
    if (!file_exists($absolute_path)) {
        mkdir($absolute_path, 0777, true);
    }
    $v_dpic = uniqid() . '_' . $_FILES["v_dpic"]["name"];
    $imageFileType = strtolower(pathinfo($v_dpic, PATHINFO_EXTENSION));
    $allowed_types = ["jpg", "jpeg", "png", "gif", "avif"];

    if (!empty($_FILES["v_dpic"]["name"]) && in_array($imageFileType, $allowed_types)) {
        $target_file = $absolute_path . $v_dpic;
        if (move_uploaded_file($_FILES["v_dpic"]["tmp_name"], $target_file)) {
            $v_dpic_path = "admin/images/vehicles/" . $v_dpic; // Store the relative path
        } else {
            echo "<script>alert('Image Upload Failed');</script>";
            // Keep existing image if upload fails
            $stmt_img = $mysqli->prepare("SELECT v_dpic FROM tms_vehicle WHERE v_id = ?");
            $stmt_img->bind_param("i", $v_id);
            $stmt_img->execute();
            $stmt_img->bind_result($v_dpic_path);
            $stmt_img->fetch();
            $stmt_img->close();
        }
    } else {
        // Keep existing image if no new one is uploaded
        $stmt_img = $mysqli->prepare("SELECT v_dpic FROM tms_vehicle WHERE v_id = ?");
        $stmt_img->bind_param("i", $v_id);
        $stmt_img->execute();
        $stmt_img->bind_result($v_dpic_path);
        $stmt_img->fetch();
        $stmt_img->close();
    }

    // Update query
    $query = "UPDATE tms_vehicle SET v_name=?, v_company=?, v_reg_no=?, v_driver=?, v_category=?, v_fuel=?, v_dpic=?, v_status=? WHERE v_id=?";
    $stmt = $mysqli->prepare($query);
    if (!$stmt) {
        die("Prepare failed: " . $mysqli->error);
    }

    $stmt->bind_param('ssssssssi', $v_name, $v_company, $v_reg_no, $v_driver, $v_category, $v_fuel, $v_dpic_path, $v_status, $v_id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = 'Vehicle Updated Successfully!';
        echo "<script>window.location.href = window.location.href;</script>"; // Reload the same page
        exit();
    } else {
        $_SESSION['error_message'] = 'Update Failed: ' . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<?php include('vendor/inc/head.php');?>

<head>

    <style>
        /* Custom Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animated-card {
            animation: fadeIn 0.6s ease-out;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            border-radius: 15px;
            border: none;
            transition: transform 0.3s ease;
        }

        .animated-card:hover {
            transform: translateY(-5px);
        }

        .form-control {
            border-radius: 8px;
            transition: all 0.3s ease;
            border: 2px solid #e9ecef;
        }

        .form-control:focus {
            border-color: #8B0000;
            box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.25);
        }

        .input-group-prepend span {
            background-color: #8B0000;
            color: white;
            border: none;
            border-radius: 8px 0 0 8px;
        }

        .upload-card {
            border: 2px dashed #8B0000;
            background: rgba(139, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .upload-card:hover {
            background: rgba(139, 0, 0, 0.1);
            transform: scale(1.02);
        }

        .upload-card img {
            transition: transform 0.3s ease;
            border-radius: 10px;
        }

        .upload-card:hover img {
            transform: scale(1.05);
        }

        .btn-custom {
            background: #8B0000;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .btn-custom:hover {
            background: #6B0000;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 0, 0, 0.3);
        }

        .breadcrumb {
            background: rgba(139, 0, 0, 0.1);
            border-radius: 8px;
            padding: 15px 20px;
        }

        .form-group label {
            font-weight: 600;
            color: #444;
            margin-bottom: 8px;
        }

        .card-header {
            background: #8B0000;
            color: white;
            border-radius: 15px 15px 0 0 !important;
            font-size: 1.4rem;
            padding: 20px 30px;
        }
        body {
            background: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 0.5s ease-in-out;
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
        .btn-custom {
            background: linear-gradient(45deg, #6a11cb, #2575fc);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            transition: all 0.3s ease-in-out;
            font-weight: bold;
            text-transform: uppercase;
        }
        .btn-custom:hover {
            transform: scale(1.05);
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }
        .form-control {
            border-radius: 8px;
            border: 2px solid #dee2e6;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 0 3px rgba(106, 17, 203, 0.25);
        }

    </style>

</head>

<body id="page-top">
    <!-- Navigation Bar -->
    <?php include("vendor/inc/nav.php");?>
    
    <div id="wrapper">
        <!-- Sidebar -->
        <?php include("vendor/inc/sidebar.php");?>

        <div class="container-fluid">
                <?php if(isset($_SESSION['success_message'])) { ?>
                <script>
                    setTimeout(function () {
                        swal("Success!", "<?php echo $_SESSION['success_message']; ?>", "success");
                    }, 100);
                </script>
                <?php unset($_SESSION['success_message']); } ?>

                <?php if(isset($_SESSION['error_message'])) { ?>
                <script>
                    setTimeout(function () {
                        swal("Failed!", "<?php echo $_SESSION['error_message']; ?>", "error");
                    }, 100);
                </script>
                <?php unset($_SESSION['error_message']); } ?>


                <!-- Breadcrumbs -->
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="#">Vehicles</a>
                    </li>
                    <li class="breadcrumb-item active">Update Vehicle</li>
                </ol>
                <hr>

                <div class="card">
                    <div class="card-header">Update Vehicle</div>
                    <div class="card-body">

                    <?php
                        $aid = $_GET['v_id'];
                        $ret = "SELECT * FROM tms_vehicle WHERE v_id=?";
                        $stmt = $mysqli->prepare($ret);
                        $stmt->bind_param('i', $aid);                       
                        $stmt->execute();
                        $res = $stmt->get_result();
                        while ($row = $res->fetch_object()) { ?>


                          <form method="POST" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label>Vehicle Name</label>
                                    <input type="text" value="<?php echo $row->v_name; ?>" required class="form-control" name="v_name">
                                </div>

                                <div class="form-group">
                                    <label>Vehicle Company Name</label>
                                    <select class="form-control" name="v_company">
                                        <option>Honda</option>
                                        <option>Maruti Suzuki</option>
                                        <option>Tata Motors</option>
                                        <option>Mahindra</option>
                                        <option>Toyota</option>
                                        <option>Tesla</option>
                                        <option>Ford</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Vehicle Registration Number</label>
                                    <input type="text" value="<?php echo $row->v_reg_no; ?>" class="form-control" name="v_reg_no">
                                </div>

                                <div class="form-group">
                                    <label>Driver</label>
                                    <input type="text" value="<?php echo $row->v_driver; ?>" class="form-control" name="v_driver">
                                </div>

                                <div class="form-group">
                                    <label>Vehicle Category</label>
                                    <select class="form-control" name="v_category">
                                        <option value="Bus">Bus</option>
                                        <option value="Car">Car</option>
                                        <option value="Van">Van</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Fuel Type</label>
                                    <select class="form-control" name="v_fuel">
                                        <option>Petrol</option>
                                        <option>Diesel</option>
                                        <option>Electric</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Vehicle Status</label>
                                    <select class="form-control" name="v_status">
                                        <option>Booked</option>
                                        <option>Available</option>
                                    </select>
                                </div>

                                <div class="card form-group" style="width: 30rem">
                                    <img src="images/default.png<?php echo $row->v_dpic; ?>" class="card-img-top">
                                    <div class="card-body">
                                        <h5 class="card-title">Vehicle Picture</h5>
                                        <input type="file" class="btn btn-success" name="v_dpic">
                                    </div>
                                </div>

                                <button type="submit" name="update_veh" class="btn btn-success">Update Vehicle</button>
                            </form>
          <!-- End Form-->
          <?php }?>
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

</body>

</html>
