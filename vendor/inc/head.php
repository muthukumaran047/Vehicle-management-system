<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Premium Vehicle Booking System">
    <meta name="author" content="MartDevelopers">

    <title> NDMK TRAVELS</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles -->
    <style>
        :root {
            --primary-color: #07294d;
            --secondary-color: #ffd700;
            --accent-color: #4ecdc4;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Enhanced Navbar */
        .navbar {
            background: var(--primary-color) !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 0.8rem 1rem;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover {
            transform: translateX(5px);
        }

        .brand-logo {
            width: 40px;
            margin-right: 12px;
            animation: logoFloat 3s ease-in-out infinite;
        }

        /* Animated Title */
        .animated-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: #fff;
            overflow: hidden;
            white-space: nowrap;
            letter-spacing: 1.5px;
            position: relative;
            display: inline-block;
            animation: 
                typing 3.5s steps(40, end) forwards,
                blink-caret 0.75s step-end infinite;
        }

        @keyframes typing {
            from { width: 0 }
            to { width: 100% }
        }

        @keyframes blink-caret {
            from, to { border-color: transparent }
            50% { border-color: var(--secondary-color); }
        }

        /* Navigation Items */
        .nav-item {
            margin: 0 10px;
            position: relative;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s ease;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--secondary-color);
            transition: width 0.3s ease;
        }

        .nav-link:hover::before {
            width: 100%;
        }

        /* Mobile Menu */
        .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.5);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3e%3cpath stroke='rgba(255, 255, 255, 0.8)' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Hero Section Animation */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, #0d3b66 100%);
            padding: 8rem 0 6rem;
            clip-path: polygon(0 0, 100% 0, 100% 90%, 0 100%);
        }

        /* CTA Button Animation */
        .cta-button {
            margin-top: 2.5rem;
            opacity: 0;
            animation: slideIn 1s ease-out forwards;
            animation-delay: 4s;
            transform: translateY(20px);
            padding: 15px 40px;
            font-size: 1.1rem;
            border-radius: 30px;
            background: linear-gradient(45deg, var(--accent-color), #3aa89f);
            border: none;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        @media (max-width: 768px) {
            .animated-title {
                font-size: 1.8rem;
                animation: typing 2.5s steps(30, end);
            }
            
            .hero-section {
                padding: 6rem 0 4rem;
            }
            
            .cta-button {
                padding: 12px 30px;
                font-size: 1rem;
            }
        }

        @keyframes logoFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap JS and dependencies -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</head>