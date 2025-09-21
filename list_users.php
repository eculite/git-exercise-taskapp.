<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "task_app";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT email FROM users ORDER BY email ASC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<ol>";
    while ($row = $result->fetch_assoc()) {
        echo "<li>" . htmlspecialchars($row['email']) . "</li>";
    }
    echo "</ol>";
} else {
    echo "No users found.";
}

$conn->close();
?>