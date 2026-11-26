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

<head>

  <style>

    /* Fade-in Animation */
    .animated-table {
        animation: fadeIn 1s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Dark Red Table Header */
    .table-header {
        background: linear-gradient(90deg, #8B0000, #B22222);
        color: white;
        font-weight: bold;
        text-transform: uppercase;
    }

    /* Table Row Hover Effect */
    .table tbody tr {
        transition: all 0.3s ease-in-out;
    }

    .table tbody tr:hover {
        background-color: rgba(139, 0, 0, 0.1);
        transform: scale(1.02);
    }

    /* Table Borders and Spacing */
    .table {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .table td, .table th {
        padding: 12px 15px;
        text-align: center;
    }

    /* Breadcrumb Styling */
    .breadcrumb {
        border-radius: 10px;
        padding: 10px;
        font-size: 16px;
        background-color: #f8f9fa;
    }

    .breadcrumb a {
        color: #8B0000;
        font-weight: bold;
    }

    .breadcrumb-item.active {
        color: #B22222;
    }

    /* Card Styling */
    .card {
        border-radius: 10px;
        overflow: hidden;
        border: none;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        font-size: 18px;
        padding: 15px;
        background: linear-gradient(90deg, #8B0000, #B22222);
        color: white;
        border-bottom: none;
    }

    .card-footer {
        font-size: 14px;
        text-align: right;
        background-color: #f8f9fa;
        border-top: none;
    }

    /* Button Styling */
    .btn-custom {
        background: linear-gradient(90deg, #8B0000, #B22222);
        color: white;
        border: none;
        transition: all 0.3s ease-in-out;
    }

    .btn-custom:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    /* Image Zoom Effect */
    .img-zoom {
        transition: transform 0.3s ease;
        cursor: pointer;
    }

    .img-zoom:hover {
        transform: scale(1.1);
    }

  </style>

</head>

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
            <a href="#">User</a>
          </li>
          <li class="breadcrumb-item active">View Users</li>
        </ol>

        <!-- DataTables Example -->
        <div class="card mb-3 animated-table">
          <div class="card-header">
            <i class="fas fa-users"></i> Registered Users
          </div>
          <div class="card-body">
            <div class="table-responsive">
            <table class="table table-hover data-table" id="dataTable">
        
                <thead class="table-header">
                  <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Email</th>
                    <th>Action</th>
                  </tr>
                </thead>

                <?php
                    $ret="SELECT * FROM tms_user WHERE u_category = 'User' ORDER BY RAND() LIMIT 50 ";
                    $stmt= $mysqli->prepare($ret);
                    $stmt->execute();
                    $res=$stmt->get_result();
                    $cnt=1;
                    while($row=$res->fetch_object())
                {
                ?>

                <tbody>
                  <tr>
                    <td><?php echo $cnt;?></td>
                    <td><?php echo $row->u_fname;?> <?php echo $row->u_lname;?></td>
                    <td><?php echo $row->u_phone;?></td>
                    <td><?php echo $row->u_addr;?></td>
                    <td><?php echo $row->u_email;?></td>
                    <td>
                      <a href="admin-manage-single-usr.php?u_id=<?php echo $row->u_id;?>" class="btn btn-sm btn-custom"><i class="fa fa-user-edit"></i> Update</a>
                      <a href="admin-manage-user.php?del=<?php echo $row->u_id;?>" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i> Delete</a>
                    </td>
                  </tr>
                </tbody>
                <?php $cnt++; }?>

              </table>
            </div>
          </div>
          <div class="card-footer small text-muted">

            <?php
              date_default_timezone_set("Africa/Nairobi");
              echo "Generated: " . date("h:i:sa");
            ?> 
            
          </div>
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

</body>

</html>
