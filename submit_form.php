<?php
include 'Database/db_connection.php';  // Include the database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $phoneNumber = $_POST['phoneNumber'];
    $email = $_POST['email'];
    $budget = $_POST['budget'];
    $companyName = $_POST['companyName'];
    $message = $_POST['message'];

    // Validate input
    if (!empty($firstName) && !empty($lastName) && !empty($phoneNumber) && !empty($email) && !empty($budget) && !empty($companyName) && !empty($message)) {
        
        // Prepare the SQL query to insert data into the brand_queries table
        $sql = "INSERT INTO brand_queries (firstName, lastName, phoneNumber, email, budget, companyName, message) 
                VALUES ('$firstName', '$lastName', '$phoneNumber', '$email', '$budget', '$companyName', '$message')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Thank You We Will Contact You Soon'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
        
    } else {
        echo "<script>alert('Please fill all the fields.');</script>";
    }
}

$conn->close();  // Close the database connection
?>
