<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Start the session only if it hasn't been started
}
// Check if the session variable is set
if (!isset($_SESSION['username'])) {
    // If the session variable is not set, redirect to the login page
    header("Location: index.php"); // Change to your login page path
    exit();
}

// Continue with the rest of your admin page logic
?>

<div class="container-fluid text-light p-3 d-flex align-items-center justify-content-between sticky-top"
    style='background-color:#051f20; border-bottom:2px solid white;'>
    <h3 class='mb-0 h-font'><a class="text-light text-decoration-none" href="dashboard.php?a4u_dashboard">A4U World</a></h3>
    <a class='text-decoration-none btn btn-sm btn-light' href="logout.php">Logout</a>
</div>
<div class="col-lg-2 border-top border-3 border-secondary" id='dashboard-menu' style='background-color:#051f20; border-right:2px solid white;'>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid flex-lg-column align-items-stretch">
            <h4 class='mt-2 text-white'><a class="text-light text-decoration-none" href="dashboard.php?a4u_dashboard">Admin Panel</a></h4>
            <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#AdminDropdown" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse flex-column mt-2 align-items-stretch" id="AdminDropdown">
                <ul style="text-transform:uppercase;" class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="dashboard.php?all_new_queries">New Queries</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="dashboard.php?all_queries">All Queries</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="dashboard.php?new_brands">New Brands</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="dashboard.php?brand_data">All Brands</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="dashboard.php?new_influencers">New Influencer</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="dashboard.php?influencer_data">All Influencer</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="dashboard.php?new_admin">Add New Admin</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="dashboard.php?all_admins">All Admins</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>