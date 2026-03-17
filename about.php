<?php
// about.php
session_start();
require_once 'dbconnect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Lazzo Advisers</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <section class="about-page" style="padding: 120px 0 60px;">
        <div class="container">
            <h1 style="text-align: center; margin-bottom: 2rem;">About Lazzo Advisers</h1>
            
            <div class="about-content" style="max-width: 800px; margin: 0 auto;">
                <p style="margin-bottom: 1.5rem;">Welcome to Lazzo Advisers, your trusted partner in navigating the complexities of love, relationships, and marriage. Founded in 2024, we've helped hundreds of individuals and couples find clarity and happiness in their personal lives.</p>
                
                <h2 style="margin: 2rem 0 1rem;">Our Mission</h2>
                <p style="margin-bottom: 1.5rem;">To provide compassionate, professional guidance to those seeking advice on matters of the heart. We believe that every relationship deserves the chance to thrive, and we're here to help make that happen.</p>
                
                <h2 style="margin: 2rem 0 1rem;">Our Approach</h2>
                <p style="margin-bottom: 1.5rem;">We combine traditional wisdom with modern relationship psychology to offer practical, actionable advice. Our team of experienced advisers understands the nuances of human relationships and provides personalized guidance for each unique situation.</p>
                
                <div class="values" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin: 3rem 0;">
                    <div style="text-align: center;">
                        <i class="fas fa-heart" style="font-size: 2rem; color: #667eea; margin-bottom: 1rem;"></i>
                        <h3>Confidentiality</h3>
                        <p>Your privacy is our priority</p>
                    </div>
                    <div style="text-align: center;">
                        <i class="fas fa-hand-holding-heart" style="font-size: 2rem; color: #667eea; margin-bottom: 1rem;"></i>
                        <h3>Compassion</h3>
                        <p>Understanding without judgment</p>
                    </div>
                    <div style="text-align: center;">
                        <i class="fas fa-check-circle" style="font-size: 2rem; color: #667eea; margin-bottom: 1rem;"></i>
                        <h3>Expertise</h3>
                        <p>Qualified and experienced advisers</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
    <script src="java.js"></script>
</body>
</html>