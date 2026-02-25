<?php
$conn = new mysqli("localhost", "root", "", "portfolio1_db");

if ($conn->connect_error) {
    die("Connection failed");
}

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO contacts (name, email, message) 
        VALUES ('$name', '$email', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "Message stored successfully!";
} else {
    echo "Error";
}

$conn->close();
?>