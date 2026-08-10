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
    <link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
    <link rel="stylesheet" type="text/css" href="css/owl.theme.default.min.css">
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
                    <span><i class="fas fa-bars mx-3"></i></span>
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
                            <h2 class="pageheader-title">About us</h2>
                            <p class="pageheader-text">Proin placerat ante duiullam scelerisque a velit ac porta, fusce sit amet vestibulum mi. Morbi lobortis pulvinar quam.</p>
                            <div class="page-breadcrumb">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="index.php" class="breadcrumb-link">Home</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">About us</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mx-5 mb-5 align-items-center">
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 mb-4 mb-lg-0">
                        <img src="uploads/pic3.png" alt="About ChocoTales" class="img-fluid rounded shadow-lg">
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 pl-xl-5 pl-lg-5">
                        <h2 class="display-5 text-dark font-weight-bold mb-4">Crafting Delightful Moments</h2>
                        <p class="lead text-muted mb-4">
                            ChocoTales is India's premier Omni-channel retailer and the official curator of imported, luxury chocolates. Every product we offer is 100% authentic, sourced directly from the world's most renowned artisan brands.
                        </p>
                        <p class="text-secondary mb-3">
                            For over 21 years, we have devoted ourselves to bringing joy to our customers' everyday lives. Our world-class chocolates are crafted using the finest ingredients, in abundance. We take immense pride in our rich heritage, our uncompromising quality, the passion of our workmanship, and above all, you—our customers.
                        </p>
                        <p class="text-secondary mb-4">
                            We founded ChocoTales with a singular vision: to be your everyday partner in creating beautiful, delicious moments. Life, after all, is meant to be celebrated. So go ahead, treat yourself and your loved ones to a little taste of luxury.
                        </p>
                        <h5 class="text-primary font-italic">— Team ChocoTales</h5>
                    </div>
                </div>

                <!-- NEW SECTION 1: CORE VALUES -->
                <div class="row mx-5 mt-5 pt-4 mb-5">
                    <div class="col-12 text-center mb-5">
                        <h2 class="font-weight-bold" style="color: #3d405c;">Our Philosophy</h2>
                        <p class="text-muted">The foundational pillars that distinguish our chocolates from the rest.</p>
                    </div>
                    
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 text-center px-4 mb-4 mb-md-0">
                        <div class="mb-4">
                            <i class="fas fa-star fa-3x" style="color: #ae6e58;"></i>
                        </div>
                        <h4 class="font-weight-bold text-dark">Uncompromising Quality</h4>
                        <p class="text-muted mt-3" style="font-size: 0.95rem; line-height: 1.6;">We meticulously source only the finest cocoa beans and premium ingredients, ensuring every bite meets our absolute gold standard of taste.</p>
                    </div>
                    
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 text-center px-4 mb-4 mb-md-0">
                        <div class="mb-4">
                            <i class="fas fa-leaf fa-3x" style="color: #ae6e58;"></i>
                        </div>
                        <h4 class="font-weight-bold text-dark">Artisanal Craftsmanship</h4>
                        <p class="text-muted mt-3" style="font-size: 0.95rem; line-height: 1.6;">Our master chocolatiers bring decades of experience, blending traditional techniques with modern innovation to sculpt edible art.</p>
                    </div>
                    
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 text-center px-4 mb-4 mb-md-0">
                        <div class="mb-4">
                            <i class="fas fa-gift fa-3x" style="color: #ae6e58;"></i>
                        </div>
                        <h4 class="font-weight-bold text-dark">Joyful Gifting</h4>
                        <p class="text-muted mt-3" style="font-size: 0.95rem; line-height: 1.6;">Chocolate is the language of love. We design our packaging and flavors specifically to create unforgettable gifting experiences.</p>
                    </div>
                </div>

                <!-- NEW SECTION 2: LEGACY STATS BANNER -->
                <div class="row mx-5 mb-5 pb-3">
                    <div class="col-12">
                        <div class="card border-0 rounded shadow-sm" style="background-color: #3d405c;">
                            <div class="card-body py-5 text-center">
                                <div class="row align-items-center">
                                    <div class="col-xl-4 col-lg-4 col-md-4 mb-4 mb-md-0 border-right border-secondary" style="border-color: rgba(255,255,255,0.1) !important;">
                                        <h1 class="display-4 font-weight-bold text-white mb-2">10+</h1>
                                        <h5 class="text-light" style="opacity: 0.8;">Years of Legacy</h5>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 mb-4 mb-md-0 border-right border-secondary" style="border-color: rgba(255,255,255,0.1) !important;">
                                        <h1 class="display-4 font-weight-bold text-white mb-2">500K+</h1>
                                        <h5 class="text-light" style="opacity: 0.8;">Happy Customers</h5>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4">
                                        <h1 class="display-4 font-weight-bold text-white mb-2">50+</h1>
                                        <h5 class="text-light" style="opacity: 0.8;">Artisan Varieties</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mx-5 mb-5">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center">
                        <h1>Our Categories</h1>
                    </div>
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="owl-carousel owl-theme">
                            <?php
                            require_once('config.php');
                            $select = "SELECT * FROM chocotales_category";
                            $query = mysqli_query($conn, $select);
                            while ($res = mysqli_fetch_assoc($query)) {
                            ?>
                            <div class="item">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h3 class="card-title"><?php echo $res['category_name'];?></h3>
                                        <a href="shop.php?category=<?php echo $res['category_id'];?>"><img class="card-img" src="uploads/<?php echo $res['category_image'];?>"></a>
                                    </div>
                                    
                                </div>
                            </div>
                            <?php
                            }
                            ?>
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
    <script type="text/javascript" src="js/owl.carousel.min.js"></script>
    <script>
        $(document).ready(function(){
            $('.owl-carousel').owlCarousel({
                loop: true, 
                margin: 10, 
                dots: 0, 
                autoplay: 4000, 
                autoplayHoverPause: true, 
                nav: true,
                navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],
                responsive:{
                    0:{items:1}, 600:{items:2}, 1000:{items:4}
                }
            })
        });
    </script>
</body>
 
</html>
