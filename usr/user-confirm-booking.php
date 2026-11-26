<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['u_id'];
  //Add Booking
  if(isset($_POST['book_vehicle']))
    {
            $u_id = $_SESSION['u_id'];
            $u_car_type = $_POST['u_car_type'];
            $u_car_regno  = $_POST['u_car_regno'];
            $u_car_bookdate = $_POST['u_car_bookdate'];
            $u_car_book_status  = $_POST['u_car_book_status'];
            
            $query="update tms_user set u_car_type=?, u_car_bookdate=?, u_car_regno=?, u_car_book_status=? where u_id=?";
            $stmt = $mysqli->prepare($query);
            $rc=$stmt->bind_param('ssssi', $u_car_type, $u_car_bookdate, $u_car_regno, $u_car_book_status, $u_id);
            $stmt->execute();
                if($stmt)
                {
                    $succ = "Booking Submitted";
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

<style>
  
</style>

<body id="page-top">
 <?php include("vendor/inc/nav.php");?>
  <div id="wrapper">
    <?php include("vendor/inc/sidebar.php");?>
    <div id="content-wrapper">
      <div class="container-fluid">
      <?php if(isset($succ)) {?>

        <script>
            setTimeout(function () { 
                swal("Success!","<?php echo $succ;?>!","success");
            }, 100);
        </script>

        <?php } ?>
        <?php if(isset($err)) {?>

        <script>
            setTimeout(function () { 
                swal("Failed!","<?php echo $err;?>!","error");
            }, 100);
        </script>

        <?php } ?>

        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="user-dashboard.php" style="color:#ffcc00;">Dashboard</a>
          </li>
          <li class="breadcrumb-item">Vehicle</li>
          <li class="breadcrumb-item ">Book Vehicle</li>
          <li class="breadcrumb-item active">Confirm Booking</li>
        </ol>

        <hr>
        <div class="card">
        <div class="card-header">
          Confirm Booking
        </div>

        <div class="card-body">
          <?php
            $aid=$_GET['v_id'];
            $ret="SELECT * FROM tms_vehicle WHERE v_id=?";
            $stmt= $mysqli->prepare($ret);
            $stmt->bind_param('i',$aid);
            $stmt->execute();
            $res=$stmt->get_result();
            while($row=$res->fetch_object())
        {
        ?>

          <form method ="POST"> 
          <div class="form-group">
                <label for="vehicle_name">Vehicle Name</label>
                <input type="text" value="<?php echo $row->v_name;?>" readonly class="form-control" name="u_car_name">
            </div>

            <div class="form-group">
                <label for="vehicle_category">Vehicle Category</label>
                <input type="text" value="<?php echo $row->v_category;?>" readonly class="form-control" name="u_car_type">
            </div>

            <div class="form-group">
                <label for="vehicle_reg_no">Vehicle Registration Number</label>
                <input type="text" value="<?php echo $row->v_reg_no;?>" readonly class="form-control" name="u_car_regno">
            </div>

            <div class="form-group">
                <label for="vehicle_image">Vehicle Image</label><br>
                <?php
                // Get the image path from database
                $imagePath = $row->v_dpic;
                
                // If the path starts with 'admin/', remove it since we're already going up one directory
                if (strpos($imagePath, 'admin/') === 0) {
                    $imagePath = substr($imagePath, 6); // Remove 'admin/'
                }
                
                // Construct the correct path
                $imageFullPath = "../admin/" . $imagePath;
                ?>
                <img src="<?php echo htmlspecialchars($imageFullPath); ?>" 
                     width="200" 
                     height="150" 
                     class="img-thumbnail" 
                     style="animation: fadeIn 1s; object-fit: cover;"
                     onerror="this.src='../admin/vendor/img/default.jpg';">
            </div>
            
            <div class="form-group">
                <label for="booking_date">Booking Date</label>
                <input type="date" class="form-control" name="u_car_bookdate" required>
            </div>

            <div class="form-group" style="display:none">
                <label for="book_status">Book Status</label>
                <input type="text" value="Pending" class="form-control" name="u_car_book_status">
            </div>
            
            <button type="submit" name="book_vehicle" class="btn btn-success">Confirm Booking</button>
          </form>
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
