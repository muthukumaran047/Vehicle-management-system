<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['a_id'];
?>

<!DOCTYPE html>
<html lang="en">
<?php include('vendor/inc/head.php');?>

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
        .btn {
        transition: all 0.3s ease-in-out;
        border-radius: 8px;
    }

    .btn-outline-success {
        color: white;
        border-color: #28a745;
        background-color: transparent;
        animation: pulse 1.5s infinite alternate;
    }

    .btn-outline-success:hover {
        background-color: #28a745;
        color: white;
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
    .scroll-to-top {
        background: linear-gradient(45deg, #8b0000, #660000);
    }

    .scroll-to-top:hover {
        background: linear-gradient(45deg, #a52a2a, #8b0000);
    }

    .footer {
        background: #660000;
        padding: 10px;
        text-align: center;
        color: white;
    }

</style>

<body id="page-top">

 <?php include("vendor/inc/nav.php");?>


  <div id="wrapper">

    <!-- Sidebar -->
    <?php include('vendor/inc/sidebar.php');?>

    <div id="content-wrapper">

      <div class="container-fluid">

         <!-- Breadcrumbs-->
         <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">Feedbacks</a>
          </li>
          <li class="breadcrumb-item active">Manage</li>
        </ol>

        <!--Bookings-->
        <div class="card mb-3">
        <div class="card-header">
            <i class="fas fa fa-comments"></i>
                Client Feedbacks</div>
          <div class="card-body">
            <div class="table-responsive">
            <table class="table table-hover data-table" id="dataTable">
            
            <thead class="table-header">
                  <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Feedback</th>
                    <th>Action</th>
                  </tr>
                </thead>
                
                <tbody>
                <?php

                    $ret="SELECT * FROM tms_feedback "; 
                    $stmt= $mysqli->prepare($ret) ;
                    $stmt->execute() ;//ok
                    $res=$stmt->get_result();
                    $cnt=1;
                    while($row=$res->fetch_object())
                {
                ?>

                  <tr>
                    <td><?php echo $cnt;?></td>
                    <td><?php echo $row->f_uname;?></td>
                    <td><?php echo $row->f_content;?></td>
                    <td>
                        <a href="admin-approve-feedback.php?f_id=<?php echo $row->f_id;?>" class="badge badge-success"><i class = "fa fa-check"></i> Publish</a>
                    </td>
                  </tr>

                  <?php  $cnt = $cnt +1; }?>
                  
                </tbody>
              </table>

            </div>
          </div>
          <div class="card-footer small text-muted">
            <?php
              date_default_timezone_set("Africa/Nairobi");
              echo "Generated On : " . date("h:i:sa");
            ?> 
        </div>
      </div>
      <!-- /.container-fluid -->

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
  <script src="vendor/datatables/jquery.dataTables.js"></script>
  <script src="vendor/datatables/dataTables.bootstrap4.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="js/sb-admin.min.js"></script>

  <!-- Demo scripts for this page-->
  <script src="js/demo/datatables-demo.js"></script>
<!-- Table Animation -->

<script>

    $(document).ready(function () {
        $('#dataTable tbody tr').each(function (index) {
            $(this).css('opacity', '0');
            setTimeout(() => {
                $(this).css({
                    'opacity': '1',
                    'transform': 'translateY(0px)'
                });
            }, index * 150);
        });
    });

    // Hover Effects
    $('.btn').hover(
        function () {
            $(this).addClass('shadow-lg');
        },
        function () {
            $(this).removeClass('shadow-lg');
        }
    );

</script>

</body>

</html>
