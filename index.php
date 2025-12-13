<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header('Location: admin-dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Don Pedro Barberia</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Open+Sans&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    /* Cover Page Styles */
    .cover-page {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('cover.jpg') no-repeat center center;
      background-size: cover;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: white;
      text-align: center;
      z-index: 1000;
      transition: opacity 0.5s ease;
    }
    
    .cover-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
    }
    
    .cover-content {
      position: relative;
      z-index: 1;
      max-width: 800px;
      padding: 20px;
    }
    
    .cover-page h1 {
      font-family: 'Anton', sans-serif;
      font-size: 4rem;
      margin-bottom: 20px;
      text-transform: uppercase;
      letter-spacing: 3px;
    }
    
    .cover-page p {
      font-family: 'Open Sans', sans-serif;
      font-size: 1.2rem;
      margin-bottom: 30px;
    }
    
    .cover-btn {
      display: inline-block;
      padding: 12px 30px;
      background-color: #948979;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      transition: all 0.3s ease;
    }
    
    .cover-btn:hover {
      background-color: #948979;
      transform: translateY(-3px);
    }

    /* Salon Page Styles (initially hidden) */
    .salon-page {
      display: none;
    }

    /* Show salon page when cover is hidden */
    .cover-hidden + .salon-page {
      display: block;
    }

    /* Header and Navbar Styles */
    header {
      position: relative;
      width: 100%;
      min-height: 100vh;
      background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                  url('coverpage.jpg') no-repeat center center;
      background-size: cover;
      color: white;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 5%;
      background-color: rgba(0, 0, 0, 0.8);
      position: fixed;
      width: 90%;
      top: 0;
      z-index: 1000;
      transition: all 0.3s ease;
    }

    .navbar.scrolled {
      background-color: #111;
      padding: 15px 5%;
    }

    .logo-container {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .logo-img {
      height: 40px;
      width: auto;
    }

    .logo {
      font-family: 'Anton', sans-serif;
      font-size: 2rem;
      color: #d2691e;
    }

    nav {
      display: flex;
      gap: 20px;
      align-items: center;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-family: 'Open Sans', sans-serif;
      font-weight: 600;
      transition: color 0.3s;
    }

    nav a:hover {
      color: #d2691e;
    }

    .auth-buttons {
      display: flex;
      gap: 10px;
    }

    .nav-auth-btn {
      padding: 8px 15px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
      border: none;
      transition: all 0.3s;
    }

    .nav-login {
      background-color: #f8f9fa;
      color: #333;
    }

    .nav-login:hover {
      background-color: #948979;
    }

    .nav-register {
      background-color: #948979;
      color: white;
    }

    .nav-register:hover {
      background-color: #393E46;
    }

    .contact-info {
      display: flex;
      flex-direction: column;
      gap: 5px;
      font-family: 'Open Sans', sans-serif;
    }

    .contact-info a {
      color: white;
      text-decoration: none;
    }

    /* Hero Section */
    .hero {
      height: 100vh;
      display: flex;
      align-items: center;
      padding: 0 10%;
      padding-top: 80px; /* Account for fixed navbar */
    }

    .hero-text {
      max-width: 600px;
    }

    .hero-text h1 {
      font-family: 'Anton', sans-serif;
      font-size: 4rem;
      margin-bottom: 20px;
      line-height: 1.1;
    }

    .hero-text p {
      font-family: 'Open Sans', sans-serif;
      font-size: 1.2rem;
      margin-bottom: 30px;
      line-height: 1.6;
    }

    .hero-buttons {
      display: flex;
      gap: 15px;
    }

    .btn {
      padding: 12px 25px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s;
    }

    .primary {
      background-color: #393E46;
      color: white;
    }

    .primary:hover {
      background-color: #393E46;
      transform: translateY(-3px);
    }

    .btn:not(.primary) {
      background-color: transparent;
      color: white;
      border: 1px solid white;
    }

    .btn:not(.primary):hover {
      background-color: rgba(255, 255, 255, 0.1);
    }

    /* Mobile Menu */
    .menu-toggle {
      display: none;
      cursor: pointer;
      font-size: 1.5rem;
      color: white;
    }

    /* Responsive Styles */
    @media (max-width: 1024px) {
      .navbar {
        flex-wrap: wrap;
      }
      
      .contact-info {
        display: none;
      }
    }

    @media (max-width: 768px) {
      .menu-toggle {
        display: block;
      }

      nav {
        position: fixed;
        top: 80px;
        left: -100%;
        width: 100%;
        height: calc(100vh - 80px);
        background-color: #111;
        flex-direction: column;
        align-items: center;
        padding: 40px 0;
        gap: 30px;
        transition: all 0.3s ease;
      }

      nav.active {
        left: 0;
      }

      .auth-buttons {
        margin: 20px auto;
        flex-direction: column;
        width: 80%;
      }

      .hero-text h1 {
        font-size: 3rem;
      }

      .logo-img {
        height: 30px;
      }
    }

    @media (max-width: 480px) {
      .hero-text h1 {
        font-size: 2.5rem;
      }

      .hero-buttons {
        flex-direction: column;
      }

      .btn {
        width: 100%;
        text-align: center;
      }

      .logo {
        font-size: 1.5rem;
      }

      .logo-img {
        height: 25px;
      }
    }

    /* Add the login/register modal styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
      justify-content: center;
      align-items: center;
    }

    .modal-content {
      background: #ffffff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.1);
      width: 320px;
      position: relative;
    }

    .close {
      position: absolute;
      top: 15px;
      right: 15px;
      font-size: 24px;
      cursor: pointer;
    }

    .auth-toggle {
      display: flex;
      margin-top: 15px;
    }

    .auth-toggle-btn {
      background: none;
      border: none;
      color: #007bff;
      cursor: pointer;
      font-size: 14px;
      padding: 5px;
    }

    .auth-toggle-btn:hover {
      text-decoration: underline;
    }
    
    /* Style for the login/register forms */
    input[type="text"],
    input[type="password"],
    input[type="email"] {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
      box-sizing: border-box;
    }

    .auth-btn {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      color: white;
    }

    .btn-login {
      background-color: #393E46;
    }

    .btn-register {
      background-color: #393E46;
    }
    
    .nav-feedback-btn {
      background: none;
      border: none;
      color: inherit;
      font-family: inherit;
      font-size: inherit;
      cursor: pointer;
      padding: 0;
      text-decoration: none;
      color: #333;
    }
  
    .nav-feedback-btn:hover {
      color: #d2691e;
    }

    /* Style for the feedback modal */
    #feedbackModal .modal-content {
      width: 400px;
      max-width: 90%;
    }

    #feedbackForm {
      display: flex;
      flex-direction: column;
    }

    #feedbackForm label {
      margin-top: 10px;
    }

    #feedbackForm textarea {
      height: 120px;
      resize: vertical;
    }

    #feedbackForm button {
      margin-top: 20px;
      background-color: #d2691e;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <!-- Cover Page -->
  <section class="cover-page" id="coverPage">
    <div class="cover-overlay"></div>
    <div class="cover-content">
      <h1>Don Pedro Barbershop</h1>
      <p>Experience premium grooming services in the heart of New Manila</p>
      <a href="#" class="cover-btn" id="enterSalonBtn">Enter Salon</a>
    </div>
  </section>

  <!-- Salon Page (initially hidden) -->
  <div class="salon-page">
    <header>
      <div class="navbar" id="navbar">
        <div class="logo-container">
          <img src="donpedro.png" alt="Don Pedro Logo" class="logo-img">
          <div class="logo">DON PEDRO</div>
        </div>
        <div class="menu-toggle" id="menuToggle">
          <i class="fas fa-bars"></i>
        </div>
        <nav id="mainNav">
          <a href="#">Barber shop</a>
          <a href="#about">About Us</a>
          <a href="#services">Services</a>
          <a href="#" onclick="openModal('feedbackModal'); return false;">Feedback</a>
          
          <div class="auth-buttons">
            <button class="nav-auth-btn nav-login" onclick="openModal('loginModal')">Login</button>
            <button class="nav-auth-btn nav-register" onclick="openModal('registerModal')">Register</button>
          </div>
        </nav>
        <!-- Inside nav -->
