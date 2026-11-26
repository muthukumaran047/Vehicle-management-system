<?php
  session_start();
  include('admin/vendor/inc/config.php');
?>

<!DOCTYPE html>
<html lang="en">
<!-- Head -->
<?php include("vendor/inc/head.php");?>
<!-- End Head -->

<head>

  <style>
    
    /* Custom Animations */
    @keyframes slideInLeft {
      from { transform: translateX(-100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes scaleUp {
      from { transform: scale(0.9); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }
    
    /* ... previous styles ... */

    /* Title Animation */
    .animated-title {
      animation: slideInLeft 1s ease-out;
      color:rgba(13, 13, 13, 0.91); /* Add this line to set text color to black */
    }

    /* ... rest of the styles ... */

    /* Title Animation */
    .animated-title {
      animation: slideInLeft 1s ease-out;
    }

    /* Image Styling */
    .img-fluid {
      width: 80%;
      height: 280px;
      object-fit: cover;
      border-radius: 10px;
      border: 2px solid rgba(0, 0, 0, 0.1);
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .img-fluid:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 12px rgba(0, 0, 0, 0.2);
    }

    /* Gallery Item Animation */
    .gallery-item {
      opacity: 0;
      transform: translateY(20px);
      transition: opacity 0.6s ease, transform 0.6s ease;
    }

    .gallery-item.visible {
      opacity: 1;
      transform: translateY(0);
    }

    /* Button Styling */
    .btn-hire {
      background: linear-gradient(45deg, #28a745, #218838);
      border: none;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .btn-hire:hover {
      transform: translateY(-3px);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
  </style>

</head>

<body>

  <!-- Navigation -->
  <?php include("vendor/inc/nav.php");?>

  <!-- Page Content -->
  <div class="container py-5">

    <!-- Page Heading -->
    <h1 class="mt-4 mb-3 animated-title text-center">Our Gallery</h1>

    <!-- Breadcrumbs -->
    <ol class="breadcrumb justify-content-center">
      <li class="breadcrumb-item"><a href="index.php">Home</a></li>
      <li class="breadcrumb-item active">Gallery</li>
    </ol>

    <!-- Gallery Items -->
    <?php
      $ret = "SELECT * FROM tms_vehicle ORDER BY RAND() LIMIT 8";
      $stmt = $mysqli->prepare($ret);
      $stmt->execute();
      $res = $stmt->get_result();
      while ($row = $res->fetch_object()) {
    ?>

    <div class="row gallery-item mb-5">
      <div class="col-md-7">
        <a href="#">
          <img src="admin/images/vehicles/<?php echo basename($row->v_dpic);?>" alt="<?php echo $row->v_name;?>" class="img-fluid">
        </a>
      </div>

      <div class="col-md-5 d-flex flex-column justify-content-center">
        <h3 class="mb-3"><?php echo $row->v_category;?></h3>
        <ul class="list-group list-group-horizontal-md mb-3">
          <li class="list-group-item flex-fill text-center"><?php echo $row->v_name;?></li>
          <li class="list-group-item flex-fill text-center"><?php echo $row->v_pass_no;?></li>
          <li class="list-group-item flex-fill text-center"><span class="badge badge-success">Available</span></li>
          <li class="list-group-item flex-fill text-center"><?php echo $row->v_reg_no;?></li>
        </ul>
        <a class="btn btn-hire align-self-start" href="usr/">Hire Vehicle</a>
      </div>
    </div>
    
    <hr class="my-5">
    <?php } ?>

  </div>

  <!-- Footer -->
  <?php include("vendor/inc/footer.php");?>

  <!-- Scroll Animation Script -->
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const galleryItems = document.querySelectorAll(".gallery-item");

      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("visible");
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.2 });

      galleryItems.forEach((item) => observer.observe(item));
    });
  </script>

</body>

</html>