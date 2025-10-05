<?php 
    session_start();
    require "includes/dbcon.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fast100Pro - Earn Online</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #2563eb;  /* Vibrant blue */
      --secondary: #f59e0b; /* Amber */
      --accent: #10b981;   /* Emerald */
      --dark: #1e293b;     /* Dark blue-gray */
      --light: #f8fafc;    /* Light gray */
      --text: #334155;     /* Slate-700 */
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      line-height: 1.5;
      color: var(--text);
      background-color: #ffffff;
    }
    
    /* Modern Header */
    .hero {
      background: linear-gradient(135deg, var(--primary) 0%, #1d4ed8 100%);
      color: white;
      padding: 2.5rem 1.5rem;
      text-align: center;
      border-radius: 0 0 30px 30px;
      position: relative;
      overflow: hidden;
    }
    
    .hero::after {
      content: "";
      position: absolute;
      bottom: -50px;
      right: -50px;
      width: 150px;
      height: 150px;
      background: rgba(255,255,255,0.1);
      border-radius: 50%;
    }
    
    .hero::before {
      content: "";
      position: absolute;
      top: -50px;
      left: -50px;
      width: 200px;
      height: 200px;
      background: rgba(255,255,255,0.05);
      border-radius: 50%;
    }
    
    .logo {
      width: 70px;
      margin-bottom: 1rem;
      filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
    }
    
    .hero-title {
      font-size: 2rem;
      font-weight: 800;
      margin-bottom: 0.5rem;
      line-height: 1.2;
    }
    
    .hero-subtitle {
      font-size: 1rem;
      opacity: 0.9;
      max-width: 400px;
      margin: 0 auto 1.5rem;
    }
    
    /* Button Styles */
    .btn-group {
      display: flex;
      gap: 0.8rem;
      justify-content: center;
      margin-top: 1.5rem;
    }
    
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.8rem 1.5rem;
      border-radius: 50px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.2s ease;
      border: none;
      font-size: 0.95rem;
    }
    
    .btn-primary {
      background-color: white;
      color: var(--primary);
      box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }
    
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
    }
    
    .btn-outline {
      background: transparent;
      color: white;
      border: 2px solid rgba(255,255,255,0.3);
    }
    
    .btn-outline:hover {
      background: rgba(255,255,255,0.1);
      border-color: rgba(255,255,255,0.5);
    }
    
    /* Stats Section */
    .stats {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1rem;
      margin: 0 1.5rem 2rem;
    }
    
    .stat-card {
      background: white;
      border-radius: 12px;
      padding: 1.2rem;
      text-align: center;
      box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }
    
    .stat-number {
      font-size: 1.8rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 0.2rem;
    }
    
    .stat-label {
      font-size: 0.75rem;
      color: var(--text);
      opacity: 0.7;
      font-weight: 500;
    }
    
    /* Content Sections */
    .section {
      padding: 2rem 1.5rem;
    }
    
    .section-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 1.2rem;
      text-align: center;
    }
    
    .feature-card {
      background: var(--light);
      border-radius: 14px;
      padding: 1.5rem;
      margin-bottom: 1rem;
    }
    
    .feature-icon {
      width: 50px;
      height: 50px;
      background: linear-gradient(45deg, var(--primary), #3b82f6);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
      color: white;
      font-size: 1.2rem;
    }
    
    .feature-title {
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
      color: var(--dark);
    }
    
    /* Testimonial */
    .testimonial {
      background: linear-gradient(135deg, var(--dark), #0f172a);
      color: white;
      border-radius: 16px;
      padding: 1.8rem;
      margin: 1.5rem 0;
      position: relative;
      overflow: hidden;
    }
    
    .testimonial::before {
      content: """;
      position: absolute;
      top: 10px;
      left: 15px;
      font-size: 5rem;
      color: rgba(255,255,255,0.05);
      font-family: serif;
      line-height: 1;
    }
    
    .testimonial-text {
      position: relative;
      z-index: 1;
      font-style: italic;
      margin-bottom: 1rem;
    }
    
    .testimonial-author {
      font-weight: 600;
      opacity: 0.9;
    }
    
    /* Rating */
    .rating {
      display: inline-flex;
      align-items: center;
      background: rgba(255,255,255,0.9);
      padding: 0.5rem 1rem;
      border-radius: 50px;
      margin-top: 1rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .stars {
      color: var(--secondary);
      margin-right: 0.5rem;
    }
    
    .rating-text {
      font-size: 0.85rem;
      font-weight: 500;
      color: #000;
    }
    
    /* Footer */
    .footer {
      background: var(--light);
      padding: 2rem 1.5rem;
      text-align: center;
    }
    
    .footer-logo {
      width: 60px;
      margin-bottom: 1rem;
      opacity: 0.8;
    }
    
    .footer-text {
      font-size: 0.9rem;
      color: var(--text);
      opacity: 0.7;
      margin-bottom: 1.5rem;
      max-width: 400px;
      margin-left: auto;
      margin-right: auto;
    }
    
    .social-links {
      display: flex;
      justify-content: center;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }
    
    .social-link {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(0,0,0,0.05);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--text);
      transition: all 0.2s ease;
    }
    
    .social-link:hover {
      background: var(--primary);
      color: white;
    }
    
    .copyright {
      font-size: 0.75rem;
      color: var(--text);
      opacity: 0.5;
    }
    
    /* Highlight Text */
    .highlight {
      color: var(--secondary);
      font-weight: 600;
    }
    
    /* Responsive Adjustments */
    @media (min-width: 768px) {
      .hero-title {
        font-size: 2.5rem;
      }
      
      .stats {
        grid-template-columns: repeat(4, 1fr);
        margin: -2rem 2rem 3rem;
      }
      
      .features {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
      }
    }
  </style>
</head>
<body>
  <!-- Hero Section -->
  <section class="hero">
    <img src="<?=$logo_link?>" alt="Fast100Pro" class="logo">
    <h1 class="hero-title">Earn Money <span class="highlight">Online</span> With Us</h1>
    <p class="hero-subtitle">Join thousands who are already earning through our innovative platform</p>
    
    <div class="btn-group">
        <?php
        if(isset($_SESSION["id"])){
            echo '<a href="home.php" class="btn btn-primary">
                    <i class="fas fa-tachometer-alt" style="margin-right: 8px;"></i> Dashboard
                  </a>';
        }else{
            echo '<a href="register.php" class="btn btn-primary">
                    <i class="fas fa-user-plus" style="margin-right: 8px;"></i> Register
                  </a>';
            echo '<a href="login.php" class="btn btn-outline">
                    <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i> Login
                  </a>';
        }
        ?>
    </div>
    
    <div class="rating">
      <div class="stars">★★★★☆</div>
      <div class="rating-text">4.5/5 from 155+ reviews</div>
    </div>
  </section>

  <!-- Stats Section -->
  <div class="stats">
    <div class="stat-card">
      <div class="stat-number">10K+</div>
      <div class="stat-label">Active Members</div>
    </div>
    <div class="stat-card">
      <div class="stat-number">$500K+</div>
      <div class="stat-label">Paid Out</div>
    </div>
    <div class="stat-card">
      <div class="stat-number">300+</div>
      <div class="stat-label">Daily Signups</div>
    </div>
    <div class="stat-card">
      <div class="stat-number">24/7</div>
      <div class="stat-label">Support</div>
    </div>
  </div>

  <!-- Features Section -->
  <section class="section">
    <h2 class="section-title">Why Choose Fast100Pro?</h2>
    
    <div class="feature-card">
      <div class="feature-icon">
        <i class="fas fa-bolt"></i>
      </div>
      <h3 class="feature-title">Fast Earnings</h3>
      <p>Start earning from day one with our simple and effective system designed for quick results.</p>
    </div>
    
    <div class="feature-card">
      <div class="feature-icon">
        <i class="fas fa-shield-alt"></i>
      </div>
      <h3 class="feature-title">Secure Platform</h3>
      <p>Your data and earnings are protected with bank-level security measures.</p>
    </div>
    
    <div class="feature-card">
      <div class="feature-icon">
        <i class="fas fa-hand-holding-usd"></i>
      </div>
      <h3 class="feature-title">Multiple Withdrawals</h3>
      <p>Withdraw your earnings anytime through various payment methods.</p>
    </div>
  </section>

  <!-- Testimonial Section -->
  <section class="section">
    <h2 class="section-title">What Our Members Say</h2>
    
    <div class="testimonial">
      <p class="testimonial-text">"অনেক ভালো একটা প্ল্যাটফর্ম। অনেক কম সময়ের মাধ্যমে অনেক ভালো ফলাফল পাওয়া যায় এখান থেকে। আপনারা চাইলে এখান থেকে কাজ করতে পারেন।"</p>
      <div class="testimonial-author">— Mannan Vuiya, Fast100Pro Member</div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="section">
    <h2 class="section-title">Ready to Get Started?</h2>
    <p style="text-align: center; margin-bottom: 1.5rem;">Join today and get <span class="highlight">bonus earnings</span> on your first week!</p>
    
    <div class="btn-group">
      <a href="#" class="btn btn-primary" style="padding: 1rem 2rem;">
        <i class="fas fa-user-plus" style="margin-right: 8px;"></i> Sign Up Free
      </a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <img src="<?=$logo_link?>" alt="Fast100Pro" class="footer-logo">
    <p class="footer-text">Fast100Pro helps you earn money through innovative online opportunities with complete transparency.</p>
    
    <div class="social-links">
      <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
      <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
      <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
      <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
    </div>
    
    <p class="copyright">© 2025 Fast100Pro. All rights reserved.</p>
  </footer>
</body>
</html>