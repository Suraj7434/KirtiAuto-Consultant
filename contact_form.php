<?php
include 'config.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Insert into the database
    $stmt = $conn->prepare("INSERT INTO contact_form_submissions (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);
    if ($stmt->execute()) {
        // Send email to info@kirtiautoconsultant.in and kirtiauto2424@gmail.com
        
        $to = "info@kirtiautoconsultant.in, kirtiauto2424@gmail.com"; // Multiple recipients
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8" . "\r\n";
        $headers .= "From: $email" . "\r\n";
        
        $email_subject = "New Contact Form Submission: $subject";
        $email_body = "
        <html>
        <head>
            <title>$subject</title>
        </head>
        <body>
            <h2>You have a new message from $name ($email)</h2>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Message:</strong> $message</p>
        </body>
        </html>
        ";

        if (mail($to, $email_subject, $email_body, $headers)) {
            echo "Thank you for contacting us. We will get back to you shortly.";
        } else {
            echo "Sorry, there was an issue sending your message. Please try again later.";
        }
    } else {
        echo "Sorry, there was an issue with the form submission. Please try again.";
    }

    $stmt->close();
}

$conn->close();
?>
