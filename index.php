<?php
  session_start();
  include('admin/vendor/inc/config.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>

  <?php include("vendor/inc/head.php"); ?>

  <style>
    /* Enhanced Animations */
    .card-hover-effect {
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      cursor: pointer;
    }
    .card-hover-effect:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.12);
    }
    
    /* Slide-in Animations */
    @keyframes slideInLeft {
      from { transform: translateX(-100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideInRight {
      from { transform: translateX(100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
    .slide-in-left {
      animation: slideInLeft 1s ease-out;
    }
    .slide-in-right {
      animation: slideInRight 1s ease-out;
    }
    
    /* Image Hover Effect */
    .zoom-gallery {
      overflow: hidden;
      border-radius: 15px;
    }
    .zoom-gallery img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      display: block;
      transition: transform 0.4s ease;
    }
    .zoom-gallery:hover img {
      transform: scale(1.1);
    }
    
    /* Testimonial Cards */
    .testimonial-card {
      background: linear-gradient(145deg, #ffffff, #f8f9fa);
      border-radius: 15px;
      border: none;
      position: relative;
      min-height: 300px;
    }
    .testimonial-card::before {
      content: "“";
      position: absolute;
      font-size: 5rem;
      color: #007bff;
      opacity: 0.1;
      top: -20px;
      left: 20px;
    }
    
    /* Section Titles */
    .section-title {
      position: relative;
      padding-bottom: 15px;
      margin-bottom: 40px;
    }
    .section-title::after {
      content: "";
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 100px;
      height: 3px;
      background: #007bff;
      border-radius: 2px;
    }
    
    /* Scroll Animations */
    .scroll-reveal {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s ease;
    }
    .scroll-reveal.active {
      opacity: 1;
      transform: translateY(0);
    }
    
    /* Gradient Background Sections */
    .gradient-section {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      padding: 80px 0;
      margin: 60px 0;
      border-radius: 30px;
    }
    
    /* Modal Styles */
    .modal-content {
      border: none;
      border-radius: 20px;
      overflow: hidden;
      transform: scale(0.8);
      transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .show .modal-content {
      transform: scale(1);
    }
    
    /* Updated Avatar Styles */
    .avatar {
      width: 60px;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      background: linear-gradient(45deg, #007bff, #00ff88);
      color: white;
      font-size: 24px;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    .avatar::before {
      content: "";
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.3),
        transparent
      );
      transition: 0.5s;
    }
    .avatar:hover::before {
      left: 100%;
    }
    .testimonial-card:hover .avatar {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    /* Vehicle Detail Items */
    .vehicle-detail-item {
      padding: 10px 0;
      border-bottom: 1px solid #eee;
      display: flex;
      justify-content: space-between;
    }
    .vehicle-detail-item:last-child {
      border-bottom: none;
    }
  </style>

</head>

<body>
  <?php include("vendor/inc/nav.php"); ?>

  <!-- Hero Section -->
  <header class="gradient-section">
    <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="d-flex justify-content-center align-items-center min-vh-50">
            <img src="vendor/img/RT01.jpg" class="d-block w-75 rounded-lg shadow-lg" alt="...">
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Why Choose Us Section -->
  <div class="container my-5">
    <h2 class="text-center mb-5 section-title scroll-reveal">Why Choose Us</h2>
    <div class="row justify-content-center">
      <div class="col-lg-5 mb-4 scroll-reveal">
        <div class="card h-100 card-hover-effect slide-in-left">
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
              <i class="fas fa-shield-alt fa-3x text-primary mr-3"></i>
              <h3 class="mb-0">Safety First</h3>
            </div>
            <p class="text-muted">Certified vehicles with regular maintenance checks and insured drivers.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-5 mb-4 scroll-reveal">
        <div class="card h-100 card-hover-effect slide-in-right">
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
              <i class="fas fa-clock fa-3x text-success mr-3"></i>
              <h3 class="mb-0">24/7 Support</h3>
            </div>
            <p class="text-muted">Round-the-clock customer service for any assistance you need.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Updated Popular Vehicles Section -->
  <div class="container my-5">
    <h2 class="text-center mb-5 section-title scroll-reveal">Popular Vehicles</h2>
    <div class="row">
      <?php
      $vehicles = [
        ['d4.jpg', 'bus'],  
        ['Nissan_Rogue_SV_2021.jpg', 'car'],
        ['d5.jpg', 'van']
      ];
      foreach ($vehicles as $vehicle) {
      ?>

      <div class="col-lg-4 col-md-6 mb-4 scroll-reveal">
        <div class="zoom-gallery shadow-lg rounded-lg overflow-hidden" onclick="showVehicleDetails('<?= $vehicle[1] ?>')" style="cursor: pointer;">
          <img src="vendor/img/<?= $vehicle[0] ?>" class="img-fluid w-100" alt="Vehicle">
          <div class="overlay bg-dark text-white p-4 text-center">
            <h4><?= ucfirst($vehicle[1]) ?></h4>
           
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>

  <!-- Client Testimonials Section -->
  <div class="gradient-section">
    <div class="container py-5">
      <h2 class="text-center mb-5 section-title scroll-reveal">Client Testimonials</h2>
      <div class="row">
        <?php
        $ret = "SELECT * FROM tms_feedback WHERE f_status ='Published' ORDER BY RAND() LIMIT 4";
        $stmt = $mysqli->prepare($ret);
        $stmt->execute();
        $res = $stmt->get_result();
        while($row = $res->fetch_object()) {
        ?>

        <!-- Updated Testimonials Avatar Section -->
        <div class="col-md-6 mb-4 scroll-reveal">
          <div class="testimonial-card p-4 shadow">
            <div class="d-flex align-items-center mb-3">
              <div class="avatar">
                <i class="fas fa-user"></i>
              </div>
              <div>
                <h5 class="mb-0"><?= $row->f_uname ?></h5>
                <small class="text-muted">Verified Customer</small>
              </div>
            </div>

            <p class="lead"><?= $row->f_content ?></p>
            <div class="rating text-warning">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>

  <!-- Vehicle Modal Structure (Place this before the footer) -->
  <div class="modal fade" id="vehicleModal" tabindex="-1" role="dialog" aria-labelledby="vehicleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
     
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <img id="modalVehicleImage" src="" class="img-fluid rounded-lg" alt="Vehicle">
            </div>

            <div class="col-md-6">
              <h3 id="modalVehicleTitle" class="mb-3"></h3>
              <div id="vehicleDetails"></div>
              <div class="mt-4">
                <button class="btn btn-primary btn-lg">Book Now</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- JavaScript Section -->
  <script>
    // Scroll Reveal Animation
    const scrollReveal = document.querySelectorAll('.scroll-reveal');
    const revealOptions = {
      threshold: 0.1,
      rootMargin: "0px 0px -100px 0px"
    };
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('active');
        }
      });
    }, revealOptions);
    scrollReveal.forEach(element => {
      revealObserver.observe(element);
    });

    // Parallax Effect on Hero Image
    window.addEventListener('scroll', () => {
      const scrolled = window.pageYOffset;
      const parallaxElements = document.querySelectorAll('.parallax');
      parallaxElements.forEach(element => {
        const speed = parseFloat(element.dataset.speed);
        element.style.transform = `translateY(${scrolled * speed}px)`;
      });
    });

    // Show Vehicle Details in Modal
    function showVehicleDetails(type) {
      const details = {
        'bus': {
          title: 'Luxury Bus',
          image: 'vendor/img/d4.jpg',
          features: [
            {label: 'Seating Capacity', value: '50 Seats'},
            {label: 'AC', value: 'Yes'},
            {label: 'Luggage Space', value: '2000L'},
            {label: 'Wifi', value: 'Available'}
          ]
        },
        'car': {
          title: 'Premium Sedan',
          image: 'vendor/img/Nissan_Rogue_SV_2021.jpg',
          features: [
            {label: 'Seating', value: '5 Adults'},
            {label: 'AC', value: 'Dual Zone'},
            {label: 'Mileage', value: '12km/L'},
            {label: 'Transmission', value: 'Automatic'}
          ]
        },
        'van': {
          title: 'Family Van',
          image: 'vendor/img/d5.jpg',
          features: [
            {label: 'Capacity', value: '8 People'},
            {label: 'Luggage', value: '4 Bags'},
            {label: 'Child Seat', value: 'Available'},
            {label: 'Insurance', value: 'Included'}
          ]
        }
      };

      const vehicle = details[type];
      document.getElementById('modalVehicleTitle').textContent = vehicle.title;
      document.getElementById('modalVehicleImage').src = vehicle.image;
      
      const detailsContainer = document.getElementById('vehicleDetails');
      detailsContainer.innerHTML = vehicle.features.map(feature => `
        <div class="vehicle-detail-item">
          <span>${feature.label}:</span>
          <strong>${feature.value}</strong>
        </div>
      `).join('');

      $('#vehicleModal').modal('show');
    }
  </script>

  <?php include("vendor/inc/footer.php"); ?>
  
</body>

</html>
