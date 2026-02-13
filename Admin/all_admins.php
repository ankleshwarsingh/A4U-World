<?php
include '../Database/db_connection.php';

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php'); // Redirect to login if not logged in
    exit();
}

// Fetch all admins from the database
$query = "SELECT * FROM admin_login";
$result = mysqli_query($conn, $query);

// Check if query was successful
if (!$result) {
    echo "Error fetching data: " . mysqli_error($conn);
    exit();
}

?>

<!-- All Admins Table -->
<div class="container mt-3">
    <h2 class="text-light mb-4">All Admins</h2>
    <?php
    echo '<table class="table table-bordered table-hover">';
    echo '<thead class="table-dark">';
    ?>
    <tr>
        <th>Sr. No</th>
        <th>Username</th>
        <th>Actions</th>
    </tr>
    <?php
    echo '</thead>';
    echo '<tbody>';
        // Display the results
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['sr_no'] . "</td>";
                echo "<td>" . $row['username'] . "</td>";
                echo "<td>
                              
                              <a href='delete_admin.php?id=" . $row['sr_no'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete?\")'>Delete</a>
                          </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3' class='text-center'>No admins found</td></tr>";
        }
        ?>
    </tbody>
    </table>
</div>

<?php
// Close the database connection
mysqli_close($conn);
?>