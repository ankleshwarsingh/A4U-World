<?php
session_start();
include '../Database/db_connection.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Fetch the admin details from the database
    $query = "SELECT * FROM admin_login WHERE username='$username' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Verify entered password with the stored hashed password
        if (password_verify($password, $row['password'])) {
            // Password is correct
            $_SESSION['sr_no'] = $row['sr_no'];
            $_SESSION['username'] = $row['username'];

            // Redirect to the dashboard
            header("Location: dashboard.php?all_queries");
            exit();
        } else {
            // Incorrect password
            echo "<script>alert('Incorrect Password.');</script>";
        }
    } else {
        // Admin not found
        echo "<script>alert('Admin does not exist.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login Panel</title>
    <?php include '../Includes/head_links.php'; ?>
    <style>
        .login-form {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 400px;
        }
    </style>
</head>

<body class='bg-light'>
    <div class="login-form bg-white overflow-hidden shadow rounded">
        <form action="" method='POST'>
            <h4 class='text-white text-center py-3' style='background-color:#051f20;'>Admin Login Panel</h4>
            <div class="p-4">
                <div class="mb-3">
                    <input name='username' type="text" required class="form-control shadow-none text-center" placeholder='Admin Name'>
                </div>
                <div class="mb-4">
                    <input name='password' type="password" required class="form-control shadow-none text-center" placeholder='Password'>
                </div>
                <div class="d-flex align-items-center justify-content-center">
                    <button type='submit' name='login' class="btn text-white" style='background-color:#051f20;'>Login</button>
                </div>
            </div>
        </form>
    </div>
</body>

</html>