<div id="userInfo" style="display:none; color:white; font-weight:bold; margin-left:15px;">
  Welcome, <span id="usernameDisplay"></span> 
  <button id="logoutBtn" style="margin-left:10px; cursor:pointer; background:#948979; border:none; padding:5px 10px; border-radius:5px; color:white;">Logout</button>
</div>

        <div class="contact-info">
          <span>📍 New Manila</span>
          <a href="tel:+639754703724">📞 +639754703724</a>
        </div>
      </div>
      <div class="hero">
        <div class="hero-text">
          <h1>Don Pedro<br>Barbershop</h1>
          <p>Let your hair do the talking.<br>We are the creators of your next fashion statement.</p>
          <div class="hero-buttons">
            <a href="#" class="btn primary">Make Appointment</a>
            <a href="#contact" class="btn">Contact Us</a>
          </div>
        </div>
      </div>
    </header>

    <section id="about" class="welcome">
      <h3>About Don Pedro Barberia</h3>
      <p>
        Founded in the heart of New Manila, <strong>Don Pedro Barberia</strong> is more than just a barbershop — it's a grooming experience.
        We pride ourselves on combining traditional barbering techniques with a modern, upscale atmosphere.
      </p>
      <p>
        Our expert barbers are artists, dedicated to giving you sharp cuts, clean fades, and a relaxing time in the chair.
        Whether you're here for a quick trim, a hot towel shave, or just to unwind with a drink and some conversation — we've got you.
      </p>
      <p><strong>Relax. Look Great. Feel Confident.</strong> That's the Don Pedro promise.</p>
    </section>

    <section id="services" class="services">
      <div class="service fade-in">
        <img src="beard.jpg" alt="Beard Service" />
        <div class="overlay">
          <h4>Beard</h4>
          <p>
            Haircut with hot towel<br>
            Hot lather neck shave: ₱350<br>
            Beard trim with razor face shave: ₱200<br>
            Hot lather head shave: ₱100
          </p>
        </div>
      </div>
      <div class="service fade-in">
        <img src="haircut.jpg" alt="Haircut Service" />
        <div class="overlay">
          <h4>Haircut</h4>
        </div>
      </div>
      <div class="service fade-in">
        <img src="mustache.jpg" alt="Beard and Mustache Trim" />
        <div class="overlay">
          <h4>Beard & Mustache Trim</h4>
        </div>
      </div>
      <div class="service fade-in">
        <img src="massage.jpg" alt="Massage" />
        <div class="overlay">
          <h4>Massage</h4>
        </div>
      </div>
    </section>

    <section id="contact">
      <footer>
        <p>&copy; 2025 Don Pedro Barberia. All rights reserved.</p>
      </footer>
    </section>

    <!-- Modal for Appointment -->
    <div id="appointmentModal" class="modal">
      <div class="modal-content">
        <span onclick="closeModal('appointmentModal')" class="close">&times;</span>
        <h2>Book Your Appointment</h2>
        <form>
          <input type="text" placeholder="Your Name" required /><br/>
          <input type="tel" placeholder="Phone Number" required /><br/>
          <input type="date" required /><br/>
          <input type="time" required /><br/>
          <button type="submit" class="btn primary">Submit</button>
        </form>
      </div>
    </div>

    <!-- Modal for Login -->
    <div id="loginModal" class="modal">
      <div class="modal-content">
        <span onclick="closeModal('loginModal')" class="close">&times;</span>
        <h2>Login</h2>
        <form id="loginForm" action="login.php" method="post">
          <input type="text" name="username" placeholder="Username" required />
          <input type="password" name="password" placeholder="Password" required />
          <button type="submit" class="auth-btn btn-login">Login</button>
        </form>
        <div class="auth-toggle">
          <span>Don't have an account?</span>
          <button class="auth-toggle-btn" onclick="showRegister()">Register</button>
        </div>
      </div>
    </div>

    <!-- Modal for Registration -->
    <div id="registerModal" class="modal">
      <div class="modal-content">
        <span onclick="closeModal('registerModal')" class="close">&times;</span>
        <h2>Register</h2>
        <form id="registrationForm" action="register.php" method="post">
          <input type="text" name="fullname" placeholder="Full Name" required />
          <input type="email" name="email" placeholder="Email" required />
          <input type="text" name="username" placeholder="Username" required />
          <input type="password" name="password" placeholder="Password" required />
          <button type="submit" class="auth-btn btn-register">Register</button>
        </form>
        <div class="auth-toggle">
          <span>Already have an account?</span>
          <button class="auth-toggle-btn" onclick="showLogin()">Login</button>
        </div>
      </div>
    </div>

    <!-- Feedback Modal -->
    <div id="feedbackModal" class="modal">
      <div class="modal-content">
        <span onclick="closeModal('feedbackModal')" class="close">&times;</span>
        <h2>We'd Love Your Feedback!</h2>
        <form id="feedbackFormModal">
          <label for="modalName">Your Name:</label>
          <input type="text" id="modalName" name="name" required />

          <label for="modalExperience">How was your experience?</label>
          <textarea id="modalExperience" name="experience" required></textarea>

          <label for="modalRating">Rate us (1 to 5):</label>
          <input type="number" id="modalRating" name="rating" min="1" max="5" required />

          <button type="submit" class="btn">Submit Feedback</button>
        </form>
        <div id="modalFeedbackResult" style="display:none; margin-top:1rem;"></div>
      </div>
    </div>

    <footer>
      <div class="footer-content">
        </div>
        <p>📍 New Manila | 📞 +639754703724</p>
      </div>
    </footer>
  </div>

  <!-- JavaScript -->
  <script>
    // Cover page functionality
    document.addEventListener('DOMContentLoaded', function() {
      const enterBtn = document.getElementById('enterSalonBtn');
      const coverPage = document.getElementById('coverPage');
      
      enterBtn.addEventListener('click', function(e) {
        e.preventDefault();
        // Fade out cover page
        coverPage.style.opacity = '0';
        
        // After fade out completes, hide cover and show salon page
        setTimeout(function() {
          coverPage.classList.add('cover-hidden');
          coverPage.style.display = 'none';
        }, 500); // Match this with the CSS transition time
      });
    });

    // Mobile Menu Toggle
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');

    menuToggle.addEventListener('click', () => {
      mainNav.classList.toggle('active');
    });

    // Navbar Scroll Effect
    window.addEventListener('scroll', () => {
      const navbar = document.getElementById('navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Close mobile menu when clicking a link
    document.querySelectorAll('#mainNav a').forEach(link => {
      link.addEventListener('click', () => {
        mainNav.classList.remove('active');
      });
    });

    // Feedback form handling for modal
    document.getElementById('feedbackFormModal').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const name = document.getElementById('modalName').value;
      const experience = document.getElementById('modalExperience').value;
      const rating = document.getElementById('modalRating').value;
      
      const resultDiv = document.getElementById('modalFeedbackResult');
      resultDiv.style.display = 'block';
      resultDiv.innerHTML = `
        <h4>Thank you, ${name}!</h4>
        <p><strong>Your Experience:</strong> ${experience}</p>
        <p><strong>Rating:</strong> ${rating}/5</p>
      `;
      
      // Auto-close after 3 seconds
      setTimeout(() => {
        closeModal('feedbackModal');
        resultDiv.style.display = 'none';
        this.reset();
      }, 3000);
    });

    // Smooth Scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({ behavior: 'smooth' });
        }
      });
    });

    // Appointment Modal
    document.querySelector('.btn.primary').addEventListener('click', function (e) {
      e.preventDefault();
      openModal('appointmentModal');
    });

    // Login Form Handling
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const username = this.querySelector('input[name="username"]').value;
      const password = this.querySelector('input[name="password"]').value;
      
      fetch('login.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `username=${encodeURIComponent(username)}&password=${encodeURIComponent(password)}`
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Update navbar with username
          document.getElementById('userInfo').style.display = 'block';
          document.getElementById('usernameDisplay').textContent = username;
          
          // Hide login/register buttons
          document.querySelector('.nav-auth-btn.nav-login').style.display = 'none';
          document.querySelector('.nav-auth-btn.nav-register').style.display = 'none';
          
          // Close login modal
          closeModal('loginModal');
          
          // Show success message
          alert('Login successful!');
        } else {
          alert(data.message);
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('An error occurred during login');
      });
    });

    // Registration Form Handling
    document.getElementById('registrationForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const formData = new FormData(this);
      
      fetch('register.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert('Registration successful! Please login.');
          closeModal('registerModal');
          
          // Clear form
          this.reset();
        } else {
          if (data.errors) {
            alert(data.errors.join('\n'));
          } else {
            alert(data.message);
          }
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('An error occurred during registration');
      });
    });

    // Logout Function
    document.getElementById('logoutBtn').addEventListener('click', function() {
      fetch('logout.php', {
        method: 'POST'
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Hide user info
          document.getElementById('userInfo').style.display = 'none';
          
          // Show login/register buttons
          document.querySelector('.nav-auth-btn.nav-login').style.display = 'block';
          document.querySelector('.nav-auth-btn.nav-register').style.display = 'block';
          
          alert('Logged out successfully!');
        } else {
          alert('Logout failed');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('An error occurred during logout');
      });
    });

    // Generic Modal Functions
    function openModal(modalId) {
      document.getElementById(modalId).style.display = 'flex';
    }

    function closeModal(modalId) {
      document.getElementById(modalId).style.display = 'none';
    }

    // Toggle between login and register forms
    function showRegister() {
      closeModal('loginModal');
      openModal('registerModal');
    }

    function showLogin() {
      closeModal('registerModal');
      openModal('loginModal');
    }

    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
      if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
      }
    });

    // Fade-in on scroll
    const faders = document.querySelectorAll('.fade-in');
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('show');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.2 });

    faders.forEach(el => observer.observe(el));

    // Feedback form handling
    document.getElementById('feedbackForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const name = document.getElementById('name').value;
      const experience = document.getElementById('experience').value;
      const rating = document.getElementById('rating').value;
      
      const resultDiv = document.getElementById('feedbackResult');
      resultDiv.style.display = 'block';
      resultDiv.innerHTML = `
        <h4>Thank you, ${name}!</h4>
        <p><strong>Your Experience:</strong> ${experience}</p>
        <p><strong>Rating:</strong> ${rating}/5</p>
      `;
      
      this.reset();
    });
  </script>
</body>
</html>
