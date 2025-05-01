<?php
// Database credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "glamorous_beauty";



// Create database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for DB connection error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Capture form data
$name = $_POST['name'];
$number = $_POST['number'];
$email = $_POST['email'];
$date = $_POST['date'];
$time = $_POST['time'];
$service = $_POST['select'];
$message = $_POST['message'];

// Insert query
$sql = "INSERT INTO appointments (name, number, email, date, time, service, message)
        VALUES ('$name', '$number', '$email', '$date', '$time', '$service', '$message')";

// Run query and check result
if ($conn->query($sql) === TRUE) {
    echo "<script>
            alert('Appointment Booked Successfully!');
            window.location.href='contact.html';
          </script>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close DB connection
$conn->close();
?>
