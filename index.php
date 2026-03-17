<?php
// index.php
session_start();
require_once 'dbconnect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lazzo Advisers - Love & Marriage Advice</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Find Clarity in Love & Marriage</h1>
                <p>Expert advice for all your relationship concerns. We're here to listen, guide, and support you.</p>
                <a href="#advice-form" class="cta-button">Get Advice Now</a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services">
        <div class="container">
            <h2>How We Can Help You</h2>
            <div class="services-grid">
                <div class="service-card">
                    <i class="fas fa-heart"></i>
                    <h3>Love Problems</h3>
                    <p>Guidance for relationship challenges, trust issues, and emotional connections.</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-ring"></i>
                    <h3>Marriage Advice</h3>
                    <p>Support for married couples facing communication issues or seeking to strengthen their bond.</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-hand-holding-heart"></i>
                    <h3>Relationship Counseling</h3>
                    <p>Professional guidance for dating, commitment, and relationship growth.</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-users"></i>
                    <h3>Family Matters</h3>
                    <p>Advice on family dynamics and building healthy relationships with loved ones.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Advice Request Form -->
    <section id="advice-form" class="advice-form-section">
        <div class="container">
            <h2>Request Advice</h2>
            <p>Fill out the form below, and one of our advisers will get back to you within 24 hours.</p>
            
            <form action="submit_request.php" method="POST" class="advice-form">
                <div class="form-group">
                    <label for="name">Your Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone">
                </div>
                
                <div class="form-group">
                    <label for="issue_type">Issue Type *</label>
                    <select id="issue_type" name="issue_type" required>
                        <option value="">Select an option</option>
                        <option value="love">Love Problems</option>
                        <option value="marriage">Marriage Issues</option>
                        <option value="relationship">Relationship Advice</option>
                        <option value="family">Family Matters</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="message">Your Message *</label>
                    <textarea id="message" name="message" rows="6" required placeholder="Please describe your situation in detail..."></textarea>
                </div>
                
                <button type="submit" class="submit-btn">Submit Request</button>
            </form>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <h2>What Our Clients Say</h2>
            <div class="testimonials-grid">
                <?php
                // Fetch testimonials from database
                $stmt = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC LIMIT 3");
                while($testimonial = $stmt->fetch()) {
                    echo '<div class="testimonial-card">';
                    echo '<div class="rating">';
                    for($i = 0; $i < $testimonial['rating']; $i++) {
                        echo '<i class="fas fa-star"></i>';
                    }
                    echo '</div>';
                    echo '<p>"' . htmlspecialchars($testimonial['content']) . '"</p>';
                    echo '<h4>- ' . htmlspecialchars($testimonial['client_name']) . '</h4>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
    <script src="js/script.js"></script>
</body>
</html>