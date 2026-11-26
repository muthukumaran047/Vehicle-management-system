<?php
session_start();
include('vendor/inc/config.php'); // Ensure this file correctly initializes `$mysqli`
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

if (isset($_POST['add_veh'])) {
    $v_name = $_POST['v_name'];
    $v_company = $_POST['v_company'];
    $v_reg_no = $_POST['v_reg_no'];
    $v_pass_no = $_POST['v_pass_no'];
    $v_driver = $_POST['v_driver'];
    $v_category = $_POST['v_category'];
    $v_fuel = $_POST['v_fuel'];
    $v_status = $_POST['v_status'];

    // File Upload
    $target_dir = "admin/images/vehicles/"; // Folder to store vehicle images
    $absolute_path = __DIR__ . "/images/vehicles/";
    if (!file_exists($absolute_path)) {
        mkdir($absolute_path, 0777, true);
    }
    $v_dpic = uniqid() . '_' . $_FILES["v_dpic"]["name"];
    $imageFileType = strtolower(pathinfo($v_dpic, PATHINFO_EXTENSION));
    $allowed_types = ["jpg", "jpeg", "png", "gif", "avif"];

    if (!empty($v_dpic) && in_array($imageFileType, $allowed_types)) {
        // Move uploaded file to the images directory
        $target_file = $absolute_path . $v_dpic;
        if (move_uploaded_file($_FILES["v_dpic"]["tmp_name"], $target_file)) {
            $v_dpic_path = $target_dir . $v_dpic; // Store the path relative to website root
        } else {
            $v_dpic_path = "admin/images/default.jpg"; // Fallback default image
        }
    } else {
        $v_dpic_path = "admin/images/default.jpg";
    }

    // Insert Data into Database
    $query = "INSERT INTO tms_vehicle (v_name, v_company, v_reg_no, v_pass_no, v_driver, v_category, v_fuel, v_status, v_dpic) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $mysqli->prepare($query);
    if (!$stmt) {
        die("Prepare failed: " . $mysqli->error);
    }

    $stmt->bind_param("sssssssss", $v_name, $v_company, $v_reg_no, $v_pass_no, $v_driver, $v_category, $v_fuel, $v_status, $v_dpic_path);
    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Vehicle Added Successfully!";
    } else {
        $_SESSION['error_msg'] = "Failed to add vehicle.";
    }
    header("Location: admin-add-vehicle.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<?php include('vendor/inc/head.php');?>

<head>

  <style>

     body { background-color: #f4f4f4; }

.card {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

.card-header {
    background: linear-gradient(90deg, #8B0000, #B22222);
    color: white;
    font-weight: bold;
    font-size: 20px;
    text-align: center;
    padding: 15px;
}

.btn-custom {
    background: linear-gradient(90deg, #8B0000, #B22222);
    color: white;
    font-weight: bold;
    transition: all 0.3s ease-in-out;
}

.btn-custom:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.form-control {
    border-radius: 8px;
    border: 1px solid #ccc;
}

.form-group label {
    font-weight: bold;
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
        <!-- Display Success or Error Message -->
        <?php if (isset($_SESSION['success_msg'])) { ?>
          <div class="alert alert-success">
            <strong>Success!</strong> <?php echo $_SESSION['success_msg']; ?>
          </div>
          <?php unset($_SESSION['success_msg']); // Clear the message after displaying ?>
        <?php } ?>

        <?php if (isset($_SESSION['error_msg'])) { ?>
          <div class="alert alert-danger">
            <strong>Error!</strong> <?php echo $_SESSION['error_msg']; ?>
          </div>
          <?php unset($_SESSION['error_msg']); // Clear the message after displaying ?>
        <?php } ?>

        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">Vehicles</a>
          </li>
          <li class="breadcrumb-item active">Add Vehicle</li>
        </ol>
        <hr>
        <div class="card">
        <div class="card-header">
          Add Vehicle
        </div>
        
        <div class="card-body">
          <!--Add User Form-->
         <!--Add Vehicle Form-->
<form method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label for="v_name">Vehicle Name</label>
        <input type="text" required class="form-control" id="v_name" name="v_name">
    </div>

    <div class="form-group">
        <label for="v_company">Vehicle Company Name</label>
        <select class="form-control" name="v_company" id="v_company">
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
        <label for="v_reg_no">Vehicle Registration Number</label>
        <input type="text" class="form-control" id="v_reg_no" name="v_reg_no">
    </div>

    <div class="form-group">
        <label for="v_pass_no">Vehicle Number Of Seats</label>
        <input type="text" class="form-control" id="v_pass_no" name="v_pass_no">
    </div>

    <div class="form-group">
        <label for="v_driver">Driver</label>
        <select class="form-control" name="v_driver" id="v_driver">
            <?php
            $ret = "SELECT * FROM tms_user WHERE u_category = 'Driver'";
            $stmt = $mysqli->prepare($ret);
            $stmt->execute();
            $res = $stmt->get_result();
            while ($row = $res->fetch_object()) {
            ?>
                <option><?php echo $row->u_fname . " " . $row->u_lname; ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="form-group">
        <label for="v_Type">Type</label>
        <select class="form-control" name="v_Type" id="v_Type">
            <option>Ac</option>
            <option>Non-Ac</option>
        </select>
    </div>

    <div class="form-group">
        <label for="v_category">Vehicle Category</label>
        <select class="form-control" name="v_category" id="v_category">
            <option>Bus</option>
            <option>Car</option>
            <option>Bike</option>
            <option>Van</option>
        </select>
    </div>

    <div class="form-group">
        <label for="v_fuel">Fuel Type</label>
        <select class="form-control" name="v_fuel" id="v_fuel">
            <option>Petrol</option>
            <option>Diesel</option>
            <option>Electric</option>
           
        </select>
    </div>

    <div class="form-group">
        <label for="v_status">Vehicle Status</label>
        <select class="form-control" name="v_status" id="v_status">
            <option>Booked</option>
            <option>Available</option>
        </select>
    </div>

    <div class="form-group">
        <label for="v_dpic">Vehicle Picture</label>
        <input type="file" class="btn btn-success" id="v_dpic" name="v_dpic">
    </div>

    <button type="submit" name="add_veh" class="btn btn-success">Add Vehicle</button>
</form>
<!-- End Form-->
            </div>
            </div>
            <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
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
