<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['u_id'];
   
?>

<!DOCTYPE html>
<html lang="en">
<?php include("vendor/inc/head.php");?>

<head>

  <style>
:root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-bg: #f8f9fa;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
        }


        .data-table {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }

        .data-table thead {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(52, 152, 219, 0.05);
        }

        .status-badge {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 500;
        }

        .vehicle-img {
            width: 80px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .vehicle-img:hover {
            transform: scale(1.8);
            z-index: 100;
        }

        .animated-entrance {
            animation: fadeInUp 0.6s ease;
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

        .custom-alert {
            border-radius: 10px;
            border-left: 5px solid;
        }
.badge {
  animation: pulse 1.5s infinite;
}
/* CSS for pagination */
.pagination .page-item .page-link {
  color:  #07294d ; /* Blue text */
  border: 1px solid #007bff; /* Blue border */
}

.pagination .page-item.active .page-link {
  background-color: #007bff; /* Blue background */
  border-color: #007bff; /* Blue border */
  color: white; /* White text */
}
   /* Add all the CSS from above here */
   @keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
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

.table thead {
    animation: fadeInDown 0.5s ease-in-out;
}
/* Breadcrumb Animation */
.breadcrumb {
    animation: fadeInDown 0.5s ease-in-out;
}
/* Table Row Hover Effect */
.table-hover tbody tr {
    transition: all 0.3s ease-in-out;
}

.table-hover tbody tr:hover {
    background-color: #f8f9fa;
    transform: scale(1.02);
    box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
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

        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="user-dashboard.php">Dashboard</a>
          </li>
          <li class="breadcrumb-item">Booking</li>
          <li class="breadcrumb-item ">View My Booking</li>
        </ol>

        <!-- My Bookings-->
        <div class="card mb-3">
          <div class="card-header">
            <i class="fas fa-table"></i>
            Bookings</div>

          <div class="card-body">
            <div class="table-responsive">
            <table class="table table-hover data-table" id="dataTable">
            <thead class="text-white">
                  <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Vehicle Image</th>
                    <th>Vehicle Name</th>
                    <th>Vehicle Type</th>
                    <th>Reg No.</th>
                    <th>Booking Date</th>
                    <th>Status</th>
                  </tr>
                </thead>
                
                <tbody>
                <?php
                    $aid=$_SESSION['u_id'];
                    $ret="SELECT * from tms_user as u 
                          JOIN tms_vehicle as v ON u.u_car_regno = v.v_reg_no 
                          WHERE u.u_id = ? ORDER BY u.u_car_bookdate DESC LIMIT 5";
                    $stmt= $mysqli->prepare($ret);
                    $stmt->bind_param('i',$aid);
                    $stmt->execute();
                    $res=$stmt->get_result();
                    while($row=$res->fetch_object())
                    {
                ?>

                  <tr>
                    <td><?php echo htmlspecialchars($row->u_fname);?> <?php echo htmlspecialchars($row->u_lname);?></td>
                    <td><?php echo htmlspecialchars($row->u_phone);?></td>
                    <td>
                        <?php
                        // Get the image path from database
                        $imagePath = $row->v_dpic;
                        
                        // If the path starts with 'admin/', remove it
                        if (strpos($imagePath, 'admin/') === 0) {
                            $imagePath = substr($imagePath, 6);
                        }
                        
                        // Construct the correct path
                        $imageFullPath = "../admin/" . $imagePath;
                        ?>
                        <img src="<?php echo htmlspecialchars($imageFullPath); ?>" 
                             alt="Vehicle Image" 
                             width="100" 
                             height="60"
                             class="img-thumbnail"
                             onerror="this.src='../admin/vendor/img/default.jpg';"
                             style="object-fit: cover;">
                    </td>
                    <td><?php echo htmlspecialchars($row->v_name);?></td>
                    <td><?php echo htmlspecialchars($row->u_car_type);?></td>
                    <td><?php echo $row->u_car_regno;?></td>
                    <td><?php echo $row->u_car_bookdate;?></td>
                    <td><?php if($row->u_car_book_status == "Pending"){ echo '<span class = "badge badge-warning">'.$row->u_car_book_status.'</span>'; } else { echo '<span class = "badge badge-success">'.$row->u_car_book_status.'</span>';}?></td>
                  </tr>
                <?php  } ?>
                </tbody>
              </table>

            </div>
          </div>
          <div class="card-footer small text-muted">
            <?php
              date_default_timezone_set("Africa/Nairobi");
              echo "Generated:" . date("h:i:sa");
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
        <div class="modal-body">Your Account is Logout</div>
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

  <!-- Custom JavaScript for Preview Modal-->
   
  <script>
   document.getElementById('loadingSpinner').style.display = 'none';
   document.querySelectorAll('.table tbody tr').forEach(row => {
  row.addEventListener('click', () => {
    $('#detailsModal').modal('show');
  });
});
  </script>

</body>

</html>
