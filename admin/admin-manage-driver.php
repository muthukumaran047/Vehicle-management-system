<?php
session_start();
include('vendor/inc/config.php');
include('vendor/inc/checklogin.php');
check_login();
$aid = $_SESSION['a_id'];

// Fetch driver details for auto-filling


// Handle Update Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $u_id = intval($_POST['u_id']);
    $u_fname = $_POST['u_fname'];
    $u_lname = $_POST['u_lname'];
    $u_age = $_POST['u_age'];
    $u_phone = $_POST['u_phone'];
    $u_addr = $_POST['u_addr'];
    $u_email = $_POST['u_email'];
    $u_licence = $_POST['u_licence'];
    $u_experience = $_POST['u_experience'];

    // Get existing driver image
    // Handle image upload
    $target_dir = __DIR__ . "/images/drivers/"; // Use absolute path
    
    // Debug information
    error_log("Upload directory path: " . $target_dir);
    
    // Create directory if it doesn't exist
    if (!file_exists($target_dir)) {
        if (!mkdir($target_dir, 0777, true)) {
            $_SESSION['error_msg'] = "Failed to create upload directory";
            error_log("Failed to create directory: " . $target_dir);
        } else {
            error_log("Created directory: " . $target_dir);
        }
    }

    $driver_image = "";
    if (isset($_FILES["driver_image"]) && $_FILES["driver_image"]["error"] == 0) {
        // Debug uploaded file information
        error_log("Uploaded file details: " . print_r($_FILES["driver_image"], true));
        
        $allowed_types = ["jpg", "jpeg", "png", "gif"];
        $file_extension = strtolower(pathinfo($_FILES["driver_image"]["name"], PATHINFO_EXTENSION));
        
        if (in_array($file_extension, $allowed_types)) {
            $new_filename = uniqid() . "_driver_" . $_FILES["driver_image"]["name"];
            $target_file = $target_dir . $new_filename;
            $db_file_path = "images/drivers/" . $new_filename; // Path to store in database
            
            error_log("Attempting to move file to: " . $target_file);
            
            if (move_uploaded_file($_FILES["driver_image"]["tmp_name"], $target_file)) {
                $driver_image = $db_file_path; // Store relative path in database
                chmod($target_file, 0644); // Set proper file permissions
                error_log("Successfully uploaded file to: " . $target_file);
                $_SESSION['success_msg'] = "Image uploaded successfully";
            } else {
                $upload_error = error_get_last();
                $_SESSION['error_msg'] = "Failed to upload image. Error: " . $_FILES["driver_image"]["error"] . 
                                       " PHP Error: " . ($upload_error ? $upload_error['message'] : 'Unknown error');
                error_log("Failed to move uploaded file. Error: " . print_r(error_get_last(), true));
            }
        } else {
            $_SESSION['error_msg'] = "Invalid file type. Allowed types: JPG, JPEG, PNG, GIF";
            error_log("Invalid file type attempted: " . $file_extension);
        }
    } else if (isset($_FILES["driver_image"])) {
        $_SESSION['error_msg'] = "File upload error code: " . $_FILES["driver_image"]["error"];
        error_log("File upload error code: " . $_FILES["driver_image"]["error"]);
    }

    // Update driver details
    $query = "UPDATE tms_user SET 
        u_fname=?, 
        u_lname=?, 
        u_age=?, 
        u_phone=?, 
        u_addr=?, 
        u_email=?, 
        u_licence=?, 
        u_experience=?";

    // Add image to update if new image was uploaded
    $params = [$u_fname, $u_lname, $u_age, $u_phone, $u_addr, $u_email, $u_licence, $u_experience];
    $types = "ssssssss";
    
    if ($driver_image != "") {
        $query .= ", driver_image=?";
        $params[] = $driver_image;
        $types .= "s";
    }
    
    $query .= " WHERE u_id=?";
    $params[] = $u_id;
    $types .= "i";

    $stmt = $mysqli->prepare($query);
    $stmt->bind_param($types, ...$params);
    

      if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Driver Updated Successfully";
        header("Location: admin-manage-single-driver.php?u_id=$u_id");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}

if (isset($_GET['del'])) {
    $u_id = intval($_GET['del']);

    $stmt = $mysqli->prepare("DELETE FROM tms_user WHERE u_id = ?");
    $stmt->bind_param("i", $u_id);

    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Driver deleted successfully!";
    } else {
        $_SESSION['error_msg'] = "Failed to delete driver!";
    }

    $stmt->close();

    header("Location: admin-manage-driver.php");
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">
<?php include('vendor/inc/head.php'); ?>

