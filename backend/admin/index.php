<?php
    session_start();
    include('assets/inc/config.php');//get configuration file
    if(isset($_POST['admin_login']))
    {
        $ad_email=$_POST['ad_email'];
        
        // SQL to log in user using ONLY ad_email
        $stmt=$mysqli->prepare("SELECT ad_id, ad_email FROM his_admin WHERE ad_email=? ");
        
        // Bind fetched parameters (only one parameter 's' now)
        $stmt->bind_param('s', $ad_email);
        
        $stmt->execute();//execute bind
        
        // Bind result
        $stmt -> bind_result($ad_id, $ad_email);
        
        $rs=$stmt->fetch();
        
        if($rs)
            {
                // Assign session to admin id and email
                $_SESSION['ad_id']=$ad_id;
                $_SESSION['ad_email']=$ad_email;
                
                header("location:his_admin_dashboard.php");
            }

        else
            {
                $err = "Access Denied: Invalid Email Address";
            }
    }
?>
<!--End Login-->
<!DOCTYPE html>
<html lang="en">
    
<head>
        <meta charset="utf-8" />
        <title>Admin Login | Ilesa Plant Clinic</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="" name="description" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        
        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

        <!-- App css -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" />
        
        <!--Load Sweet Alert Javascript-->
        <script src="assets/js/swal.js"></script>

        <!-- Custom Yellow & Black Theme CSS -->
        <style>
            :root {
                --ab-yellow: #FFD200;
                --ab-black: #121212;
                --card-bg: #1E1E1E;
                --input-bg: #2C2C2C;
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
                padding: 20px;
            }

            .card-body h3 {
                font-family: 'Montserrat', sans-serif;
                color: var(--ab-yellow);
                font-weight: 700;
                margin-bottom: 20px;
            }

            .card-body p {
                color: #aaa;
            }

            /* Input Styling */
            .form-control {
                background-color: var(--input-bg);
                border: 1px solid #444;
                color: white;
                height: 50px;
                border-radius: 5px;
            }

            .form-control:focus {
                background-color: #333;
                border-color: var(--ab-yellow);
                color: white;
                box-shadow: 0 0 0 0.2rem rgba(255, 210, 0, 0.25);
            }

            .form-control::placeholder {
                color: #777;
            }

            /* Button Styling - Overriding btn-primary to Yellow Theme */
            .btn-primary {
                background-color: var(--ab-yellow) !important;
                border-color: var(--ab-yellow) !important;
                color: var(--ab-black) !important;
                font-weight: 700;
                text-transform: uppercase;
                font-family: 'Montserrat', sans-serif;
                padding: 12px;
                letter-spacing: 1px;
                transition: all 0.3s ease;
            }

            .btn-primary:hover {
                background-color: transparent !important;
                color: var(--ab-yellow) !important;
                border-color: var(--ab-yellow) !important;
            }

            /* Logo Styling */
            .logo-img {
                height: 40px;
                margin-bottom: 20px;
            }
        </style>

        <!--Inject SWAL-->
        <?php if(isset($success)) {?>
        <script>
            setTimeout(function () { 
                swal("Success","<?php echo $success;?>","success");
            }, 100);
        </script>
        <?php } ?>

        <?php if(isset($err)) {?>
        <script>
            setTimeout(function () { 
                swal("Access Denied","<?php echo $err;?>","error");
            }, 100);
        </script>
        <?php } ?>

    </head>

    <body class="authentication-bg">

        <div class="account-pages mt-5 mb-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card">
                            <div class="card-body p-4">
                                
                                <div class="text-center w-75 m-auto">
                                    <h3 class="mt-2">Admin Portal</h3>
                                    <p class="text-muted mb-4">Enter your email to access system controls.</p>
                                </div>

                                <form method='post' >

                                    <div class="form-group mb-4">
                                        <label for="emailaddress" style="color:white; font-weight:600;">Email Address</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <!-- Admin Shield Icon -->
                                                <span class="input-group-text" style="background:#333; border-color:#444; color:var(--ab-yellow);"><i class="fa fa-shield-alt"></i></span>
                                            </div>
                                            <input class="form-control" name="ad_email" type="email" id="emailaddress" required="" placeholder="admin@ilesaclinic.com">
                                        </div>
                                    </div>

                                    <div class="form-group mb-0 text-center">
                                        <button class="btn btn-primary btn-block" name="admin_login" type="submit"> 
                                            <i class="fa fa-lock mr-2"></i> Admin Access 
                                        </button>
                                    </div>

                                </form>
                            </div> <!-- end card-body -->
                        </div>
                        <!-- end card -->

                        <div class="row mt-3">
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