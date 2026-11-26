<?php
session_start();
include('vendor/inc/config.php'); // get configuration file

if (isset($_POST['Usr-login'])) {
    $u_email = $_POST['u_email'] ?? '';
    $u_pwd = $_POST['u_pwd'] ?? '';

    $stmt = $mysqli->prepare("SELECT u_email, u_pwd, u_id FROM tms_user WHERE u_email=? AND u_pwd=?");
    $stmt->bind_param('ss', $u_email, $u_pwd);
    $stmt->execute();
    $stmt->bind_result($db_email, $db_pwd, $u_id);
    $rs = $stmt->fetch();
    $stmt->close(); // Close the first statement

    if ($rs) {
        $_SESSION['u_id'] = $u_id;
        $_SESSION['login'] = $db_email;

        $ip = $_SERVER['REMOTE_ADDR'];
        $uid = $_SESSION['u_id'];
        $uemail = $_SESSION['login'];

        // Use HTTPS API alternative because geoplugin.net free HTTP is blocked
        $geopluginURL = 'http://www.geoplugin.net/php.gp?ip=' . $ip;
        $addrDetailsArr = @unserialize(@file_get_contents($geopluginURL));

        $city = $addrDetailsArr['geoplugin_city'] ?? 'Unknown';
        $country = $addrDetailsArr['geoplugin_countryName'] ?? 'Unknown';

        $log_stmt = $mysqli->prepare("INSERT INTO tms_syslogs (u_id, u_email, u_ip, u_city, u_country) VALUES (?, ?, ?, ?, ?)");
        $log_stmt->bind_param('issss', $uid, $uemail, $ip, $city, $country);
        $log_stmt->execute();
        $log_stmt->close(); // Close the second statement

        header("Location: user-dashboard.php");
        exit;
    } else {
        $error = "Access Denied. Please check your credentials.";
    }
}
?>

<!--End Server Side Script Injection-->
<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>Vehicle Booking System - Client Login</title>

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Custom styles for this template-->
  <link href="vendor/css/sb-admin.css" rel="stylesheet">

</head>

<body class="bg-dark">

  <div class="container">
    <div class="card card-login mx-auto mt-5">
      <div class="card-header">Client Login Panel</div>
      <div class="card-body">
        <!--INJECT SWEET ALERT-->
        <!--Trigger Sweet Alert-->
          <?php if(isset($error)) {?>
          <!--This code for injecting an alert-->
              <script>
                    setTimeout(function () 
                    { 
                      swal("Failed!","<?php echo $error;?>!","error");
                    },
                      100);
              </script>
                  
          <?php } ?>
        <form method ="POST">
          <div class="form-group">
            <div class="form-label-group">
              <input type="email" name="u_email" id="inputEmail" class="form-control"  required="required" autofocus="autofocus">
              <label for="inputEmail">Email address</label>
            </div>
          </div>
          <div class="form-group">
            <div class="form-label-group">
              <input type="password" name="u_pwd" id="inputPassword" class="form-control"  required="required">
              <label for="inputPassword">Password</label>
            </div>
          </div>
          <input type="submit" name="Usr-login" class="btn btn-success btn-block" value="Login">
        </form>
        <div class="text-center">
          <a class="d-block small mt-3" href="usr-register.php">Register an Account</a>
          <a class="d-block small" href="usr-forgot-password.php">Forgot Password?</a>
          <a class="d-block small" href="../index.php">Home</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
  <!--INject Sweet alert js-->
 <script src="vendor/js/swal.js"></script>

</body>

</html>
