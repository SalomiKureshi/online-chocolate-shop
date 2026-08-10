<?php
session_start();
if (!empty($_SESSION['cart'])) {
    $printCount = count($_SESSION['cart']);
}
else {
    $printCount = 0;
}
if (!empty($_SESSION['user_users_id']) && !empty($_SESSION['user_users_username'])) {
    $printUsername = $_SESSION['user_users_username'];
}
else {
    $printUsername = "None"; 
}
?>
<!doctype html>
<html lang="en">
 
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>OCS - About Us</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link href="fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/userpage.css">
    <link rel="stylesheet" href="fonts/fontawesome/css/fontawesome-all.css">
</head>

<body>
    <!-- ============================================================== -->
    <!-- main wrapper -->
    <!-- ============================================================== -->
    <div class="dashboard-main-wrapper">
         <!-- ============================================================== -->
        <!-- navbar -->
        <!-- ============================================================== -->
         <div class="dashboard-header">
            <nav class="navbar navbar-expand-lg bg-white fixed-top">
            <img src="uploads/logo4.png" alt="" class="user-avatar-xl rounded-circle">
	  <p class="navbar-brand" >ChocoTales</p>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span><i class="fas fa-bars mx-3
"></i></span>
                </button>
                <div class="collapse navbar-collapse " id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-right-top">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Home</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="#" id="navbarDropdownMenuLink1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Shop</a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink1">
                            <?php
                            require_once('config.php');
                            $select = "SELECT * FROM chocotales_category";
                            $query = mysqli_query($conn, $select);
                            while ($res = mysqli_fetch_assoc($query)) {
                            ?>
                                <a class="dropdown-item" href="shop.php?category=<?php echo $res['category_id'];?>">
                                    <?php echo $res['category_name'];?>
                                </a>
                            <?php
                            }
                            ?>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="cart.php"><i class="fas fa-shopping-cart"></i> <span class="badge badge-pill badge-secondary"><?php echo $printCount;?></span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="about.php">About us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="contact.php">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-primary font-weight-bold" href="admin/index.php"><i class="fas fa-user-shield mr-1"></i> Admin</a>
                        </li>
                        <li class="nav-item dropdown nav-user">
                            <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="uploads/abcd.png" alt="" class="user-avatar-md rounded-circle"></a>
                            <div class="dropdown-menu dropdown-menu-right nav-user-dropdown" aria-labelledby="navbarDropdownMenuLink2">
                                <div class="nav-user-info">
                                    <h5 class="mb-0 text-white nav-user-name"><?php echo $printUsername;?></h5>
                                    <span class="status"></span><span class="ml-2">Available</span>
                                </div>
                                <a class="dropdown-item" href="account_users.php"><i class="fas fa-user mr-2"></i>Account</a>
                                <a class="dropdown-item" href="login_users.php"><i class="fas fa-sign-in-alt mr-2"></i>Login</a>
                                <a class="dropdown-item" href="logout_users.php"><i class="fas fa-power-off mr-2"></i>Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
        <!-- ============================================================== -->
        <!-- end navbar -->
        <!-- ============================================================== -->
        
        <!-- ============================================================== -->
        <!-- wrapper  -->
        <!-- ============================================================== -->
        <!-- <div class="dashboard-wrapper"> -->
            <div class="container-fluid dashboard-content">    
                
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="page-header">
                            <h2 class="pageheader-title">Contact</h2>
                            <p class="pageheader-text">Proin placerat ante duiullam scelerisque a velit ac porta, fusce sit amet vestibulum mi. Morbi lobortis pulvinar quam.</p>
                            <div class="page-breadcrumb">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="index.php" class="breadcrumb-link">Home</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Contact us</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mx-5 mb-4 align-items-stretch">
                    <!-- Contact Details Column (Left) -->
                    <div class="col-xl-4 col-lg-5 col-md-12 col-sm-12 col-12 mb-4 mb-lg-0">
                        <div class="card h-100 shadow border-0 rounded" style="background-color: #3d405c;">
                            <div class="card-body p-4">
                                <h3 class="text-white mb-4 mt-2">Get in Touch</h3>
                                
                                <div class="mb-4">
                                    <h5 class="text-white font-weight-bold mb-2"><i class="fas fa-map-marker-alt mr-2" style="color: #ae6e58;"></i>Visit Us</h5>
                                    <p class="text-light mb-0" style="opacity: 0.8; font-size: 0.95rem; line-height: 1.6;">
                                        1213/1214, 12th Floor, GoldCrest Business Center, Opposite Manubhai Jewelers & Above Westside Showroom, L.T. Road, Borivali West, Mumbai – 400092
                                    </p>
                                </div>
                                <hr style="border-color: rgba(255,255,255,0.1);">
                                <div class="mb-4 mt-4">
                                    <h5 class="text-white font-weight-bold mb-2"><i class="fas fa-envelope mr-2" style="color: #ae6e58;"></i>Email Us</h5>
                                    <p class="text-light mb-0" style="opacity: 0.8; font-size: 0.95rem;">
                                        <a href="mailto:chocotales123@gmail.com" class="text-light">chocotales123@gmail.com</a>
                                    </p>
                                </div>
                                <hr style="border-color: rgba(255,255,255,0.1);">
                                <div class="mt-4">
                                    <h5 class="text-white font-weight-bold mb-2"><i class="fas fa-phone-alt mr-2" style="color: #ae6e58;"></i>Call Us</h5>
                                    <p class="text-light mb-0" style="opacity: 0.8; font-size: 0.95rem;">(+91) 8765342344 <br> (+91) 9564322678</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact Form Column (Right) -->
                    <div class="col-xl-8 col-lg-7 col-md-12 col-sm-12 col-12">
                        <div class="card h-100 shadow border-0 rounded p-3">
                            <div class="card-body">
                                <h3 class="font-weight-bold mb-2 text-dark">Send Us a Message</h3>
                                <p class="text-muted mb-4" style="font-size: 0.95rem;">Have questions about our orders or wholesale queries? Fill out the form below.</p>
                                
                                <form>
                                    <div class="row">
                                        <div class="col-md-6 form-group mb-3">
                                            <label class="font-weight-bold text-dark" style="font-size: 0.85rem;">Full Name</label>
                                            <input type="text" class="form-control" placeholder="John Doe" required style="border-radius: 6px;">
                                        </div>
                                        <div class="col-md-6 form-group mb-3">
                                            <label class="font-weight-bold text-dark" style="font-size: 0.85rem;">Email Address</label>
                                            <input type="email" class="form-control" placeholder="john@example.com" required style="border-radius: 6px;">
                                        </div>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold text-dark" style="font-size: 0.85rem;">Subject</label>
                                        <input type="text" class="form-control" placeholder="How can we help you?" required style="border-radius: 6px;">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="font-weight-bold text-dark" style="font-size: 0.85rem;">Your Message</label>
                                        <textarea class="form-control" rows="4" placeholder="Write your message here..." required style="border-radius: 6px;"></textarea>
                                    </div>
                                    <div class="text-right mt-3">
                                        <button type="button" class="btn btn-primary btn-rounded shadow-sm px-4 py-2" onclick="alert('Thank you for reaching out! Your message has been sent successfully.');">Send Message <i class="fas fa-paper-plane ml-2"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Google Map Section (Below the form, compactly sized) -->
                <div class="row mx-5 mb-5 justify-content-center">
                    <div class="col-12">
                        <div class="card shadow border-0 rounded">
                            <div class="card-body p-2">
                                <iframe 
                                    src="https://maps.google.com/maps?q=Goldcrest%20Business%20Center,%20Borivali%20West,%20Mumbai&t=&z=14&ie=UTF8&iwloc=&output=embed" 
                                    width="100%" 
                                    height="300" 
                                    style="border:0; border-radius: 0.25rem;" 
                                    allowfullscreen="" 
                                    loading="lazy">
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- ============================================================== -->
            <!-- footer -->
            <?php include('footer.php'); ?>
            <!-- ============================================================== -->
            <!-- end footer -->
            <!-- ============================================================== -->
        <!-- </div> -->
    </div>
    <!-- ============================================================== -->
    <!-- end main wrapper -->
    <!-- ============================================================== -->
    <!-- Optional JavaScript -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/jquery.slimscroll.js"></script>
    <script src="js/main-js.js"></script>
</body>
 
</html>