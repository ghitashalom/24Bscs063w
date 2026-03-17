<?php
// contactus.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Lazzo Advisers</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <section class="contact-page" style="padding: 120px 0 60px;">
        <div class="container">
            <h1 style="text-align: center; margin-bottom: 3rem;">Contact Us</h1>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 5px; margin-bottom: 2rem; text-align: center;">
                    <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; ?>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 5px; margin-bottom: 2rem; text-align: center;">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
                <div>
                    <h2 style="margin-bottom: 1.5rem;">Get in Touch</h2>
                    <p style="margin-bottom: 2rem;">Have questions? We're here to help. Reach out to us through any of the following methods.</p>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <i class="fas fa-map-marker-alt" style="color: #667eea; margin-right: 1rem;"></i>
                        <span>123 Relationship Street, Love City, LC 12345</span>
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <i class="fas fa-phone" style="color: #667eea; margin-right: 1rem;"></i>
                        <span>+1 234 567 890</span>
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <i class="fas fa-envelope" style="color: #667eea; margin-right: 1rem;"></i>
                        <span>support@lazzoadvisers.com</span>
                    </div>
                    
                    <div style="margin-top: 2rem;">
                        <h3>Office Hours</h3>
                        <p>Monday - Friday: 9:00 AM - 6:00 PM</p>
                        <p>Saturday: 10:00 AM - 4:00 PM</p>
                        <p>Sunday: Closed</p>
                    </div>
                </div>
                
                <div>
                    <form action="send_message.php" method="POST" style="background: #f9f9f9; padding: 2rem; border-radius: 10px;">
                        <div style="margin-bottom: 1rem;">
                            <label for="name" style="display: block; margin-bottom: 0.5rem;">Name *</label>
                            <input type="text" id="name" name="name" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px;">
                        </div>
                        
                        <div style="margin-bottom: 1rem;">
                            <label for="email" style="display: block; margin-bottom: 0.5rem;">Email *</label>
                            <input type="email" id="email" name="email" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px;">
                        </div>
                        
                        <div style="margin-bottom: 1rem;">
                            <label for="subject" style="display: block; margin-bottom: 0.5rem;">Subject</label>
                            <input type="text" id="subject" name="subject" style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px;">
                        </div>
                        
                        <div style="margin-bottom: 1rem;">
                            <label for="message" style="display: block; margin-bottom: 0.5rem;">Message *</label>
                            <textarea id="message" name="message" rows="5" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px;"></textarea>
                        </div>
                        
                        <button type="submit" style="width: 100%; padding: 1rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 5px; font-size: 1.1rem; cursor: pointer;">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
    <script src="java.js"></script>
</body>
</html>