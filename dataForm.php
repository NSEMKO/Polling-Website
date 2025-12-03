<?php
// -----------------------
// PHP: Connect to Database
// -----------------------
$servername = "localhost";
$username = "root"; // default XAMPP MySQL username
$password = "";     // default XAMPP MySQL password is empty
$dbname = "dataForm";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// -----------------------
// PHP: Handle Form Submission
// -----------------------
$successMessage = "";
$errorMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    $stmt = $conn->prepare("INSERT INTO user_inquiries (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        $successMessage = "Form submitted successfully!";
    } else {
        $errorMessage = "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Form</title>
    <style>
        .error { color: red; }
        .success { color: green; }
        label { display: block; margin-top: 10px; }
        input, textarea { width: 300px; padding: 5px; margin-top: 5px; }
        button { margin-top: 10px; padding: 10px 20px; }
    </style>
</head>
<body>
    <h1>Contact Us</h1>

    <?php if ($successMessage) echo "<p class='success'>$successMessage</p>"; ?>
    <?php if ($errorMessage) echo "<p class='error'>$errorMessage</p>"; ?>

    <form id="contactForm" method="POST" action="dataForm.php">
        <label for="name">Full Name:</label>
        <input type="text" id="name" name="name" required>
        <span class="error" id="nameError"></span>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
        <span class="error" id="emailError"></span>

        <label for="message">Message:</label>
        <textarea id="message" name="message" required></textarea>
        <span class="error" id="messageError"></span>

        <button type="submit">Submit</button>
    </form>

    <script>
        // JavaScript form validation
        const contactForm = document.getElementById('contactForm');

        contactForm.addEventListener('submit', (e) => {
            let valid = true;
            document.querySelectorAll('.error').forEach(el => el.textContent = '');

            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const messageInput = document.getElementById('message');

            if (nameInput.value.trim().length < 2) {
                document.getElementById('nameError').textContent = 'Please enter your full name.';
                valid = false;
            }

            const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,}$/;
            if (!emailPattern.test(emailInput.value.trim())) {
                document.getElementById('emailError').textContent = 'Please enter a valid email.';
                valid = false;
            }

            if (messageInput.value.trim().length < 10) {
                document.getElementById('messageError').textContent = 'Message must be at least 10 characters.';
                valid = false;
            }

            if (!valid) e.preventDefault();
        });
    </script>
</body>
</html>
