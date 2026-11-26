<!DOCTYPE html>
<html lang="en">

<?php include("vendor/inc/head.php");?>

<head>

  <style>
    /* Base Styles for Professional Look */
    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f8f9fa;
        color: #343a40;
      }
      
      /* Initially hide elements for animation */
      .about-image,
      .about-text,
      .about-title,
      .about-heading {
        opacity: 0;
      }
      
      /* Enhanced Animations */
      .about-image {
        transform: translateX(-50px);
        animation: fadeInLeft 1.5s ease-out forwards;
      }
      
      .about-heading {
        transform: translateY(-50px);
        animation: fadeInDown 0.9s ease-out forwards;
        animation-delay: 0.5s;
      }
      
      .about-title {
        transform: translateX(50px);
        animation: fadeInRight 0.9s ease-out forwards;
        animation-delay: 0.5s;
      }
      
      .about-text {
        transform: translateX(50px);
        animation: fadeInRight 0.9s ease-out forwards;
        animation-delay: 0.5s;
      }
      
      @keyframes fadeInLeft {
        from {
          opacity: 0;
          transform: translateX(-50px);
        }
        to {
          opacity: 1;
          transform: translateX(0);
        }
      }
      
      @keyframes fadeInRight {
        from {
          opacity: 0;
          transform: translateX(50px);
        }
        to {
          opacity: 1;
          transform: translateX(0);
        }
      }
      
      @keyframes fadeInDown {
        from {
          opacity: 0;
          transform: translateY(-50px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      
      /* Smooth hover effect for the image */
      .about-image:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
      }
            /* Zoom effect on click (applied via JS toggle) */
            .zoomed-in {
        transform: scale(1.2) !important;
        border: 5px solid gray;
        transition: transform 0.3s ease, border-color 0.3s ease;
      }
      
      /* Additional Styling for Text and Spacing */
      .about-text {
        line-height: 1.6;
        font-size: 1.1rem;
      }
      
    
      /* Breadcrumb styling enhancements */
      .breadcrumb {
        background-color: transparent;
        padding: 0;
        margin-bottom: 20px;
      }

  </style>

</head>

<body>

  <!-- Navigation -->
  <?php include("vendor/inc/nav.php");?>

  <!-- Page Content -->
  <div class="container">

    <!-- Page Heading/Breadcrumbs -->
    <h1 class="mt-4 mb-3 about-heading">About</h1>

    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="index.php">Home</a>
      </li>
      <li class="breadcrumb-item active">About</li>
    </ol>

    <!-- Intro Content -->
    <div class="row">
      <div class="col-lg-6 col-sm-6">
        <!-- Image with animation -->
        <img class="img-fluid rounded mb-4 about-image" src="vendor/img/a2.avif" alt=""> 
      </div>
      <div class="col-lg-6">
        <!-- About Title with right-to-left sliding animation -->
        <h2 class="about-title">About Us</h2>

        <!-- About Text with animation -->
        <p class="about-text">
          <b>Our vehicle booking system </b>is tailored to meet all your special event needs from elegant wedding functions and serene temple visits to comfortable family travels and other occasions. We offer a diverse fleet of meticulously maintained cars, spacious vans, and reliable buses, all designed with your safety and comfort in mind. Enjoy a seamless booking experience and travel with confidence, knowing that every ride is clean, safe, and ready to make your journey memorable.
        </p>
      </div>
    </div>
    <!-- /.row -->
  </div>
  <!-- /.container -->

  <!-- Footer -->
  <?php include("vendor/inc/footer.php");?>

  <!-- Script to handle image click and zoom effect -->
   
  <script>
    $(document).ready(function() {
      $(".about-image").click(function() {
        $(this).toggleClass("zoomed-in");
      });
    });
  </script>

</body>

</html>
