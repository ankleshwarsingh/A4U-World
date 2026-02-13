<?php
// Include database connection
include 'Database/db_connection.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $firstName = htmlspecialchars($_POST['firstName']);
    $lastName = htmlspecialchars($_POST['lastName']);
    $phoneNumber = htmlspecialchars($_POST['phoneNumber']);
    $email = htmlspecialchars($_POST['email']);
    $budget = htmlspecialchars($_POST['budget']);
    $companyName = htmlspecialchars($_POST['companyName']);
    $message = htmlspecialchars($_POST['message']);

    // Validation (basic)
    if (empty($firstName) || empty($lastName) || empty($phoneNumber) || empty($email) || empty($budget) || empty($companyName) || empty($message)) {
        echo "All fields are required!";
        exit;
    }

    // SQL Query to insert data
    $sql = "INSERT INTO contact_form (first_name, last_name, phone_number, email, budget, company_name, message) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    // Prepare and execute the query
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssssss", $firstName, $lastName, $phoneNumber, $email, $budget, $companyName, $message);

        if ($stmt->execute()) {
            echo "Form submitted successfully!";
            // Redirect to thank you page or another page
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

// Close database connection
$conn->close();
?>
