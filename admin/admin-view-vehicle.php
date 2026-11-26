<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

?>

<head>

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

</head>

<!DOCTYPE html>
<html lang="en">
<?php include('vendor/inc/head.php'); ?>
<body id="page-top">
<?php include("vendor/inc/nav.php"); ?>
<div id="wrapper">
    <?php include('vendor/inc/sidebar.php'); ?>
    <div id="content-wrapper">
        <div class="container-fluid">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Vehicles</a></li>
                <li class="breadcrumb-item active">View Vehicles</li>
            </ol>
            
            <!-- Vehicle Table -->
            <table class="table table-hover data-table" id="dataTable">
            
                <thead class="table-header">
        <tr>
            <th>#</th>
            <th>Image</th>
            <th>Name</th>
            <th>Company</th>
            <th>Registration Number</th>
            <th>Driver</th>
            <th>Passengers</th>
            <th>Category</th>
            <th>Fuel Type</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
    <?php
$query = "SELECT * FROM tms_vehicle"; // Fetch all vehicles
$stmt = $mysqli->prepare($query);
$stmt->execute();
$result = $stmt->get_result();
$cnt = 1;

while ($row = $result->fetch_object()) {
?>
<tr>
    <td><?php echo $cnt; ?></td>
    <td>
    <img src="<?php echo htmlspecialchars($row->v_dpic ? 'images/vehicles/'.basename($row->v_dpic) : 'images/default.png'); ?>" 
             alt="Vehicle Image" 
             width="80" 
             height="50" 
             class="img-thumbnail">
    </td>
    <td><?php echo htmlspecialchars($row->v_name ?? "Not Available"); ?></td>
    <td><?php echo htmlspecialchars($row->v_company ?? "Not Available"); ?></td>
    <td><?php echo htmlspecialchars($row->v_reg_no ?? "Not Available"); ?></td>
    <td><?php echo htmlspecialchars($row->v_driver ?? "Not Available"); ?></td>
    <td><?php echo htmlspecialchars($row->v_pass_no ?? "Not Available"); ?></td>
    <td><?php echo htmlspecialchars($row->v_category ?? "Not Available"); ?></td>
    <td><?php echo htmlspecialchars($row->v_fuel ?? "Not Available"); ?></td>
    <td>
        <button class="btn btn-primary btn-sm vehicle-preview-btn" 
                data-toggle="modal" 
                data-target="#vehicleModal"
                data-image="<?php echo htmlspecialchars($row->v_dpic ? 'images/vehicles/'.basename($row->v_dpic) : 'images/default.png'); ?>"
                data-name="<?php echo htmlspecialchars($row->v_name ?? 'Not Available'); ?>"
                data-company="<?php echo htmlspecialchars($row->v_company ?? 'Not Available'); ?>"
                data-regno="<?php echo htmlspecialchars($row->v_reg_no ?? 'Not Available'); ?>"
                data-driver="<?php echo htmlspecialchars($row->v_driver ?? 'Not Available'); ?>"
                data-passengers="<?php echo htmlspecialchars($row->v_pass_no ?? 'Not Available'); ?>"
                data-category="<?php echo htmlspecialchars($row->v_category ?? 'Not Available'); ?>"
                data-fuel="<?php echo htmlspecialchars($row->v_fuel ?? 'Not Available'); ?>">
            Preview
        </button>
    </td>
</tr>
<?php 
    $cnt++; 
} 
?>

    </tbody>
</table>

        </div>
       
        <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
        </div>
    </div>

      
<!-- Vehicle Preview Modal -->
<div class="modal fade" id="vehicleModal" tabindex="-1" role="dialog" aria-labelledby="vehicleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="vehicleModalLabel">Vehicle Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="row align-items-center">
                    <!-- Vehicle Image on the Left -->
                    <div class="col-md-4 text-center">
                        <img id="modalVehicleImage" src="images/default.png" alt="Vehicle Image" class="img-fluid rounded shadow-lg animated-img">
                        <p class="mt-2"><strong>Registration No:</strong> <span id="modalRegNo" class="badge badge-info"></span></p>
                    </div>
                    <!-- Vehicle Details on the Right -->
                    <div class="col-md-8">
                        <h4 class="vehicle-name"><strong><span id="modalVehicleName"></span></strong></h4>
                        <p><strong>Company:</strong> <span id="modalCompany"></span></p>
                        <p><strong>Driver:</strong> <span id="modalDriver"></span></p>
                        <p><strong>Passengers:</strong> <span id="modalPassengers"></span></p>
                        <p><strong>Category:</strong> <span id="modalCategory"></span></p>
                        <p><strong>Fuel Type:</strong> <span id="modalFuel"></span></p>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>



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
 
<script>

$(document).ready(function () {
    $(".vehicle-preview-btn").click(function () {
    var imageUrl = $(this).data("image");
    if (!imageUrl || imageUrl === "images/") {
        imageUrl = "images/default.png"; // Ensure a fallback image
    }
    $("#modalVehicleImage").attr("src", imageUrl);

        $("#modalVehicleImage").attr("src", imageUrl);
        $("#modalVehicleName").text($(this).data("name"));
        $("#modalCompany").text($(this).data("company"));
        $("#modalRegNo").text($(this).data("regno"));
        $("#modalDriver").text($(this).data("driver"));
        $("#modalPassengers").text($(this).data("passengers"));
        $("#modalCategory").text($(this).data("category"));
        $("#modalFuel").text($(this).data("fuel"));
    });
});

</script>

</body>

</html>
