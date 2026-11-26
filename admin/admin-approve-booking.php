<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['a_id'];
  //Add Booking
  if(isset($_POST['approve_booking']))
    {
            $u_id = $_GET['u_id'];
            //$u_fname=$_POST['u_fname'];
            //$u_lname = $_POST['u_lname'];
            //$u_phone=$_POST['u_phone'];
            //$u_addr=$_POST['u_addr'];
            //$u_car_type = $_POST['u_car_type'];
           //$u_car_regno  = $_POST['u_car_regno'];
            //$u_car_bookdate = $_POST['u_car_bookdate'];
            $u_car_book_status  = $_POST['u_car_book_status'];
            $query="update tms_user set  u_car_book_status=? where u_id=?";
            $stmt = $mysqli->prepare($query);
            $rc=$stmt->bind_param('si',  $u_car_book_status, $u_id);
            $stmt->execute();
                if($stmt)
                {
                    $succ = "Booking Approved";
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

/* Custom Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animated-card {
            animation: fadeIn 0.6s ease-out;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            border-radius: 15px;
            border: none;
            transition: transform 0.3s ease;
        }

        .animated-card:hover {
            transform: translateY(-5px);
        }

        .table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            margin-bottom: 1.5rem;
            background-color: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead th {
            background-color: #8B0000; /* Dark Red */
            color: #fff;
            font-weight: 600;
            padding: 1rem;
            text-align: left;
            border-bottom: 2px solid #6B0000; /* Darker Red */
        }

        .table tbody tr {
            transition: background-color 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: rgba(139, 0, 0, 0.05); /* Light Dark Red on Hover */
        }

        .table tbody td {
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
            color: #333;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .badge-success {
            background-color: #28a745;
            color: #fff;
            padding: 8px 12px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .badge-success:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .badge-success i {
            margin-right: 5px;
        }

        .card-header {
            background-color: #8B0000; /* Dark Red */
            color: #fff;
            border-radius: 15px 15px 0 0;
            font-size: 1.4rem;
            padding: 20px;
        }

        .card-footer {
            background-color: #f8f9fa;
            border-top: 1px solid #e9ecef;
            border-radius: 0 0 15px 15px;
            padding: 15px;
            font-size: 0.9rem;
        }

        .breadcrumb {
            background-color: rgba(139, 0, 0, 0.1);
            border-radius: 8px;
            padding: 15px 20px;
        }
        .card-header {
              background-color: #8B0000; /* Dark Red */
              color: #fff;
              border-radius: 15px 15px 0 0;
              font-size: 1.4rem;
              padding: 20px;
          }
  
          .card-footer {
              background-color: #f8f9fa;
              border-top: 1px solid #e9ecef;
              border-radius: 0 0 15px 15px;
              padding: 15px;
              font-size: 0.9rem;
          }

        .breadcrumb-item a {
            color: #8B0000;
            text-decoration: none;
            font-weight: 600;
        }

        .breadcrumb-item.active {
            color: #6B0000;
        }

        /* Responsive Table */
        @media (max-width: 768px) {
            .table thead {
                display: none;
            }

            .table, .table tbody, .table tr, .table td {
                display: block;
                width: 100%;
            }

            .table tr {
                margin-bottom: 1rem;
                border-radius: 10px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            }

            .table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }

            .table td::before {
                content: attr(data-label);
                position: absolute;
                left: 1rem;
                width: 50%;
                padding-right: 1rem;
                text-align: left;
                font-weight: 600;
                color: #8B0000; /* Dark Red */
            }
        }
           body { background-color: #f4f4f4; }

           body { background-color: #f4f4f4; }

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
            <a href="#">Bookings</a>
          </li>
          <li class="breadcrumb-item active">Approve</li>
        </ol>

        <hr>
        <div class="card">
        <div class="card-header">
          Approve Booking
        </div>

        <div class="card-body">
          <!--Add User Form-->
          <?php
            $aid=$_GET['u_id'];
            $ret="select * from tms_user where u_id=?";
            $stmt= $mysqli->prepare($ret) ;
            $stmt->bind_param('i',$aid);
            $stmt->execute() ;//ok
            $res=$stmt->get_result();
            //$cnt=1;
            while($row=$res->fetch_object())
        {
        ?>

          <form method ="POST"> 
            <div class="form-group">
                <label for="exampleInputEmail1">First Name</label>
                <input type="text" readonly value="<?php echo $row->u_fname;?>" required class="form-control" id="exampleInputEmail1" name="u_fname">
            </div>

            <div class="form-group">
                <label for="exampleInputEmail1">Last Name</label>
                <input type="text" readonly  class="form-control" value="<?php echo $row->u_lname;?>" id="exampleInputEmail1" name="u_lname">
            </div>

            <div class="form-group">
                <label for="exampleInputEmail1">Contact</label>
                <input type="text" readonly class="form-control" value="<?php echo $row->u_phone;?>" id="exampleInputEmail1" name="u_phone">
            </div>
            
            <div class="form-group">
                <label for="exampleInputEmail1">Address</label>
                <input type="text" readonly class="form-control" value="<?php echo $row->u_addr;?>" id="exampleInputEmail1" name="u_addr">
            </div>

            <div class="form-group" style="display:none">
                <label for="exampleInputEmail1">Category</label>
                <input type="text" readonly class="form-control" id="exampleInputEmail1" value="User" name="u_category">
            </div>
            
            <div class="form-group">
                <label for="exampleInputEmail1">Email address</label>
                <input type="email" readonly value="<?php echo $row->u_email;?>" class="form-control" name="u_email"">
            </div>

            <div class="form-group">
                <label for="exampleInputEmail1">Vehicle Category</label>
                <input type="email" readonly value="<?php echo $row->u_car_type;?>" class="form-control" name="u_car_type">
            </div>

            <div class="form-group">
                <label for="exampleInputEmail1">Vehicle Registration NUmber</label>
                <input type="email" readonly value="<?php echo $row->u_car_regno;?>" class="form-control" name="u_car_category">
            </div>

        
            <div class="form-group">
                <label for="exampleInputEmail1">Booking Date</label>
                <input type="text" readonly value="<?php echo $row->u_car_bookdate;?>" class="form-control" id="exampleInputEmail1"  name="u_car_bookdate">
            </div>

            <div class="form-group">
              <label for="exampleFormControlSelect1">Booking Status</label>
              <select class="form-control" name="u_car_book_status" id="exampleFormControlSelect1">
                <option>Approved</option>
                <option>Pending</option>
              </select>
            </div>

            <button type="submit" name="approve_booking" class="btn btn-success">Approve Booking</button>
          </form>
          <!-- End Form-->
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
