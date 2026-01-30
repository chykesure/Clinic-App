<?php
    session_start();
    include('assets/inc/config.php');//get configuration file
    if(isset($_POST['doc_login']))
    {
        $doc_number = $_POST['doc_number'];
        
        // SQL to log in user using ONLY doc_number
        $stmt=$mysqli->prepare("SELECT doc_id, doc_number FROM his_docs WHERE doc_number=? ");
        
        // Bind fetched parameters (only one parameter 's' now)
        $stmt->bind_param('s', $doc_number);
        
        $stmt->execute();//execute bind
        
        // Bind result
        $stmt->bind_result($doc_id, $doc_number);
        
        $rs=$stmt->fetch();
        
        if($rs)
        {   
            // Assign sessions
            $_SESSION['doc_id'] = $doc_id;
            $_SESSION['doc_number'] = $doc_number;
            
            header("location:his_doc_dashboard.php");
        }
        else
        {
            #echo "<script>alert('Access Denied Please Check Your Credentials');</script>";
            $err = "Access Denied: Invalid Nurse Number";
        }
    }
?>
<!--End Login-->
<!DOCTYPE html>
<html lang="en">
    
<head>
        <meta charset="utf-8" />
        <title>Nurse Login | Ilesa Plant Clinic</title>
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

            /* Button Styling - Overriding btn-success */
            .btn-success {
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

            .btn-success:hover {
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
                                    
                                    <h3 class="mt-2">Nurse Portal</h3>
                                    <p class="text-muted mb-4">Enter your unique Nurse Number to access the panel.</p>
                                </div>

                                <form method='post' >

                                    <div class="form-group mb-4">
                                        <label for="doc_number" style="color:white; font-weight:600;">Nurse Number</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" style="background:#333; border-color:#444; color:var(--ab-yellow);"><i class="fa fa-user"></i></span>
                                            </div>
                                            <input class="form-control" name="doc_number" type="text" id="doc_number" required="" placeholder="e.g. DOC-001">
                                        </div>
                                    </div>

                                    <div class="form-group mb-0 text-center">
                                        <button class="btn btn-success btn-block" name="doc_login" type="submit"> 
                                            <i class="fa fa-sign-in-alt mr-2"></i> Secure Login 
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