<?php
include 'db_connect.php';

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

if (empty($name) || empty($email) || empty($message)) {
    echo "Please fill in all fields.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email format.";
} else {
    // Insert into database
    $sql = "INSERT INTO messages (sender_name, sender_email, message_text) VALUES ('$name', '$email', '$message')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Thank you, " . $name . ". Your message has been sent and saved to the database successfully!";
    } else {
        echo "Error saving message: " . $conn->error;
    }
}

$conn->close();
?>
<br><br>
<a href="index.php">Go Back</a>
