<?php
// Database connection
$servername = "localhost";
$username = "root"; // update if different
$password = "";     // update if different
$dbname = "task_app"; // use your DB name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format!";
    } else {
        // Insert into DB
        $stmt = $conn->prepare("INSERT INTO users (email) VALUES (?)");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->close();

        // Send welcome email
        $subject = "Welcome to Task App!";
        $message = "Hello " . $email . ",\n\nWelcome to our application! We're glad to have you.";
        $headers = "From: noreply@taskapp.com";

        if (mail($email, $subject, $message, $headers)) {
            echo "Welcome email sent successfully!";
        } else {
            echo "Error sending welcome email.";
        }
    }
}
?>