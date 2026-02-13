<?php
// Include database connection
include '../Database/db_connection.php';

// Initialize error and success messages
$error_message = '';
$success_message = '';
$show_modal = false; // Variable to trigger modal

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and sanitize it
    $username = isset($_POST['username']) ? mysqli_real_escape_string($conn, $_POST['username']) : '';
    $password = isset($_POST['password']) ? mysqli_real_escape_string($conn, $_POST['password']) : '';

    // Validate if username and password are not empty
    if (empty($username) || empty($password)) {
        $error_message = "Username and Password are required.";
    } else {
        // Check if the username already exists
        $check_query = "SELECT * FROM admin_login WHERE username = '$username'";
        $check_result = $conn->query($check_query);

        if ($check_result->num_rows > 0) {
            // If the username already exists
            $error_message = "Username already taken. Please choose another username.";
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Insert the new admin into the database
            $insert_query = "INSERT INTO admin_login (username, password) VALUES ('$username', '$hashed_password')";

            if ($conn->query($insert_query) === TRUE) {
                // Set flag to trigger modal on success
                $show_modal = true;
                // Redirect to the dashboard after a short delay to show the modal
                header("Location: dashboard.php?new_admin");
                exit; // Don't forget to call exit after header redirect to stop further script execution
            } else {
                // If there is an error with the query
                $error_message = "Error: " . $conn->error;
            }
        }
    }
}

// Close the database connection
$conn->close();
?>
    <div class="container mt-3">
        <h2 class="text-light text-center pb-4">Add New Admin</h2>

        <!-- Display success or error message -->
        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <?php if ($error_message): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="row d-flex justify-content-center">
            <div class="col-md-6 col-12">
                <form action="" method="POST" id="addAdminForm">
                    <div class="form-group mb-4">
                        <input type="text" class="form-control form-control-lg" id="username" name="username" placeholder="Enter username" required>
                    </div>
                    <div class="form-group mb-4">
                        <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="Enter password" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Add Admin</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal to show on successful admin addition -->
    <?php if ($show_modal): ?>
        <div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="successModalLabel">Success</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        New admin has been added successfully.
                    </div>
                    <div class="modal-footer">
                        <a href="dashboard.php?new_admin" class="btn btn-primary">Go to Dashboard</a>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <script>
        // Show the success modal if the flag is set
        <?php if ($show_modal): ?>
            $(document).ready(function() {
                $('#successModal').modal('show');
            });
        <?php endif; ?>
    </script>
