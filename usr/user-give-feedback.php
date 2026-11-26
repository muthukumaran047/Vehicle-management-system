<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['u_id'];
  //Add USer
  if(isset($_POST['give_feedback']))
    {

            $f_uname=$_POST['f_uname'];
            $f_content = $_POST['f_content'];
            $query="insert into tms_feedback (f_uname, f_content) values(?,?)";
            $stmt = $mysqli->prepare($query);
            $rc=$stmt->bind_param('ss', $f_uname, $f_content);
            $stmt->execute();
                if($stmt)
                {
                    $succ = "Feedback Submitted";
                }
                else 
                {
                    $err = "Please Try Again Later";
                }
            }
?>

<!DOCTYPE html>
<html lang="en">
<?php include('vendor/inc/head.php');?>

<head>

  <style>
    :root {
      --navy-blue: #001f3f;
      --sky-blue: #0074D9;
      --off-white: #f8f9fa;
    }

    body {
      background: var(--off-white);
      animation: fadeIn 0.8s ease-out;
    }

    /* Modern Card Design */
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,31,63,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      background: linear-gradient(145deg, #ffffff, #f8f9fa);
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(0,31,63,0.15);
    }

    .card-header {
      background: var(--navy-blue);
      color: white;
      border-radius: 15px 15px 0 0 !important;
      font-weight: 600;
      letter-spacing: 1px;
    }

    /* Enhanced Form Styling */
    .form-group label {
      color: var(--navy-blue);
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .form-control {
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      padding: 15px;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: var(--sky-blue);
      box-shadow: 0 0 15px rgba(0,116,217,0.2);
    }

    /* Animated Submit Button */
    .btn-success {
      background: linear-gradient(45deg, var(--navy-blue), var(--sky-blue));
      border: none;
      padding: 12px 30px;
      border-radius: 8px;
      font-weight: 600;
      letter-spacing: 0.5px;
      transition: all 0.4s cubic-bezier(0.4,0,0.2,1);
    }

    .btn-success:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0,31,63,0.2);
      background: linear-gradient(45deg, var(--sky-blue), var(--navy-blue));
    }

    /* Floating Label Animation */
    .form-group {
      position: relative;
      margin-bottom: 1.5rem;
    }

    .floating-label {
      position: absolute;
      top: 50%;
      left: 15px;
      transform: translateY(-50%);
      color: #666;
      pointer-events: none;
      transition: all 0.3s ease;
    }

    .form-control:focus ~ .floating-label,
    .form-control:not(:placeholder-shown) ~ .floating-label {
      top: -10px;
      left: 10px;
      font-size: 12px;
      color: var(--sky-blue);
      background: white;
      padding: 0 5px;
    }

    /* Page Load Animation */
    @keyframes slideUpFade {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .animated-card {
      animation: slideUpFade 0.8s ease-out;
    }

    /* Hover Effects for Breadcrumbs */
    .breadcrumb-item a {
      color: var(--navy-blue);
      transition: color 0.3s ease;
    }

    .breadcrumb-item a:hover {
      color: var(--sky-blue);
      text-decoration: none;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: var(--off-white);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--navy-blue);
      border-radius: 4px;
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
      <?php if(isset($succ)) {?>
                        <!--This code for injecting an alert-->
        <script>
                    setTimeout(function () 
                    { 
                        swal("Success!","<?php echo $succ;?>!","success");
                    },
                        100);
        </script>

        <?php } ?>
        <?php if(isset($err)) {?>
        <!--This code for injecting an alert-->
        <script>
                    setTimeout(function () 
                    { 
                        swal("Failed!","<?php echo $err;?>!","Failed");
                    },
                        100);
        </script>

        <?php } ?>

        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="user-dashboard.php">Dashboard</a>
          </li>
          <li class="breadcrumb-item ">Feedbacks</li>
        </ol>

        <hr>
        <div class="card">
        <div class="card-header">
          Give Feedback
        </div>

        <div class="card-body">
          <!--Add User Form-->
          <form method ="POST"> 
            <?php
                $aid=$_SESSION['u_id'];
                $ret="select * from tms_user where u_id=?";
                $stmt= $mysqli->prepare($ret) ;
                $stmt->bind_param('i',$aid);
                $stmt->execute() ;//ok
                $res=$stmt->get_result();
                //$cnt=1;
                while($row=$res->fetch_object())
                     {
            ?>

            <div class="form-group">
                <label for="exampleInputEmail1">My Name</label>
                <input type="text" required readonly class="form-control" value="<?php echo $row->u_fname;?> <?php echo $row->u_lname;?> " id="exampleInputEmail1" name="f_uname">
            </div>

            <?php }?>
            <div class="form-group">
                <label for="exampleInputEmail1">My Testimonial</label>
                <textarea type="text" class="form-control" placeholder = "Give Your Feedback" id="exampleInputEmail1" name="f_content"></textarea>
            </div>
            
            <button type="submit" name="give_feedback" class="btn btn-success">Give Feedback</button>
          </form>
          <!-- End Form-->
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
          <a class="btn btn-danger" href="user-logout.php">Logout</a>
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
