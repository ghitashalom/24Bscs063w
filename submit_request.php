<?php
// submit_request.php
session_start();
require_once 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
    $issue_type = $_POST['issue_type'];
    $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);
    
    // Validate inputs
    $errors = [];
    
    if (empty($name)) $errors[] = "Name is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    if (empty($issue_type)) $errors[] = "Issue type is required";
    if (empty($message)) $errors[] = "Message is required";
    
    if (empty($errors)) {
        // Insert into database
        $sql = "INSERT INTO advice_requests (name, email, phone, issue_type, message) 
                VALUES (:name, :email, :phone, :issue_type, :message)";
        
        $stmt = $pdo->prepare($sql);
        
        try {
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':phone' => $phone,
                ':issue_type' => $issue_type,
                ':message' => $message
            ]);
            
            // Send email notification (optional)
            $to = "admin@lazzoadvisers.com";
            $subject = "New Advice Request - $issue_type";
            $email_message = "New advice request from $name\n";
            $email_message .= "Email: $email\n";
            $email_message .= "Phone: $phone\n";
            $email_message .= "Issue: $issue_type\n\n";
            $email_message .= "Message:\n$message";
            
            mail($to, $subject, $email_message);
            
            $_SESSION['success_message'] = "Your request has been submitted successfully. We'll contact you soon!";
            header("Location: index.php#advice-form");
            exit();
            
        } catch(PDOException $e) {
            $_SESSION['error_message'] = "Something went wrong. Please try again.";
            header("Location: index.php#advice-form");
            exit();
        }
    } else {
        $_SESSION['errors'] = $errors;
        header("Location: index.php#advice-form");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>