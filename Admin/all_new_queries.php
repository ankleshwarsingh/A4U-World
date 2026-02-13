<?php
// Include database connection
include '../Database/db_connection.php';

// Fetch all entries from the contact_form table
// Fetch all entries from the contact_form table where status is 'unread'
$query = "SELECT * FROM contact_form WHERE status = 'unread' ORDER BY created_at DESC";
$result = $conn->query($query);


// Check if there are any records
echo '<h2 class="text-light mb-4">All New Queries</h2>';
if ($result->num_rows > 0) {
    echo '<div class="table-responsive">';  // Add table-responsive class for responsiveness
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
            <th>Actions</th>
          </tr>';
    echo '</thead>';
    echo '<tbody>';

    // Loop through each record and display it in a table row
    while ($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['id']) . '</td>';
        echo '<td>' . htmlspecialchars($row['first_name']) . '</td>';
        echo '<td>' . htmlspecialchars($row['last_name']) . '</td>';
        echo '<td>' . htmlspecialchars($row['phone_number']) . '</td>';
        echo '<td>' . htmlspecialchars($row['email']) . '</td>';
        echo '<td>' . htmlspecialchars($row['budget']) . '</td>';
        echo '<td>' . htmlspecialchars($row['company_name']) . '</td>';
        echo '<td>' . htmlspecialchars($row['message']) . '</td>';
        echo '<td>' . htmlspecialchars($row['created_at']) . '</td>';
        // Add "Mark as Read" button
        echo '<td>';
        if ($row['status'] == 'unread') {
            echo '<a href="mark_as_read.php?id=' . $row['id'] . '" class="btn btn-success btn-sm">Mark as Read</a>';
        } else {
            echo '<a href="mark_as_read.php?id=' . $row['id'] . '" class="btn btn-secondary btn-sm">Mark as Unread</a>';
        }
        echo '</td>';


        echo '</tr>';
    }

    echo '</tbody>';
    echo '</table>';
    echo '</div>';  // Close table-responsive div
} else {
    // If no records found
    echo '<div class="alert alert-warning text-center" role="alert">No queries found.</div>';
}

// Close database connection
$conn->close();