<head>

  <style>

    /* Animate Image */
.animated-img {
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
}
.animated-img:hover {
    transform: scale(1.1);
    box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
}

/* Driver Name Animation */
.driver-name {
    transition: color 0.3s ease-in-out;
}
.driver-name:hover {
    color: #007bff;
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

#modalImage:hover {
    transform: scale(1.1);
}

/* Driver Details Styling */
.driver-info {
    border: 2px solid #007bff;
    padding: 15px;
    border-radius: 10px;
    position: relative;
    overflow: hidden;
    animation: borderAnimation 1.5s infinite linear;
}

@keyframes borderAnimation {
    0% {
        box-shadow: 0 0 5px #007bff;
    }
    50% {
        box-shadow: 0 0 15px #007bff;
    }
    100% {
        box-shadow: 0 0 5px #007bff;
    }
}

.driver-info p {
    font-size: 16px;
    margin-bottom: 8px;
    color: #333;
}

.driver-info strong {
    color: #007bff;
}

.badge-info {
    background-color: #17a2b8;
    font-size: 14px;
    padding: 6px 12px;
    border-radius: 20px;
}

/* Button Styling */
.btn-secondary {
    background-color: #6c757d;
    border-radius: 20px;
    padding: 8px 16px;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-secondary:hover {
    background-color: #5a6268;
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
/* Table Enhancements */
.table th {
            background-color: #8B0000 !important;
            color: white !important;
            text-transform: uppercase;
        }
        
        .table tbody tr {
            transition: all 0.3s ease-in-out;
        }

        .table tbody tr:hover {
            background-color: #f8d7da !important;
            transform: scale(1.02);
        }
        
        /* Button Enhancements */
        .badge {
            transition: all 0.3s ease-in-out;
        }
        
        .badge:hover {
            transform: scale(1.1);
        }

        /* Modal Enhancements */
        .modal-content {
            border-radius: 12px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            background-color: #8B0000;
            color: white;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            padding: 15px;
        }

        /* Image Styling */
        #modalImage {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #8B0000;
            transition: transform 0.3s ease-in-out;
        }

        #modalImage:hover {
            transform: scale(1.1);
        }
        .table thead {
            background-color: #8B0000;
            color: white;
        }
        .table tbody tr:hover {
            background-color: rgba(139, 0, 0, 0.1);
            transition: background-color 0.3s ease-in-out;
        }

        /* Buttons Animation */
        .btn-animated {
            transition: transform 0.3s ease-in-out;
        }
        .btn-animated:hover {
            transform: scale(1.1);
        }

        /* Preview Modal Styling */
        .modal-content {
            border-radius: 12px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
            border: none;
        }
        .modal-header {
    background-color: #8B0000 !important; /* Dark Red */
    color: white;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    padding: 15px;
}

        .modal-title {
            font-weight: bold;
            font-size: 20px;
        }
        #modalImage {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #8B0000;
            transition: transform 0.3s ease-in-out;
        }
        #modalImage:hover {
            transform: scale(1.1);
        }
    </style>

</head>

<body id="page-top">

<?php include("vendor/inc/nav.php"); ?>

<div id="wrapper">
    <?php include('vendor/inc/sidebar.php'); ?>

    <div id="content-wrapper">
        <div class="container-fluid">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Drivers</a></li>
                <li class="breadcrumb-item active">Manage Drivers</li>
            </ol>

            <?php
if (isset($_SESSION['success_msg'])) {
    echo '<script>
        setTimeout(function() {
            swal("Success!", "' . $_SESSION['success_msg'] . '", "success");
        }, 100);
    </script>';
    unset($_SESSION['success_msg']);  // Clear message after showing
}

if (isset($_SESSION['error_msg'])) {
    echo '<script>
        setTimeout(function() {
            swal("Error!", "' . $_SESSION['error_msg'] . '", "error");
        }, 100);
    </script>';
    unset($_SESSION['error_msg']);  // Clear message after showing
}
?>


            <div class="card mb-3">
                <div class="card-header">
                    <i class="fas fa-users"></i> Registered Drivers
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                    <table class="table table-hover data-table" id="dataTable">
            <thead class="table-header">
                            <tr>
                                <th>#</th>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>Address</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>

                            <?php
