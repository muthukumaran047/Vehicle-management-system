<?php
session_start();
include('vendor/inc/config.php'); 
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

if (isset($_POST['add_driver'])) {
    $u_fname = $_POST['u_fname'];
    $u_lname = $_POST['u_lname'];
    $u_email = $_POST['u_email'];
    $u_phone = $_POST['u_phone'];
    $u_addr = $_POST['u_addr'];
    $u_category = "Driver";
    $u_age = $_POST['u_age'];
    $u_licence = $_POST['u_licence'];
    $u_experience = $_POST['u_experience'];

    $query = "INSERT INTO tms_user (u_fname, u_lname, u_email, u_phone, u_addr, u_category, u_age, u_licence, u_experience) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $mysqli->prepare($query);

    if (!$stmt) {
        die("Prepare failed: " . $mysqli->error);
    }

    $stmt->bind_param("sssssssss", $u_fname, $u_lname, $u_email, $u_phone, $u_addr, $u_category, $u_age, $u_licence, $u_experience);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Driver Added Successfully!";
        header("Location: admin-add-driver.php"); // Redirect to list page
        exit;
    } else {
        $_SESSION['error'] = "Error: " . $stmt->error;
    }

    $stmt->close();
}



?>

<!DOCTYPE html>
<html lang="en">
<?php include('vendor/inc/head.php'); ?>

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

<?php include("vendor/inc/nav.php"); ?>

<div id="wrapper">
    <?php include('vendor/inc/sidebar.php'); ?>
    <div id="content-wrapper">
        <div class="container-fluid">
            <!-- Breadcrumbs-->
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Drivers</a></li>
                <li class="breadcrumb-item active">Add Driver</li>
            </ol>

            <div class="card animated fadeIn">
                <div class="card-header">Add Driver</div>
                <div class="card-body">
                    
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success">
                            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger">
                            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                       

                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" required class="form-control" name="u_fname">
                        </div>

                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" class="form-control" name="u_lname">
                        </div>

                        <div class="form-group">
                            <label>Age</label>
                            <input type="number" required class="form-control" name="u_age">
                        </div>

                        <div class="form-group">
                            <label>Contact</label>
                            <input type="text" class="form-control" name="u_phone">
                        </div>

                        <div class="form-group">
                            <label>License No.</label>
                            <input type="text" required class="form-control" name="u_licence">
                        </div>

                        <div class="form-group">
                            <label>Year of Experience</label>
                            <input type="number" required class="form-control" name="u_experience" min="0">
                        </div>

                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" class="form-control" name="u_addr">
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" class="form-control" name="u_email">
                        </div>

                        <button type="submit" name="add_driver" class="btn btn-custom">Add Driver</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="footer text-center">
    <?php include("vendor/inc/footer.php"); ?>
</footer>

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

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="vendor/datatables/jquery.dataTables.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.js"></script>
<script src="js/sb-admin.min.js"></script>
<script src="js/demo/datatables-demo.js"></script>

</body>
</html>
