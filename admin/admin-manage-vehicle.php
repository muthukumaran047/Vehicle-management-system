<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];


$deleteMsg = ""; // Variable to store the message

// Handle Delete Request
if (isset($_GET['del'])) {
    $del_id = intval($_GET['del']);
    $stmt = $mysqli->prepare("DELETE FROM tms_vehicle WHERE v_id = ?");
    $stmt->bind_param("i", $del_id);

    if ($stmt->execute()) {
        $deleteMsg = "<div class='alert alert-success'>Vehicle deleted successfully!</div>";
    } else {
        $deleteMsg = "<div class='alert alert-danger'>Failed to delete vehicle.</div>";
    }
}

?>

<head>

    <style>

        /* Vehicle Preview Styling */
.vehicle-name {
    transition: color 0.3s ease-in-out;
}
.vehicle-name:hover {
    color: #8B0000; /* Dark Red */
}

.animated-img {
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
}
.animated-img:hover {
    transform: scale(1.1);
    box-shadow: 0px 4px 15px rgba(139, 0, 0, 0.5); /* Dark Red Shadow */
}


/* Badge Styling */
.badge-info {
    font-size: 16px;
    padding: 5px 10px;
    background-color: #8B0000; /* Dark Red */
    color: white;
    border-radius: 5px;
}
/* Modal Enhancements */
.modal-content {
    border-radius: 12px;
    box-shadow: 0px 8px 20px rgba(139, 0, 0, 0.5); /* Dark Red Shadow */
    border: none;
}

.modal-header {
    background-color: #8B0000; /* Dark Red */
    color: white;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    padding: 15px;
}

@keyframes borderAnimation {
    0% {
        box-shadow: 0 0 5px #8B0000; /* Dark Red */
    }
    50% {
        box-shadow: 0 0 15px #8B0000; /* Dark Red */
    }
    100% {
        box-shadow: 0 0 5px #8B0000; /* Dark Red */
    }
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
    border: 4px solid #8B0000; /* Dark Red */
    transition: transform 0.3s ease-in-out;
}

#modalImage:hover {
    transform: scale(1.1);
}
/* Button Styling */
.btn-secondary {
    background-color: #8B0000; /* Dark Red */
    border-radius: 20px;
    padding: 8px 16px;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-secondary:hover {
    background-color: #6B0000; /* Darker Red */
}

/* Responsive Styling */
@media (max-width: 768px) {
    .modal-body {
        text-align: center;
    }

    .col-md-4 {
        margin-bottom: 15px;
    }
}
/* Modal Image Zoom Effect */
#modalVehicleImage {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
    border: 4px solid #8B0000; /* Dark Red */
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
}

#modalVehicleImage:hover {
    transform: scale(1.2); /* Zoom effect */
    box-shadow: 0px 8px 20px rgba(139, 0, 0, 0.5); /* Dark Red Shadow */
    cursor: pointer;
}

/* Extra zoom effect on click */
.zoomed {
    transform: scale(2) !important;
    transition: transform 0.5s ease-in-out;
}

/* Table Styling */
.table {
    border-collapse: collapse;
    width: 100%;
    margin-bottom: 1rem;
    color: #212529;
}

.table th,
.table td {
    padding: 0.75rem;
    vertical-align: top;
    border-top: 1px solid #dee2e6;
}

.table thead th {
    vertical-align: bottom;
    border-bottom: 2px solid #8B0000; /* Dark Red */
    background-color: #8B0000; /* Dark Red */
    color: white;
    font-weight: bold;
    text-align: left;
}

.table tbody tr {
    transition: background-color 0.3s ease-in-out;
}

.table tbody tr:hover {
    background-color: rgba(139, 0, 0, 0.1); /* Light Dark Red */
}

.table tbody td {
    transition: color 0.3s ease-in-out;
}

.table tbody td:hover {
    color: #8B0000; /* Dark Red */
}

/* Preview Button Styling */
.vehicle-preview-btn {
    background-color: #8B0000; /* Dark Red */
    border: none;
    color: white;
    padding: 8px 16px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 14px;
    margin: 4px 2px;
    cursor: pointer;
    border-radius: 20px;
    transition: background-color 0.3s ease-in-out;
}

.vehicle-preview-btn:hover {
    background-color: #6B0000; /* Darker Red */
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
                    <li class="breadcrumb-item active">Manage Vehicles</li>
                </ol>
                   
                <!-- Display Delete Message -->
                <?php if (!empty($deleteMsg)) { echo $deleteMsg; } ?>

                <div class="card mb-3">
                    <div class="card-header"><i class="fas fa-car"></i> Available Vehicles</div>
                    <div class="card-body">
                        <div class="table-responsive">
                        <table class="table table-hover data-table" id="dataTable">
            <thead class="table-header">

                                    <tr>
                                        <th>#</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Company</th>
                                        <th>Registration Number</th>
                                        <th>Driver</th>
                                        <th>Fuel Type</th>
                                        <th>Actions</th>
                                    </tr>

                                </thead>
                                <tbody>
                                <?php
$query = "SELECT * FROM tms_vehicle";
$stmt = $mysqli->prepare($query);
$stmt->execute();
$result = $stmt->get_result();
$cnt = 1;

while ($row = $result->fetch_object()) {
    ?>
    <tr>
    <td><?php echo $cnt; ?></td>
    <td>
    <img src="images/vehicles/<?php echo htmlspecialchars($row->v_dpic ? basename($row->v_dpic) : 'default.png'); ?>" 

             alt="Vehicle Image" 
             width="80" 
             height="50" 
             class="img-thumbnail">
    </td>
    <td><?php echo htmlspecialchars($row->v_name ?? "Not Available"); ?></td>
    <td><?php echo htmlspecialchars($row->v_company ?? "Not Available"); ?></td>
    <td><?php echo htmlspecialchars($row->v_reg_no ?? "Not Available"); ?></td>
    <td><?php echo htmlspecialchars($row->v_driver ?? "Not Available"); ?></td>
    <td><?php echo htmlspecialchars($row->v_fuel ?? "Not Available"); ?></td>
    <td>
    <a href="admin-manage-single-vehicle.php?v_id=<?php echo $row->v_id; ?>" class="badge badge-success">Update</a>
    <a href="?del=<?php echo $row->v_id; ?>" class="badge badge-danger" onclick="return confirm('Are you sure you want to delete this vehicle?');">Delete</a>
            <button class="btn btn-primary btn-sm vehicle-preview-btn" 
                data-toggle="modal" 
                data-target="#vehicleModal"
                data-image="images/vehicles/<?php echo htmlspecialchars($row->v_dpic ? basename($row->v_dpic) : 'default.png'); ?>"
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
</tbody>         </table>
                        </div>
                    </div>

              
    
    <!-- Vehicle Preview Modal -->
    <div class="modal fade" id="vehicleModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Vehicle Details</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img id="modalVehicleImage" src="" class="img-fluid rounded" style="width: 150%; max-width: 250px;">
                        </div>
                        <div class="col-md-8">
                            <h4><span id="modalVehicleName"></span></h4>
                            <p><strong>Company:</strong> <span id="modalCompany"></span></p>
                            <p><strong>Registration No:</strong> <span id="modalRegNo"></span></p>
                            <p><strong>Driver:</strong> <span id="modalDriver"></span></p>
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

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script>

$(document).ready(function () {
    $(".vehicle-preview-btn").click(function () {
    var imageUrl = $(this).data("image");
    if (!imageUrl || imageUrl === "images/") {
        imageUrl = "images/vehicles/default.png"; // Ensure a fallback image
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
