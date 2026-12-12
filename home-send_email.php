<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect the form data
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $note = htmlspecialchars($_POST['note']);
    
    // Define the recipient email address
    $to = "dk@eepl.co";  // The email where you want to receive the form submissions

    // Define the subject
    $subject = "New Quote Request from: $name";

    // Define the email message body
    $message = "
    <html>
    <head>
        <title>$subject</title>
    </head>
    <body>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Message:</strong> $note</p>
    </body>
    </html>
    ";

    // Set the email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8" . "\r\n";
    $headers .= "From: $email" . "\r\n";
    $headers .= "Reply-To: $email" . "\r\n";
    
    // Send the email
    if (mail($to, $subject, $message, $headers)) {
        // Email sent successfully, display alert and redirect
        echo "<script>
                alert('Thank you for contacting us. We will get back to you soon.');
                window.location.href = 'index.php';
              </script>";
    } else {
        // Error occurred while sending the email, display alert and redirect
        echo "<script>
                alert('Error occurred while sending email. Please try again later.');
                window.location.href = 'index.php';
              </script>";
    }
    exit(); // Ensure that the script stops executing after redirect
}
?>
