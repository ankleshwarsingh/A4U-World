<?php
// Include the database connection file
include '../Database/db_connection.php';

// Fetch all entries from the brand_queries table
$query = "SELECT * FROM brand_queries where status='read' ORDER BY submission_date DESC"; // Adjust column name as needed
$result = $conn->query($query);

// Check if there are any records
echo '<h2 class="text-light mb-4">All Brand Form Submissions</h2>';
if ($result->num_rows > 0) {
    echo '<table class="table table-bordered table-hover">';
    echo '<thead class="table-dark">';
    echo '<tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Phone Number</th>
            <th>Email</th>
            <th>Budget</th>
            <th>Company Name</th>
            <th>Message</th>
            <th>Submitted At</th>
            <th>Status</th>  <!-- Added Status column -->
          </tr>';
    echo '</thead>';
    echo '<tbody>';

    // Loop through and display records
    while ($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['id']) . '</td>';
        echo '<td>' . htmlspecialchars($row['firstName']) . '</td>';
        echo '<td>' . htmlspecialchars($row['lastName']) . '</td>';
        echo '<td>' . htmlspecialchars($row['phoneNumber']) . '</td>';
        echo '<td>' . htmlspecialchars($row['email']) . '</td>';
        echo '<td>' . htmlspecialchars($row['budget']) . '</td>';
        echo '<td>' . htmlspecialchars($row['companyName']) . '</td>';
        echo '<td>' . htmlspecialchars($row['message']) . '</td>';
        echo '<td>' . htmlspecialchars($row['submission_date']) . '</td>';

        echo '<td>';
        if ($row['status'] == 'unread') {
            echo '<a href="brand_mark_as_read.php?id=' . $row['id'] . '" class="btn btn-success btn-sm">Mark as Read</a>';
        } else {
            echo '<a href="brand_mark_as_read.php?id=' . $row['id'] . '" class="btn btn-secondary btn-sm">Mark as Unread</a>';
        }
        echo '</td>';

        echo '</tr>';
    }

    echo '</tbody>';
    echo '</table>';
} else {
    // If no records are found
    echo '<div class="alert alert-warning text-center" role="alert">No data found.</div>';
}

// Close the database connection
$conn->close();
