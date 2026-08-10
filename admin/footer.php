<footer class="footer bg-dark text-white pt-5 pb-3 mt-5" style="background-color: #3d405c !important;">
    <div class="container-fluid px-5">
        <div class="row mb-4">
            <!-- Brand & Info -->
            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-4 mb-xl-0">
                <div class="d-flex align-items-center mb-3">
                    <img src="../uploads/logo4.png" alt="ChocoTales Admin" style="width: 50px; height: 50px;" class="rounded-circle mr-3">
                    <h3 class="text-white mb-0 font-weight-bold">ChocoTales Admin</h3>
                </div>
                <p class="text-light" style="opacity: 0.8; max-width: 400px;">
                    Central management dashboard for ChocoTales store. Oversee orders, manage inventory, and monitor user experiences.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-4 mb-xl-0">
                <h4 class="text-white mb-3">Admin Actions</h4>
                <ul class="list-unstyled footer-links">
                    <li class="mb-2"><a href="dashboard.php" class="text-light">Dashboard</a></li>
                    <li class="mb-2"><a href="view_orders.php" class="text-light">View Orders</a></li>
                    <li class="mb-2"><a href="view_product.php" class="text-light">Manage Products</a></li>
                </ul>
            </div>

            <!-- Support & Logout -->
            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-4 mb-xl-0">
                <h4 class="text-white mb-3">Control Panel</h4>
                <ul class="list-unstyled text-light" style="opacity: 0.8;">
                    <li class="mb-2"><i class="fas fa-lock mr-2 text-primary"></i> <a href="logout.php" class="text-light">Secure Logout</a></li>
                    <li class="mb-2 mt-3 p-3 rounded" style="background-color: rgba(255,255,255,0.05);">
                        <strong>System Status:</strong><br>
                        <i class="fas fa-circle text-success mr-1 mt-1"></i> All systems nominal
                    </li>
                </ul>
            </div>
        </div>
        
        <hr style="border-color: rgba(255,255,255,0.1);">
        
        <div class="row align-items-center pt-2">
            <div class="col-md-6 text-center text-md-left text-light" style="opacity: 0.7;">
                &copy; <?php echo date('Y'); ?> <strong>ChocoTales Secure Admin</strong>. All rights reserved.
            </div>
        </div>
    </div>
</footer>
<style>
.footer {
    position: relative;
    bottom: 0;
    width: 100%;
}
.footer-links a {
    opacity: 0.8;
    transition: all 0.3s ease-in-out;
}
.footer-links a:hover {
    color: #ae6e58 !important;
    opacity: 1;
    text-decoration: none;
    padding-left: 5px;
}
</style>
