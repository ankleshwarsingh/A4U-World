<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

?>
<?php include '../Database/db_connection.php';

?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>A4U World - Dashboard</title>
    <!-- Links -->
    <?php include '../Includes/head_links.php' ?>
</head>

<body style="background-color: #051f20;">

    <div class="container-fluid" id='main-content'>

        <div class="row">
            <?php include 'header.php'; ?>
            <div class="col-lg-10 ms-auto p-4 overflow-hidden">

                <?php

                if (isset($_GET['a4u_dashboard'])) {
                    include('a4u_dashboard.php');
                }
                if (isset($_GET['new_admin'])) {
                    include('new_admin.php');
                }

                if (isset($_GET['all_new_queries'])) {
                    include('all_new_queries.php');
                }

                if (isset($_GET['all_queries'])) {
                    include('all_queries.php');
                }
                if (isset($_GET['new_brands'])) {
                    include('new_brands.php');
                }

                if (isset($_GET['brand_data'])) {
                    include('brand_form.php');
                }

                if (isset($_GET['new_influencers'])) {
                    include('new_influencer.php');
                }
                if (isset($_GET['influencer_data'])) {
                    include('influencer_form.php');
                }

                if (isset($_GET['all_admins'])) {
                    include('all_admins.php');
                }

                ?>
            </div>
        </div>

    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
</body>

</html>