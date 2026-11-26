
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

    /* Custom Styles */
    .table-animate {
        animation: slideIn 0.5s ease-in;
    }
    
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .table thead {
        background: linear-gradient(45deg, #8b0000, #660000);
        color: white;
        animation: headerGlow 2s infinite alternate;
    }
    
    @keyframes headerGlow {
        from { box-shadow: 0 0 10px rgba(139, 0, 0, 0.1); }
        to { box-shadow: 0 0 15px rgba(139, 0, 0, 0.3); }
    }
    
    .table-hover tbody tr {
        transition: all 0.3s ease;
    }
    
    .table-hover tbody tr:hover {
        transform: scale(1.02);
        background-color: #ffe5e5;
    }
    
    .badge-pending {
        background-color: #ffc107;
        animation: pulse 1.5s infinite;
    }
    
    .badge-approved {
        background-color: #28a745;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    .modal-header {
        background: linear-gradient(45deg, #8b0000, #660000);
        color: white;
    }
    
    .vehicle-image {
        border-radius: 10px;
        transition: transform 0.3s ease;
    }
    
    .vehicle-image:hover {
        transform: scale(1.05);
    }
     /* Custom Styles */
     body {
        background-color: #f8f9fa;
    }
    .table-container {
        animation: fadeIn 0.8s ease-in-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .table thead {
        background: linear-gradient(45deg, #8b0000, #660000);
        color: white;
        text-transform: uppercase;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(139, 0, 0, 0.1);
        transform: scale(1.01);
        transition: all 0.3s ease-in-out;
    }
    
    .badge-pending {
        background-color: #ffc107;
        animation: pulse 1.5s infinite;
    }
    
    .badge-approved {
        background-color: #28a745;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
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
            <a href="#">Bookings</a>
          </li>
          <li class="breadcrumb-item active">View </li>
        </ol>

        <!-- Bookings -->
        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa-table"></i>
            Bookings</div>
          <div class="card-body">
            <div class="table-responsive">
            <table class="table table-hover data-table" id="dataTable">
            
            <thead class="table-header">
            <tr>
        <th>#</th>
        <th>Name</th>
        <th>Phone Number</th> <!-- Added missing header -->
        <th>Vehicle Type</th>
        <th>Vehicle Reg No</th>
        <th>Booking Date</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
</thead>
<tbody>
    <?php
    $ret = "SELECT * FROM tms_user as u 
            LEFT JOIN tms_vehicle as v ON u.u_car_regno = v.v_reg_no 
            WHERE u.u_car_book_status = 'Approved' OR u.u_car_book_status = 'Pending'";
    $stmt = $mysqli->prepare($ret);
    $stmt->execute();
    $res = $stmt->get_result();
    $cnt = 1;
    while ($row = $res->fetch_object()) { ?>
        <tr>
            <td><?php echo $cnt; ?></td>
            <td><?php echo $row->u_fname . ' ' . $row->u_lname; ?></td>
            <td><?php echo $row->u_phone; ?></td> <!-- Added missing phone number -->
            <td><?php echo $row->u_car_type; ?></td>
            <td><?php echo $row->u_car_regno; ?></td>
            <td><?php echo $row->u_car_bookdate; ?></td>
            <td>
                <?php if ($row->u_car_book_status == "Pending") { ?>
                    <span class="badge badge-pending"><?php echo $row->u_car_book_status; ?></span>
                <?php } else { ?>
                    <span class="badge badge-approved"><?php echo $row->u_car_book_status; ?></span>
                <?php } ?>
            </td>
            <td>
                <button type="button" class="btn btn-info" data-toggle="modal" data-target="#viewModal"
                    data-id="<?php echo $row->u_id; ?>"
                    data-vehicle-name="<?php echo $row->v_name; ?>"
                    data-vehicle-image="<?php echo !empty($row->v_dpic) ? $row->v_dpic : 'images/default.png'; ?>"
                    data-vehicle-regno="<?php echo $row->u_car_regno; ?>">View
                </button>
            </td>
        </tr>
    <?php $cnt++; } ?>
</tbody>
              </table>

            </div>
          </div>
          <div class="card-footer small text-muted">
            <?php
              date_default_timezone_set("Africa/Nairobi");
              echo "The time is " . date("h:i:sa");
            ?> 
          </div>
        </div>
        
        
        <?php include("vendor/inc/footer.php");?>
    </div>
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

    <!-- Modal for Viewing Booking Details -->
    <div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-labelledby="viewModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="viewModalLabel">Booking Details</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>

          <div class="modal-body">
            <div class="form-group">
              <label for="vehicle-name">Vehicle Name:</label>
              <input type="text" class="form-control" id="vehicle-name" readonly>
            </div>

            <div class="form-group">
              <label for="vehicle-regno">Vehicle Registration No:</label>
              <input type="text" class="form-control" id="vehicle-regno" readonly>
            </div>

            <div class="form-group">
              <label for="vehicle-image"></label>
              <img src="" id="vehicle-image" class="img-fluid" alt="Vehicle Image" width="200" height="120">
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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

    <script>
      // Pass data to modal when view button is clicked
      $('#viewModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var vehicleName = button.data('vehicle-name');
        var vehicleRegNo = button.data('vehicle-regno');
        var vehicleImage = button.data('vehicle-image');
        
        var modal = $(this);
        modal.find('#vehicle-name').val(vehicleName);
        modal.find('#vehicle-regno').val(vehicleRegNo);
        modal.find('#vehicle-image').attr('src', vehicleImage);
      });
    </script>
    
<script>
    // Modal Animation
    $('#viewModal').on('show.bs.modal', function (e) {
        var button = $(e.relatedTarget);
        var modal = $(this);
        
        // Add animation class
        modal.find('.modal-content').addClass('animate__animated animate__zoomIn');
        
        // Remove animation after completion
        setTimeout(function() {
            modal.find('.modal-content').removeClass('animate__animated animate__zoomIn');
        }, 500);
        
        // Update modal content
        modal.find('#vehicle-name').val(button.data('vehicle-name'));
        modal.find('#vehicle-regno').val(button.data('vehicle-regno'));
        modal.find('#vehicle-image').attr('src', button.data('vehicle-image'));
    });

    // Hover effects
    $('.btn').hover(
        function() { $(this).addClass('shadow'); },
        function() { $(this).removeClass('shadow'); }
    );
    </script>

</body>

</html>
