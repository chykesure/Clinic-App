<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Page Title -->
    <title>Ilesa Plant Clinic | AB-InBev</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/logo/favicon.png" type="image/x-icon">
    
    <!-- Google Fonts: Montserrat (Headings) & Open Sans (Body) -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/animate-3.7.0.css">
    <link rel="stylesheet" href="assets/css/font-awesome-4.7.0.min.css">
    <link rel="stylesheet" href="assets/css/bootstrap-4.1.3.min.css">
    <link rel="stylesheet" href="assets/css/owl-carousel.min.css">
    <link rel="stylesheet" href="assets/css/jquery.datetimepicker.min.css">
    <link rel="stylesheet" href="assets/css/linearicons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Custom Yellow & Black Professional CSS -->
    <style>
        :root {
            /* Ilesa Plant / AB InBev Theme Colors */
            --primary-yellow: #FFD200; /* Industrial Safety Yellow */
            --primary-black: #121212;  /* Deep Black */
            --secondary-black: #1E1E1E; /* Dark Grey for Cards */
            --text-white: #F4F4F4;
            --text-grey: #B0B0B0;
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            color: var(--text-white);
            background-color: var(--primary-black);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            color: var(--primary-yellow);
        }

        a { text-decoration: none; }

        /* --- Header & Nav --- */
        .header-area {
            background: rgba(18, 18, 18, 0.95);
            box-shadow: 0 4px 20px rgba(0,0,0,0.5);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 2px solid var(--primary-yellow);
        }

        .logo-container img {
            max-height: 45px;
            width: auto;
            filter: brightness(0) invert(1); /* Makes Logo White for contrast, remove filter to keep original color */
        }

        .nav-menu li a {
            font-weight: 600;
            color: var(--text-white);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px 15px !important;
            transition: var(--transition);
        }

        .nav-menu li a:hover {
            color: var(--primary-yellow);
        }

        /* Buttons Styling */
        .btn-yellow {
            background-color: var(--primary-yellow);
            color: var(--primary-black);
            padding: 10px 25px;
            border-radius: 4px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 13px;
            border: 2px solid var(--primary-yellow);
            transition: var(--transition);
        }

        .btn-yellow:hover {
            background-color: transparent;
            color: var(--primary-yellow);
            box-shadow: 0 0 15px rgba(255, 210, 0, 0.4);
        }

        .btn-outline-dark {
            background-color: transparent;
            color: var(--text-white);
            border: 2px solid var(--text-white);
            padding: 10px 25px;
            border-radius: 4px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 13px;
            transition: var(--transition);
        }

        .btn-outline-dark:hover {
            background-color: var(--text-white);
            color: var(--primary-black);
        }

        /* --- Hero / Banner Area --- */
        .banner-area {
            padding: 120px 0 80px 0;
            background: var(--primary-black);
            position: relative;
            overflow: hidden;
        }

        /* Decorative Background Elements */
        .banner-area::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(255,210,0,0.1) 0%, rgba(18,18,18,0) 70%);
            border-radius: 50%;
            z-index: 1;
        }

        .banner-content h4 {
            color: var(--text-white);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 16px;
            letter-spacing: 3px;
            margin-bottom: 15px;
            border-left: 4px solid var(--primary-yellow);
            padding-left: 15px;
        }

        .banner-content h1 {
            font-size: 4rem;
            color: var(--primary-yellow);
            margin-bottom: 25px;
            line-height: 1.1;
        }

        .banner-content p {
            font-size: 1.1rem;
            color: var(--text-grey);
            margin-bottom: 35px;
            max-width: 550px;
            line-height: 1.8;
        }

        .hero-image {
            position: relative;
            z-index: 2;
        }

        .hero-image img {
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            border: 1px solid #333;
            transition: var(--transition);
        }

        .hero-image:hover img {
            border-color: var(--primary-yellow);
            transform: scale(1.02);
        }

        /* --- Quick Access Cards --- */
        .access-section {
            padding-bottom: 100px;
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }

        .access-card {
            background: var(--secondary-black);
            padding: 40px 30px;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            transition: var(--transition);
            border: 1px solid #333;
            text-align: center;
            height: 100%;
        }

        .access-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary-yellow);
            box-shadow: 0 15px 40px rgba(255, 210, 0, 0.15);
        }

        .access-icon {
            font-size: 45px;
            color: var(--primary-yellow);
            margin-bottom: 20px;
            display: inline-block;
        }

        .access-card h3 {
            font-size: 22px;
            color: var(--text-white);
            margin-bottom: 15px;
        }

        .access-card p {
            color: var(--text-grey);
            font-size: 14px;
            margin-bottom: 25px;
        }

        /* Mobile Adjustments */
        @media (max-width: 768px) {
            .banner-content h1 { font-size: 2.5rem; }
            .header-area { text-align: center; padding: 15px 0; }
            .nav-menu { margin-top: 15px; background: #000; padding: 20px; border-top: 2px solid var(--primary-yellow); }
        }
    </style>
</head>
<body>

    <!-- Header Area Starts -->
    
    <!-- Header Area End -->
    
    <!-- Banner Area Starts -->
    <section class="banner-area">
        <div class="container">
            <div class="row align-items-center">
                <!-- Text Content -->
                <div class="col-lg-6 banner-content wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.2s">
                    <h4>Ilesa Plant Clinic</h4>
                    <h1>Excellence in <br>Industrial Healthcare</h1>
                    <p>
                        Delivering world-class medical services to the AB-InBev workforce. 
                        Safety, efficiency, and premium care in the heart of the Ilesa Plant.
                    </p>
                </div>
                
                <!-- Image Content -->
                <div class="col-lg-6 hero-image wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.4s">
                    <!-- Professional Medical Image with slight yellow overlay feel -->
                    <img src="https://images.unsplash.com/photo-1538108149393-fbbd81895907?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80" alt="Professional Doctor">
                </div>
            </div>
        </div>
    </section>

    <!-- Dynamic Access Cards Section -->
    <section class="access-section">
        <div class="container">
            <div class="row justify-content-center">
                
                <!-- Doctor Login Card -->
                <div class="col-lg-5 col-md-6 mb-4 wow fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.5s">
                    <div class="access-card">
                        <div class="access-icon">
                            <i class="fa fa-user-md"></i>
                        </div>
                        <h3>Medical Staff</h3>
                        <p>Secure access for doctors and nurses to manage patient records and schedules.</p>
                        <a href="backend/doc/index.php" class="btn btn-outline-dark btn-block">Nurse Portal</a>
                    </div>
                </div>

                <!-- Admin Login Card -->
                <div class="col-lg-5 col-md-6 mb-4 wow fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.7s">
                    <div class="access-card">
                        <div class="access-icon">
                            <i class="fa fa-cogs"></i>
                        </div>
                        <h3>Administration</h3>
                        <p>System control panel for administrators and facility managers.</p>
                        <a href="backend/admin/index.php" class="btn btn-yellow btn-block">Admin Portal</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Javascript -->
    <script src="assets/js/vendor/jquery-2.2.4.min.js"></script>
    <script src="assets/js/vendor/bootstrap-4.1.3.min.js"></script>
    <script src="assets/js/vendor/wow.min.js"></script>
    <script src="assets/js/vendor/owl-carousel.min.js"></script>
    <script src="assets/js/vendor/jquery.datetimepicker.full.min.js"></script>
    <script src="assets/js/vendor/jquery.nice-select.min.js"></script>
    <script src="assets/js/vendor/superfish.min.js"></script>
    <script src="assets/js/main.js"></script>
    
    <!-- Initialize WOW.js for animations -->
    <script>
        new WOW().init();
    </script>
</body>
</html>