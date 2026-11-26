<?php
  session_start();
  include('vendor/inc/config.php');
  include('vendor/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['a_id'];

  if(isset($_POST['publish_feedback'])) {
    $f_id = $_GET['f_id'];
    $f_status  = $_POST['f_status'];
    $query="UPDATE tms_feedback SET f_status=? WHERE f_id=?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('si', $f_status, $f_id);
    $stmt->execute();
    
    if($stmt) {
        $succ = "Feedback Published";
    } else {
        $err = "Please Try Again Later";
    }
  }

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
</style>

<body id="page-top">
<?php include("vendor/inc/nav.php");?>

<div id="wrapper">
    <?php include("vendor/inc/sidebar.php");?>
    
    <div id="content-wrapper">
        <div class="container-fluid">
            
            <?php if(isset($succ)) {?>
            <script>
                setTimeout(function () { swal("Success!","<?php echo $succ;?>!","success"); }, 100);
            </script>
            <?php } ?>
            
            <?php if(isset($err)) {?>
            <script>
                setTimeout(function () { swal("Failed!","<?php echo $err;?>!","error"); }, 100);
            </script>
            <?php } ?>

            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Feedbacks</a></li>
                <li class="breadcrumb-item">Manage</li>
                <li class="breadcrumb-item active">Publish</li>
            </ol>
            
            <div class="card">
                <div class="card-header">Publish Feedback</div>
                <div class="card-body">

                    <?php
                        $aid=$_GET['f_id'];
                        $ret="SELECT * FROM tms_feedback WHERE f_id=?";
                        $stmt= $mysqli->prepare($ret);
                        $stmt->bind_param('i',$aid);
                        $stmt->execute();
                        $res=$stmt->get_result();
                        while($row=$res->fetch_object()) {
                    ?>

                    <form method="POST"> 
                        <div class="form-group">
                            <label>Client Name</label>
                            <input type="text" required readonly class="form-control" value="<?php echo $row->f_uname;?>" name="f_uname">
                        </div>
                        
                        <div class="form-group">
                            <label>Client Testimonial</label>
                            <textarea class="form-control" readonly name="f_content"><?php echo $row->f_content;?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Publish Status</label>
                            <select class="form-control" name="f_status">
                                <option>Published</option>
                                <option>Pending</option>
                            </select>
                        </div>
                        
                        <button type="submit" name="publish_feedback" class="btn btn-success">Publish</button>
                    </form>
                    <?php } ?>
                </div>
            </div>
        </div>
        <?php include("vendor/inc/footer.php");?>
    </div>
</div>

<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="vendor/datatables/jquery.dataTables.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.js"></script>
<script src="vendor/js/sb-admin.min.js"></script>
<script src="vendor/js/swal.js"></script>

</body>

</html>
