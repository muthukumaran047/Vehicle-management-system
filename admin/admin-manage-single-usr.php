<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid = $_SESSION['a_id'];
  
  // Update User
  if (isset($_POST['update_user'])) {
      $u_id       = $_GET['u_id'];
      $u_fname    = $_POST['u_fname'];
      $u_lname    = $_POST['u_lname'];
      $u_phone    = $_POST['u_phone'];
      $u_addr     = $_POST['u_addr'];
      $u_email    = $_POST['u_email'];
    
      $u_category = $_POST['u_category'];
      
      $query = "UPDATE tms_user SET u_fname=?, u_lname=?, u_phone=?, u_addr=?, u_category=?, u_email=?, u_pwd=? WHERE u_id=?";
      $stmt  = $mysqli->prepare($query);
      $rc    = $stmt->bind_param('sssssssi', $u_fname, $u_lname, $u_phone, $u_addr, $u_category, $u_email, $u_pwd, $u_id);
      $stmt->execute();
      if ($stmt) {
          $succ = "User Updated";
      } else {
          $err = "Please Try Again Later";
      }
  }
?>

<!DOCTYPE html>
<html lang="en">

<?php include('vendor/inc/head.php'); ?>

<head>

  <style>

    /* Card Fade-In Animation */
    .fade-in {
      animation: fadeInUp 0.8s ease-out;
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
    /* Button Hover Animation */
    .btn-animated {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .btn-animated:hover {
      transform: scale(1.05);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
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
  <!-- Navigation -->
  <?php include("vendor/inc/nav.php"); ?>

  <div id="wrapper">
    <!-- Sidebar -->
    <?php include("vendor/inc/sidebar.php"); ?>
    <!-- End Sidebar -->

    <div id="content-wrapper">
      <div class="container-fluid">
        <?php if (isset($succ)) { ?>
          <script>
            setTimeout(function () {
              swal("Success!", "<?php echo $succ; ?>!", "success");
            }, 100);
          </script>

        <?php } ?>
        <?php if (isset($err)) { ?>
          <script>
            setTimeout(function () {
              swal("Failed!", "<?php echo $err; ?>!", "error");
            }, 100);
          </script>
        <?php } ?>

        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">Users</a>
          </li>
          <li class="breadcrumb-item active">Update User</li>
        </ol>
        <hr>

        <!-- Update User Card -->
        <div class="card fade-in">
          <div class="card-header">
            Update User
          </div>
          <div class="card-body">

            <?php
              $uid = $_GET['u_id'];
              $ret = "SELECT * FROM tms_user WHERE u_id=?";
              $stmt = $mysqli->prepare($ret);
              $stmt->bind_param('i', $uid);
              $stmt->execute();
              $res = $stmt->get_result();
              while ($row = $res->fetch_object()) {
            ?>

              <form method="POST">
                <div class="form-group">
                  <label for="exampleInputEmail1">First Name</label>
                  <input type="text" value="<?php echo $row->u_fname; ?>" required class="form-control" id="exampleInputEmail1" name="u_fname">
                </div>

                <div class="form-group">
                  <label for="exampleInputEmail1">Last Name</label>
                  <input type="text" class="form-control" value="<?php echo $row->u_lname; ?>" id="exampleInputEmail1" name="u_lname">
                </div>

                <div class="form-group">
                  <label for="exampleInputEmail1">Contact</label>
                  <input type="text" class="form-control" value="<?php echo $row->u_phone; ?>" id="exampleInputEmail1" name="u_phone">
                </div>

                <div class="form-group">
                  <label for="exampleInputEmail1">Address</label>
                  <input type="text" class="form-control" value="<?php echo $row->u_addr; ?>" id="exampleInputEmail1" name="u_addr">
                </div>

                <div class="form-group" style="display:none">
                  <label for="exampleInputEmail1">Category</label>
                  <input type="text" class="form-control" id="exampleInputEmail1" value="User" name="u_category">
                </div>

                <div class="form-group">
                  <label for="exampleInputEmail1">Email address</label>
                  <input type="email" value="<?php echo $row->u_email; ?>" class="form-control" name="u_email">
                </div>

               
                <button type="submit" name="update_user" class="btn btn-success btn-animated">Update User</button>
              </form>

            <?php } ?>
          </div>
        </div>
        <hr>

        <!-- Sticky Footer -->
        <?php include("vendor/inc/footer.php"); ?>
      </div>
      <!-- /.content-wrapper -->
    </div>
    <!-- /#wrapper -->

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
    <!-- Inject SweetAlert JS -->
    <script src="vendor/js/swal.js"></script>
    
    <!-- Custom Animation Scripts -->
    <script>

      // Fade in the update card on page load
      window.addEventListener('load', function () {
        const card = document.querySelector('.card');
        if (card) {
          card.classList.add('visible');
        }
      });
    </script>

  </body>
  
</html>
