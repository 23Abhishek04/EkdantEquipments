<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $note = $_POST['note'];

    // Recipient email address
    $to = "dk@eepl.co";
    // $to = "guptasapna2517@gmail.com";
    $email_subject = "New Contact Form Submission: " . $subject;
    
    // Message content
    $email_message = "
    Name: $name\n
    Email: $email\n
    Phone: $phone\n
    Subject: $subject\n
    Case Description: $note
    ";
    
    // Email headers
    $headers = "From: $email\n";
    $headers .= "Reply-To: $email\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8";
    
    // Send the email
    if (mail($to, $email_subject, $email_message, $headers)) {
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
