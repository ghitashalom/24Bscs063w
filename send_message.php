<?php
// send_message.php
session_start();
require_once 'dbconnect.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $subject = htmlspecialchars(trim($_POST['subject'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    // Validate required fields
    if (empty($name) || empty($email) || empty($message)) {
        $_SESSION['error'] = 'Please fill in all required fields.';
        header('Location: contactus.php');
        exit;
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Please enter a valid email address.';
        header('Location: contactus.php');
        exit;
    }

    try {
        // Insert message into database
        $sql = "INSERT INTO messages (name, email, subject, message, created_at) 
                VALUES (:name, :email, :subject, :message, NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':subject' => $subject,
            ':message' => $message
        ]);

        // Send email notification (optional - uncomment if mail() is configured)
        // $to = 'support@lazzoadvisers.com';
        // $headers = "From: $email\r\nReply-To: $email";
        // mail($to, "New Message from $name: $subject", $message, $headers);

        $_SESSION['success'] = 'Thank you! Your message has been sent successfully. We will get back to you soon.';
        header('Location: contactus.php');
        exit;

    } catch (PDOException $e) {
        $_SESSION['error'] = 'An error occurred while sending your message. Please try again.';
        header('Location: contactus.php');
        exit;
    }
} else {
    // If accessed directly without form submission, redirect to contact page
    header('Location: contactus.php');
    exit;
}
?>
