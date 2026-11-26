<!DOCTYPE html>
<html lang="en">
  <?php include("vendor/inc/head.php"); ?>

  <head>

    <style>
      /* Improved Header Image Animation */
      @keyframes fadeInZoom {
        0% {
          opacity: 0;
          transform: scale(0.9) translateY(30px);
        }
        100% {
          opacity: 1;
          transform: scale(1) translateY(0);
        }
      }
      .animate-header {
        animation: fadeInZoom 1.2s ease-out forwards;
        opacity: 0;
      }

      /* Custom Card Animation */
      .card {
        opacity: 0;
        transform: translateY(50px);
        transition: opacity 0.5s ease, transform 0.5s ease;
      }
      .card.visible {
        opacity: 1;
        transform: translateY(0);
      }

      /* Icon Styling for a Professional Look */
      .card-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
      }
      /* Center text in cards */
      .card-body {
        text-align: center;
      }
      /* Enhanced Card Styling */
    .service-card {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        border: none;
        border-radius: 15px;
        overflow: hidden;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        margin-bottom: 30px;
    }

    .service-card.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.12);
    }

    /* Gradient Icons */
    .card-icon {
        font-size: 2.5rem;
        background: linear-gradient(45deg, #2c3e50, #3498db);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        margin: 20px 0;
        transition: transform 0.3s ease;
    }

    /* Hover Effects */
    .service-card:hover .card-icon {
        transform: scale(1.1);
    }
    .service-card .card-body {
    padding: 0;  /* Remove extra padding */
}

.service-card .card-text {
    margin: 0;   /* Remove margin around the text */
}


    /* Content Styling */
    .card-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 15px;
        color: #2c3e50;
        letter-spacing: -0.5px;
    }

    .card-text {
        color: #7f8c8d;
        line-height: 1.7;
        font-size: 0.95rem;
        text-align: justify;
        padding: 0 15px;
    }

    /* Staggered Animation */
    .service-card:nth-child(1) { transition-delay: 0.2s; }
    .service-card:nth-child(2) { transition-delay: 0.4s; }
    .service-card:nth-child(3) { transition-delay: 0.6s; }

    </style>

  </head>

  <body>
    <!-- Navigation -->
    <?php include("vendor/inc/nav.php"); ?>

    <!-- Page Content -->
    <div class="container">
      <div class="container">
        <h1 class="mt-4 mb-3 slide-in-left">Services</h1>
      </div>

      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="index.php">Home</a>
        </li>
        <li class="breadcrumb-item active">Services</li>
      </ol>

      <!-- Improved Animated Header Image with Bootstrap Shadow -->
      <img class="img-fluid rounded mb-4 animate-header shadow-lg" src="vendor/img/banner_banner.jpg" alt="Image Header">

      <!-- Services Content -->
      <div class="container my-5">
    <div class="row justify-content-center">
        <!-- Enhanced Transport Modes -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card shadow-lg p-5">
                <div class="card-body">
                    <div class="text-center">
                        <i class="fas fa-car-side card-icon"></i>
                        <h4 class="card-title">Enhanced Transport Modes</h4>
                    </div>
                    <p class="card-text">
                        Our diverse fleet of luxurious cars, spacious vans, and modern buses caters to every occasion...
                    </p>
                </div>
            </div>
        </div>

        <!-- Faster And Safe Travels -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card shadow-lg p-5">
                <div class="card-body">
                    <div class="text-center">
                        <i class="fas fa-tachometer-alt card-icon"></i>
                        <h4 class="card-title">Faster And Safe Travels</h4>
                    </div>
                    <p class="card-text">
                    "Travel swiftly and securely with our well-maintained vehicles. Enjoy comfort and reliability hassle-free."
                    </p>
                </div>
            </div>
        </div>

        <!-- Networking -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card shadow-lg p-5">
                <div class="card-body">
                    <div class="text-center">
                        <i class="fas fa-network-wired card-icon"></i>
                        <h4 class="card-title">Networking</h4>
                    </div>
                    <p class="card-text m-0 p-0">
                    "Networking in vehicle booking links providers, customers, and platforms for seamless transactions and better experiences."
</p>

                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Footer -->
    <?php include("vendor/inc/footer.php"); ?>

    <!-- JavaScript for Card Animation on Scroll & Header Image Interaction -->
    <script>
      // Check if an element is fully in the viewport
      function isInViewport(element) {
        const rect = element.getBoundingClientRect();
        return rect.top >= 0 && rect.bottom <= (window.innerHeight || document.documentElement.clientHeight);
      }
      
      // Animate cards into view
      const cards = document.querySelectorAll('.card');
      function checkCardsInView() {
        cards.forEach(card => {
          if (isInViewport(card)) {
            card.classList.add('visible');
          }
        });
      }
      window.addEventListener('scroll', checkCardsInView);
      window.addEventListener('load', checkCardsInView);

      // Toggle zoom effect on header image click
      const headerImage = document.querySelector('.animate-header');
      if (headerImage) {
        headerImage.addEventListener('click', function() {
          this.classList.toggle('zoom');
        });
      }
      // Intersection Observer for smoother animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.service-card').forEach(card => {
        observer.observe(card);
    });
    </script>

  </body>
  
</html>
