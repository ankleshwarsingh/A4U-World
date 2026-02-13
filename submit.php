<?php
include 'Database/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $youtube = htmlspecialchars($_POST['youtube']);
    $subscribers = htmlspecialchars($_POST['subscribers']);
    $instagram = htmlspecialchars($_POST['instagram']);
    $insta_followers = htmlspecialchars($_POST['insta-followers']);
    $facebook = htmlspecialchars($_POST['facebook']);
    $fb_followers = htmlspecialchars($_POST['fb-followers']);
    $genre = htmlspecialchars($_POST['genre']);
    $message = htmlspecialchars($_POST['message']);

    if (empty($name) || empty($email) || empty($phone) || empty($message)) {
        echo "All fields are required.";
        exit;
    }

    $sql = "INSERT INTO influencer_form (name, email, phone, youtube, subscribers, instagram, insta_followers, facebook, fb_followers, genre, message) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssssiiisisi", $name, $email, $phone, $youtube, $subscribers, $instagram, $insta_followers, $facebook, $fb_followers, $genre, $message);

        if ($stmt->execute()) {
            // Redirect to index.php after successful submission
            header("Location: index.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error preparing the query: " . $conn->error;
    }
}

$conn->close();
?>
