<?php
$conn = new mysqli("localhost", "root", "", "portfolio1_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contacts (name, email, message)
            VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Message Sent Successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<head>
<link rel="stylesheet"href="style.css">
</head>
<body>
    <div class="container">

        <h1>Safa Shariff</h1>
        <h2>BCA Student | Aspiring Web Developer</h2>

        <h3>About me</h3>
        <p>I am a passionate BCA student interested in web development and learning full-stack technologies.</p>

        <h3>Skills</h3>
        <ul>
            <li>HTML</li>
            <li>CSS</li>
            <li>Basic Python</li>
            <li>Database (MySQL)</li>
        </ul>

        <h3>Contact me</h3>
        <form method = "POST" action="">
           <input type="text" name="name" placeholder="Your name" required>
<input type="email" name="email" placeholder="Your email" required>
<textarea name="message" placeholder="Your message" required></textarea>
<button type="submit">Send message</button>
        </form>
<h2>Submitted Messages</h2>

<?php
$result = $conn->query("SELECT * FROM messages");

while ($row = $result->fetch_assoc()) {
    echo "<div style='border:1px solid #ccc; padding:10px; margin:10px 0;'>";
    echo "<strong>Name:</strong> " . $row['name'] . "<br>";
    echo "<strong>Email:</strong> " . $row['email'] . "<br>";
    echo "<strong>Message:</strong> " . $row['message'];
    echo "</div>";
}
?>
    </div>
</body>
         