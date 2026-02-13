<?php
// Include database connection
include '../Database/db_connection.php';

// Check if ID is provided in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch the current status of the query
    $query = "SELECT status FROM influencer_form WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($current_status);
    $stmt->fetch();

    // If the status is "unread", change it to "read", and vice versa
    if ($current_status == 'unread') {
        $new_status = 'read';
    } else {
        $new_status = 'unread';
    }

    // Update the status in the database
    $update_query = "UPDATE influencer_form SET status = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("si", $new_status, $id);

    if ($update_stmt->execute()) {
        // Redirect back to the previous page after updating the status
        header('Location: dashboard.php?new_influencers'); // Replace with the correct page URL
        exit;
    } else {
        echo 'Error updating record: ' . $conn->error;
    }
} else {
    echo 'No ID provided.';
}

// Close database connection
$conn->close();
?>
