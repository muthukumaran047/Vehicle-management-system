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

  /* Custom CSS for Animations and Styling */
  body {
    background: #f8f9fc;
  }

  /* Table Header Animation */
  @keyframes fadeInHeader {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  thead {
    background: linear-gradient(45deg, #8b0000, #660000);
    color: white;
    animation: fadeInHeader 0.8s ease-in-out;
  }
  
  /* Table Styles */
  .table {
    width: 100%;
    background: white;
    border-collapse: separate;
    border-spacing: 0;
    margin-bottom: 0;
    border: 1px solid #dee2e6;
  }

  /* Table Container */
  .table-responsive {
    margin: 15px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
    overflow-x: auto;
  }

  /* Table Cell Spacing and Alignment */
  .table th {
    background: linear-gradient(45deg, #8b0000, #660000);
    color: white;
    font-weight: bold;
    padding: 12px 15px;
    text-align: center;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    border-bottom: 3px solid #8b0000;
  }

  .table td {
    padding: 12px 15px;
    text-align: center;
    vertical-align: middle;
    font-size: 14px;
    border-bottom: 1px solid #dee2e6;
    color: #333;
  }

  /* Fix the width of specific columns */
  .table th:nth-child(1), 
  .table td:nth-child(1) { /* # column */
    width: 50px;
  }

  .table th:nth-child(4), 
  .table td:nth-child(4) { /* Image column */
    width: 120px;
  }

  .table th:nth-child(2), 
  .table td:nth-child(2), /* Name */
  .table th:nth-child(5), 
  .table td:nth-child(5) { /* Vehicle Name */
    min-width: 150px;
  }

  .table th:nth-child(3), 
  .table td:nth-child(3) { /* Phone */
    width: 120px;
  }

  /* Ensure content doesn't wrap awkwardly */
  .table td, .table th {
    white-space: nowrap;
  }

  /* Table Row Animation */
  @keyframes fadeInRow {
    from { opacity: 0; transform: translateX(-20px); }
    to { opacity: 1; transform: translateX(0); }
  }

  tbody tr {
    animation: fadeInRow 0.5s ease-in-out;
    background: white;
    transition: all 0.2s ease;
    height: 70px;
  }

  /* Zebra striping for better readability */
  tbody tr:nth-child(even) {
    background-color: #f8f9fc;
  }

  /* Hover Effects */
  tbody tr:hover {
    background-color: #fff5f5 !important;
    transform: translateY(-2px);
    box-shadow: 0 2px 8px rgba(139, 0, 0, 0.15);
  }

  /* Improve spacing between rows */
  tbody tr:not(:last-child) {
    border-bottom: 1px solid #dee2e6;
  }

  /* Badge Styling */
  .badge {
    padding: 8px 12px;
    font-size: 12px;
    font-weight: 600;
    border-radius: 15px;
    letter-spacing: 0.5px;
    display: inline-block;
    margin: 0 3px;
  }

  .badge-success {
    background-color: #28a745;
    color: white;
    border: none;
  }

  .badge-warning {
    background-color: #ffc107;
    color: #000;
  }

  .badge-danger {
    background-color: #dc3545;
    color: white;
  }

  .badge:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
  }

  /* Image Styling */
  .animated-img {
    padding: 3px;
    background-color: #fff;
    border: 2px solid #dee2e6;
    border-radius: 8px;
    width: 80px;
    height: 50px;
    object-fit: cover;
    transition: all 0.3s ease-in-out;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }

  .animated-img:hover {
    transform: scale(1.15);
    border-color: #8b0000;
    box-shadow: 0 4px 12px rgba(139, 0, 0, 0.3);
  }
  
  /* Prevent image distortion */
  td img {
    max-width: 80px;
    max-height: 50px;
    display: block;
    margin: 0 auto;
  }

  /* Card Styling */
  .card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
    overflow: hidden;
  }

  .card-header {
    background: linear-gradient(45deg, #8b0000, #660000);
    color: white;
    padding: 15px 20px;
    font-weight: 600;
    letter-spacing: 0.5px;
  }

  .card-body {
    padding: 0;
  }

  .card-footer {
    background-color: #f8f9fc;
    border-top: 1px solid #dee2e6;
    padding: 15px;
    color: #666;
  }

  /* Breadcrumb Styling */
  .breadcrumb {
    background: #fff;
    border-radius: 8px;
    padding: 10px 15px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
  }

  .breadcrumb-item a {
    color: #8b0000;
    text-decoration: none;
    transition: color 0.3s ease;
  }

  .breadcrumb-item a:hover {
    color: #660000;
  }

  /* Footer Styling */
  .card-footer {
    background: #fff;
    border-top: 1px solid #eee;
    font-size: 14px;
    color: #666;
  }

  /* Scroll to Top Button */
  .scroll-to-top {
    background: #8b0000;
    color: white;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
  }

  .scroll-to-top:hover {
    background: #660000;
    transform: translateY(-5px);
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
                    <th>Phone</th>
                    <th>Vehicle Image</th>
                    <th>Vehicle Name</th>
                    <th>Vehicle Type</th>
                    <th>Vehicle Reg No</th>
                    <th>Booking Date</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                
                <tbody>
                <?php
                  // Fetch bookings with vehicle details
                  $ret="SELECT * FROM tms_user as u 
                        JOIN tms_vehicle as v ON u.u_car_regno = v.v_reg_no 
                        WHERE u.u_car_book_status = 'Approved' OR u.u_car_book_status = 'Pending' "; // Get all bookings
                  $stmt= $mysqli->prepare($ret);
                  $stmt->execute(); // Execute the query
                  $res=$stmt->get_result();
                  $cnt=1;
                  while($row=$res->fetch_object())
                {
                ?>

<tr>
    <td><?php echo $cnt;?></td>
    <td><?php echo htmlspecialchars($row->u_fname);?> <?php echo htmlspecialchars($row->u_lname);?></td>
    <td><?php echo htmlspecialchars($row->u_phone);?></td>
    <td>
        <img src="images/vehicles/<?php echo htmlspecialchars($row->v_dpic ? basename($row->v_dpic) : 'default.png'); ?>" 
             alt="Vehicle Image" 
             width="80" 
             height="50" 
             class="img-thumbnail animated-img"
             onerror="this.src='vendor/img/default.jpg';"
             style="object-fit: cover; border: 2px solid #dee2e6; border-radius: 8px;">
    </td>
    <td><?php echo htmlspecialchars($row->v_name);?></td>
    <td><?php echo htmlspecialchars($row->u_car_type);?></td>
    <td><?php echo $row->u_car_regno;?></td>
    <td><?php echo $row->u_car_bookdate;?></td>
    <td>
        <?php 
        if($row->u_car_book_status == "Pending"){ 
            echo '<span class="badge badge-warning">'.$row->u_car_book_status.'</span>'; 
        } else { 
            echo '<span class="badge badge-success">'.$row->u_car_book_status.'</span>';
        }
        ?>
    </td>
    <td>
        <!-- Action Buttons (Approve, Delete) -->
        <a href="admin-approve-booking.php?u_id=<?php echo $row->u_id;?>" class="badge badge-success">
            <i class="fa fa-check"></i> Approve
        </a>
        <a href="admin-delete-booking.php?u_id=<?php echo $row->u_id;?>" class="badge badge-danger">
            <i class="fa fa-trash"></i> Delete
        </a>
    </td>
</tr>

                  <?php  $cnt = $cnt +1; } ?>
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
        <!-- /.container-fluid -->

        
            <?php include("vendor/inc/footer.php"); ?>
        </div>
    </div>
    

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
