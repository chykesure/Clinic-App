<!DOCTYPE html>
<html lang="en">
    
<head>
        <meta charset="utf-8" />
        <title>Logged Out | Ilesa Plant Clinic</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        
        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

        <!-- App css -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" />

        <!-- Custom Yellow & Black Theme CSS -->
        <style>
            :root {
                --ab-yellow: #FFD200;
                --ab-black: #121212;
                --card-bg: #1E1E1E;
                --text-white: #F4F4F4;
            }

            body {
                background-color: var(--ab-black);
                font-family: 'Open Sans', sans-serif;
                color: var(--text-white);
            }

            .authentication-bg {
                background-color: var(--ab-black);
                background-image: radial-gradient(circle at 50% 50%, #2a2a2a 0%, #121212 100%);
            }

            .account-pages {
                position: relative;
                z-index: 2;
            }

            /* Card Styling */
            .card {
                background-color: var(--card-bg);
                border: none;
                border-top: 4px solid var(--ab-yellow);
                border-radius: 10px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.5);
                padding: 40px;
            }

            h3 {
                font-family: 'Montserrat', sans-serif;
                color: var(--text-white);
                font-weight: 700;
                margin-top: 20px;
            }

            p.text-muted {
                color: #aaa !important;
            }

            /* Logo */
            .logo-img {
                height: 45px;
            }

            /* Checkmark Animation & Color */
            .logout-checkmark {
                width: 100px;
                height: 100px;
                margin: 0 auto 20px;
            }
            
            .path {
                stroke-dasharray: 1000;
                stroke-dashoffset: 0;
                animation: dash 2s ease-in-out forwards;
            }

            @keyframes dash {
                0% { stroke-dasharray: 1000; stroke-dashoffset: 1000; }
                100% { stroke-dasharray: 1000; stroke-dashoffset: 0; }
            }

            /* Action Buttons Styling */
            .btn-action {
                display: inline-block;
                padding: 10px 25px;
                background-color: var(--ab-yellow);
                color: var(--ab-black);
                font-weight: 700;
                text-transform: uppercase;
                border-radius: 4px;
                margin: 5px;
                transition: all 0.3s ease;
                font-family: 'Montserrat', sans-serif;
                border: 2px solid var(--ab-yellow);
            }

            .btn-action:hover {
                background-color: transparent;
                color: var(--ab-yellow);
                text-decoration: none;
                transform: translateY(-2px);
            }

            .btn-outline-action {
                display: inline-block;
                padding: 10px 25px;
                background-color: transparent;
                color: var(--text-white);
                font-weight: 600;
                text-transform: uppercase;
                border-radius: 4px;
                margin: 5px;
                transition: all 0.3s ease;
                border: 2px solid #444;
            }

            .btn-outline-action:hover {
                border-color: var(--ab-yellow);
                color: var(--ab-yellow);
                text-decoration: none;
            }
        </style>

    </head>

    <body class="authentication-bg">

        <div class="account-pages mt-5 mb-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card text-center">
                            
                            <div class="mb-4">
                                
                            </div>

                            <div class="logout-checkmark">
                                <!-- Changed stroke color to Yellow (#FFD200) -->
                                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 130.2 130.2">
                                    <circle class="path circle" fill="none" stroke="#FFD200" stroke-width="6" stroke-miterlimit="10" cx="65.1" cy="65.1" r="62.1"/>
                                    <polyline class="path check" fill="none" stroke="#FFD200" stroke-width="6" stroke-linecap="round" stroke-miterlimit="10" points="100.2,40.2 51.5,88.8 29.8,67.5 "/>
                                </svg>
                            </div>

                            <h3 class="mb-3">Securely Logged Out</h3>

                            <p class="text-muted mb-4 font-13"> 
                                You have been successfully signed out of the Ilesa Plant Clinic system.
                            </p>

                            <div class="mt-4">
                                <a href="index.php" class="btn-action">Log In Again</a>
                                <a href="../../index.php" class="btn-outline-action">Home Page</a>
                            </div>

                        </div> <!-- end card-body -->
                        <!-- end card -->

                        <div class="row mt-4">
                            <div class="col-12 text-center">
                                <p class="text-white-50">© <?php echo date("Y"); ?> Ilesa Plant Clinic. AB-InBev.</p>
                            </div> 
                        </div>
                        <!-- end row -->

                    </div> <!-- end col -->
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end page -->

        <!-- Vendor js -->
        <script src="assets/js/vendor.min.js"></script>
        <!-- App js -->
        <script src="assets/js/app.min.js"></script>
        
    </body>

</html>