$ret = "SELECT * FROM tms_user WHERE u_category = 'Driver'";
$stmt = $mysqli->prepare($ret);
$stmt->execute();
$res = $stmt->get_result();
$cnt = 1;
while ($row = $res->fetch_object()) {
?>
    <tr>
        <td><?php echo $cnt; ?></td>
        <td>
            <?php if (!empty($row->driver_image)): ?>
                <img src="<?php echo htmlspecialchars($row->driver_image); ?>" alt="Driver Photo" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
            <?php else: ?>
                <img src="images/drivers/default.png" alt="Default Photo" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
            <?php endif; ?>
        </td>
        <td><?php echo htmlspecialchars($row->u_fname . " " . $row->u_lname); ?></td>
        <td><?php echo htmlspecialchars($row->u_phone); ?></td>
        <td><?php echo htmlspecialchars($row->u_addr); ?></td>
        <td><?php echo htmlspecialchars($row->u_email); ?></td>
        <td>
            <a href="admin-manage-single-driver.php?u_id=<?php echo $row->u_id; ?>" class="badge badge-success">Update</a>
            <a href="admin-manage-driver.php?del=<?php echo $row->u_id; ?>" 
   class="badge badge-danger" 
   onclick="return confirm('Are you sure you want to delete this driver?');">
   Fire
</a>
            <button class="badge badge-info preview-btn"
    data-toggle="modal" data-target="#driverModal"
    data-name="<?php echo htmlspecialchars($row->u_fname . ' ' . $row->u_lname); ?>"
    data-age="<?php echo htmlspecialchars($row->u_age ?? 'Not Available'); ?>"
    data-contact="<?php echo htmlspecialchars($row->u_phone ?? 'Not Available'); ?>"
    data-license="<?php echo htmlspecialchars($row->u_licence ?? 'Not Available'); ?>"
    data-experience="<?php echo htmlspecialchars($row->u_experience ?? 'Not Available'); ?>"
    data-address="<?php echo htmlspecialchars($row->u_addr ?? 'Not Available'); ?>"
    data-email="<?php echo htmlspecialchars($row->u_email ?? 'Not Available'); ?>">
    Preview
</button>



        </td>
    </tr>
<?php $cnt++; } ?>
                                  
                            </tbody>
                        </table>

                    </div>
                </div>
                <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
            </div>
        </div>

        <!-- Driver Preview Modal -->
        <div class="modal fade" id="driverModal" tabindex="-1" role="dialog" aria-labelledby="driverModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="driverModalLabel">Driver Details</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                    <div class="modal-body">
    <h4 class="driver-name text-center mb-4">
        <strong><span id="modalName"></span></strong>
    </h4>
    <hr>

    <div class="driver-info">
        <div class="row">
            <div class="col-6 text-right"><strong>License No:</strong></div>
            <div class="col-6 text-left"><span id="modalLicense"></span></div>
        </div>
        <div class="row">
            <div class="col-6 text-right"><strong>Age:</strong></div>
            <div class="col-6 text-left"><span id="modalAge"></span></div>
        </div>
        <div class="row">
            <div class="col-6 text-right"><strong>Contact:</strong></div>
            <div class="col-6 text-left"><span id="modalContact"></span></div>
        </div>
        <div class="row">
            <div class="col-6 text-right"><strong>Experience:</strong></div>
            <div class="col-6 text-left"><span id="modalExperience"></span> Years</div>
        </div>
        <div class="row">
            <div class="col-6 text-right"><strong>Address:</strong></div>
            <div class="col-6 text-left"><span id="modalAddress"></span></div>
        </div>
        <div class="row">
            <div class="col-6 text-right"><strong>Email:</strong></div>
            <div class="col-6 text-left"><span id="modalEmail"></span></div>
        </div>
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
 
    <!-- Scroll to Top Button -->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal -->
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
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="vendor/datatables/jquery.dataTables.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.js"></script>
<script src="js/sb-admin.min.js"></script>

<script>

 $(document).ready(function () {
      $(".preview-btn").click(function () {
        $("#modalName").text($(this).data("name"));
        $("#modalAge").text($(this).data("age"));
        $("#modalContact").text($(this).data("contact"));
        $("#modalLicense").text($(this).data("license"));
        $("#modalExperience").text($(this).data("experience"));
        $("#modalAddress").text($(this).data("address"));
        $("#modalEmail").text($(this).data("email"));
      });
    });



</script>

</body>

</html>
