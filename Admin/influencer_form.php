<?php
// Include database connection
include '../Database/db_connection.php';

// Fetch all entries from the influencer_form table
$query = "SELECT * FROM influencer_form where status='read' ORDER BY created_at DESC"; // Adjust column name as needed
$result = $conn->query($query);

// Check if there are any records
echo '<h2 class="text-light mb-4">All Influencer Form Submissions</h2>';
if ($result->num_rows > 0) {
    echo '<div class="table-responsive">';  // Added responsive wrapper
    echo '<table class="table table-bordered table-hover">';
    echo '<thead class="table-dark">';
    echo '<tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>YouTube</th>
            <th>YouTube Subscribers</th>
            <th>Instagram</th>
            <th>Instagram Followers</th>
            <th>Facebook</th>
            <th>Facebook Followers</th>
            <th>Genre</th>
            <th>Message</th>
            <th>Submitted At</th>
          </tr>';
    echo '</thead>';
    echo '<tbody>';

    // Loop through and display records
    while ($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['id']) . '</td>';
        echo '<td>' . htmlspecialchars($row['name']) . '</td>';
        echo '<td>' . htmlspecialchars($row['email']) . '</td>';
        echo '<td>' . htmlspecialchars($row['phone']) . '</td>';
        echo '<td>' . htmlspecialchars($row['youtube']) . '</td>';
        echo '<td>' . htmlspecialchars($row['subscribers']) . '</td>';
        echo '<td>' . htmlspecialchars($row['instagram']) . '</td>';
        echo '<td>' . htmlspecialchars($row['insta_followers']) . '</td>';
        echo '<td>' . htmlspecialchars($row['facebook']) . '</td>';
        echo '<td>' . htmlspecialchars($row['fb_followers']) . '</td>';
        echo '<td>' . htmlspecialchars($row['genre']) . '</td>';
        echo '<td>' . htmlspecialchars($row['message']) . '</td>';
        echo '<td>' . htmlspecialchars($row['created_at']) . '</td>';
        echo '<td>';
        if ($row['status'] == 'unread') {
            echo '<a href="influencer_mark_as_read.php?id=' . $row['id'] . '" class="btn btn-success btn-sm">Mark as Read</a>';
        } else {
            echo '<a href="influencer_mark_as_read.php?id=' . $row['id'] . '" class="btn btn-secondary btn-sm">Mark as Unread</a>';
        }
        echo '</td>';
        echo '</tr>';
    }

    echo '</tbody>';
    echo '</table>';
    echo '</div>';  // End of responsive wrapper
} else {
    // If no records are found
    echo '<div class="alert alert-warning text-center" role="alert">No submissions found.</div>';
}

// Close the database connection
$conn->close();
