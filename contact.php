<?php
session_start(); // Start session for success messages
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vehiclebookings";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success_message = "";

// Process form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Validate inputs
    $errors = [];
    
    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors[] = "Invalid phone number format";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($errors)) {
        $sql = "INSERT INTO tms_contact (name, phone, email, message, created_at)
                VALUES ('$name', '$phone', '$email', '$message', NOW())";
       if ($conn->query($sql)) {
        $_SESSION['success_message'] = "Message sent successfully!";
        header("Location: contact.php"); // Redirect to contact page
        exit();
    } else {
        $errors[] = "Database error: " . $conn->error;
    }
}

// Store errors in session
$_SESSION['errors'] = $errors;
header("Location: contact.php"); // Redirect
exit();
}
    
   
?>

<!DOCTYPE html>
<html lang="en">
<?php include("vendor/inc/head.php"); ?>

<head>
    <!-- AOS CSS for scroll animations -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <style>
        /* Custom container styling */
        .container-custom {
            padding-top: 10px;
            max-width: 900px;
            margin: 0 auto;
        }
        /* Contact Form Card */
        .contact-card {
            background: #fff;
            border-radius: 8px;
            padding: 80px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        /* Contact Info Card */
        .contact-info-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        /* Contact Info Items */
        .contact-info-item {
            display: flex;
            align-items: center;
            padding: 15px;
            margin-bottom: 15px;
            background: #ffffff;
            border-radius: 5px;
            border: 1px solid #ddd;
            transition: all 0.3s ease-in-out;
        }
        .contact-info-item i {
            font-size: 22px;
            color: #007bff;
            margin-right: 15px;
        }
        .contact-info-item:hover {
            background-color: #007bff;
            color: white;
            transform: scale(1.05);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        .contact-info-item:hover i {
            color: white;
        }
        </style>
    
</head>
!-- Animate.css for Bootstrap animations --!
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<body>
    <!-- Navigation -->
    <?php include("vendor/inc/nav.php"); ?>
     
    <!-- Bootstrap Modal for Success Message -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-success" id="successModalLabel">Success</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="successMessage"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

   <!-- Page Content -->
  <div class="container py-5">



<div class="container py-5">
       
          
<!-- Page Heading/Breadcrumbs -->
<h1 class="mt-4 mb-3 contact-heading text-center">Contact Us</h1>

<ol class="breadcrumb justify-content-center">
  <li class="breadcrumb-item">
    <a href="index.php">Home</a>
  </li>
  <li class="breadcrumb-item active">Contact</li>
</ol>
<div class="row">
            <!-- Left Column: Contact Form with scroll animation (fade from right) -->
            <div class="col-lg-6" data-aos="fade-right">
                <div class="contact-card p-4 p-lg-5">
                    <h3 class="mb-4 text-primary">Send us a Message</h3>
                    <!-- Display Errors -->
                    <?php if (isset($_SESSION['errors'])): ?>
                    <div class="alert alert-danger mb-4">
                        <?php 
                        foreach ($_SESSION['errors'] as $error) {
                            echo "<p class='mb-1'>$error</p>";
                        }
                        unset($_SESSION['errors']);
                        ?>
                    </div>
                    <?php endif; ?>
                    <!-- Contact Form -->
                    <form name="sentMessage" id="contactForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                        <div class="mb-4">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" placeholder="John Doe" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" name="phone" placeholder="+91 0000000000" pattern="[0-9]{10}" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" placeholder="name@example.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" name="message" rows="5" placeholder="Write your message here..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-send me-2"></i>Send Message
                        </button>
                    </form>
                </div>
            </div>
            <!-- Right Column: Contact Details with scroll animation (fade from left) -->
            <div class="col-lg-6" data-aos="fade-left">
                <div class="contact-info-card">
                    <h3 class="text-primary text-center mb-4">Contact Details</h3>
                    <div class="contact-info-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h6>Email Address</h6>
                            <p class="mb-0">webstar@gmail.com</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h6>Contact Number</h6>
                            <p class="mb-0">+91 9289920974</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h6>Location</h6>
                            <p class="mb-0">Collector Office Opposite, Nagercoil Kanyakumari.</p>
                        </div>
                    </div>
                    <!-- Working Time Section -->
                    <div class="contact-info-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h6>Working Time</h6>
                            <p class="mb-0">Monday to Sunday</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

                </div>
            </div>
        </div>
    </div>

<!-- Add Animate.css for animations -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
                    </div>
                    </div>
    <!-- Footer -->
    <?php include("vendor/inc/footer.php"); ?>
                    </div>
                    </div>
    <!-- AOS Library -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <!-- Form Validation Script -->
    <script>
        // Client-side validation
        (function() {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')
            
            Array.prototype.slice.call(forms)
                .forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }
                        form.classList.add('was-validated')
                    }, false)
                })
        })();

        // Auto-hide success message after 5 seconds
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                let alertBox = document.querySelector('.success-message-container');
                if (alertBox) {
                    alertBox.style.opacity = "0";
                    setTimeout(() => alertBox.remove(), 500);
                }
            }, 5000);
        });

        // Initialize AOS for scroll animations
        AOS.init({
            once: true
        });

        document.addEventListener("DOMContentLoaded", function () {
            // Check if success message exists in PHP session
            <?php if (isset($_SESSION['success_message'])): ?>
                let successMessage = "<?php echo $_SESSION['success_message']; ?>";
                let msgElement = document.getElementById("successMessage");
                if (msgElement) msgElement.innerText = successMessage;
                if (typeof $ !== 'undefined' && $.fn.modal) {
                    $('#successModal').modal('show');
                } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    let successModal = new bootstrap.Modal(document.getElementById("successModal"));
                    successModal.show();
                }
                <?php unset($_SESSION['success_message']); // Clear session message ?>
            <?php endif; ?>
        });
    </script>
</body>
</html>