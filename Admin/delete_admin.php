<?php
session_start();
include '../Database/db_connection.php';

// Check if the user is logged in (optional)
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Check if the ID parameter is passed
if (!isset($_GET['id'])) {
    header('Location: all_admin.php');
    exit();
}

// Get the admin ID from URL
$sr_no = $_GET['id'];

// Fetch the admin details from the database
$query = "SELECT * FROM admin_login WHERE sr_no = '$sr_no' LIMIT 1";
$result = mysqli_query($conn, $query);

// Check if the admin exists
if (mysqli_num_rows($result) == 0) {
    echo "Admin not found.";
    exit();
}

$row = mysqli_fetch_assoc($result);
$username = $row['username'];

// Handle deletion
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Delete the admin from the database
    $delete_query = "DELETE FROM admin_login WHERE sr_no = '$sr_no'";

    if (mysqli_query($conn, $delete_query)) {
        header("Location: dashboard.php?all_admins"); // Redirect to all admins page
        exit();
    } else {
        echo "Error deleting admin: " . mysqli_error($conn);
    }
}

// Close the database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Admin</title>
    <?php include '../Includes/head_links.php'; ?>
</head>

<body class='bg-light'>
    <div class="container mt-5">
        <h2>Delete Admin</h2>
        <p>Are you sure you want to delete the admin <strong><?php echo $username; ?></strong>?</p>
        <form action="" method="POST">
            <button type="submit" class="btn btn-danger">Delete Admin</button>
            <a href="all_admin.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</body>

</html>
