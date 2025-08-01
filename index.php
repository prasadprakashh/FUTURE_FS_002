<?php
session_start();
$isLoggedIn = isset($_SESSION['buyer_id']); // or whatever you're using during login
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PrimeWear | Home</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }
    body {
      background-color: #f5f5f5;
      color: #333;
    }
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #0c0c0c;
      color: white;
      padding: 15px 30px;
      position: sticky;
      top: 0;
      z-index: 10;
    }
    .logo {
      font-size: 28px;
      font-weight: 600;
      cursor: pointer;
      color: #ccc;
    }
    .nav-links a {
      margin: 0 10px;
      text-decoration: none;
      color: white;
      font-weight: 500;
    }
    .hero {
      background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('./uploads/kingg.webp') no-repeat center center/cover;
      color: white;
      text-align: right;
      padding: 320px 50px;
      animation: fadeIn 1.5s ease-in;
    }
    .hero h1 {
      font-size: 4.5rem;
      margin-bottom: 10px;
    }
    .hero p {
      font-size: 1.2rem;
      margin-bottom: 20px;
      margin-right: 150px;
    }
   .shop-btn {
  background-color: #f0c14b;
  padding: 12px 30px;
  font-size: 1rem;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 600;
  transition: background-color 0.3s ease;
  margin-right: 250px; /* add this */
  margin-top: 110px;
}
    .shop-btn:hover {
      background-color: #e6b53a;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .section {
      padding: 60px 20px;
      text-align: center;
    }
    .section h2 {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }
    
  .category-grid {
  display: flex;
  flex-direction: row;
  width: 100%;
  height: 90vh;
  overflow: hidden;
  background: #fff;
}

.category-card {
  flex: 1;
  position: relative;
  overflow: hidden;
}

.category-card img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.4s ease;
}

.category-card:hover img {
  transform: scale(1.05);
}

/* Button initially hidden */
.category-card a {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  background-color: white;
  color: #111;
  font-weight: bold;
  padding: 14px 30px;
  text-transform: uppercase;
  font-size: 14px;
  border-radius: 5px;
  text-decoration: none;
  opacity: 0;
  transition: opacity 0.3s ease;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
  pointer-events: none;
}

/* Show button only on hover */
.category-card:hover a {
  opacity: 1;
  pointer-events: auto;
}

/* Optional: dark overlay on hover for better contrast */
.category-card::after {
  content: '';
  position: absolute;
  top: 0; left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.3);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.category-card:hover::after {
  opacity: 1;
}


.why-section {
  background: linear-gradient(135deg, #111, #222);
  padding: 60px 20px;
  text-align: center;
  color: #fff;
  position: relative;
  overflow: hidden;
}

.why-section h2 {
  font-size: 2.6rem;
  margin-bottom: 50px;
  color: #fff;
  position: relative;
  z-index: 1;
}

.why-section h2::after {
  content: "";
  display: block;
  width: 70px;
  height: 4px;
  background-color: #f0c14b;
  margin: 12px auto 0;
  border-radius: 2px;
}

.why-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 30px;
  margin-top: 30px;
}

.why-item {
  padding: 30px 20px;
  background: #1c1c1c;
  border-radius: 15px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
  border-top: 4px solid #f0c14b;
  transition: transform 0.4s ease, box-shadow 0.4s ease, background 0.3s ease;
  position: relative;
  overflow: hidden;
}

.why-item:hover {
  transform: translateY(-10px) scale(1.02);
  box-shadow: 0 12px 30px rgba(255, 255, 255, 0.08);
  background: #2b2b2b;
}

.why-item i {
  color: #f0c14b;
  font-size: 2.5rem;
  margin-bottom: 15px;
  transition: transform 0.3s ease;
}

.why-item:hover i {
  transform: scale(1.2) rotate(5deg);
}

.why-item h4 {
  color: #fff;
  font-size: 1.5rem;
  margin-bottom: 12px;
}

.why-item p {
  color: #ccc;
  font-size: 1rem;
  line-height: 1.6;
}


    
    #admin-link {
  opacity: 0;
  transition: opacity 0.5s ease-in-out;
  display: none;
}

#admin-link.visible {
  display: inline-block;
  opacity: 1;
}


.about-section {
  background: url('uploads/back.jpg') center/cover no-repeat;
  padding: 60px 20px;
  position: relative;
  color: #fff;
  text-align: center;
}

.about-section .overlay {
  background-color: rgba(0, 0, 0, 0.6); /* dark overlay */
  padding: 40px;
  border-radius: 12px;
  max-width: 900px;
  margin: auto;
  animation: fadeInUp 1s ease forwards;
  opacity: 0;
  transform: translateY(20px);
}

.about-section h2 {
  font-size: 36px;
  margin-bottom: 20px;
}

.about-section p {
  font-size: 18px;
  line-height: 1.7;
  color: #ddd;
}

/* Animation */
@keyframes fadeInUp {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.contact-section {
  padding: 60px 20px;
  text-align: center;
  background: #f5f5f5;
}
.contact-section h2 {
  font-size: 32px;
  margin-bottom: 30px;
  color: #222;
}
.contact-form {
  max-width: 600px;
  margin: auto;
  display: flex;
  flex-direction: column;
}
.contact-form input,
.contact-form textarea {
  padding: 15px;
  margin-bottom: 20px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 16px;
}
.contact-form button {
  background: #111;
  color: #fff;
  padding: 12px 20px;
  border: none;
  border-radius: 6px;
  font-size: 18px;
  cursor: pointer;
}
.contact-form button:hover {
  background: #f0c14b;
  color: #111;
}


.footer {
  background-color: #111;
  color: #fff;
  padding: 50px 20px 30px;
  font-family: 'Poppins', sans-serif;
}
.footer-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
}
.footer-section {
  flex: 1 1 250px;
  margin: 20px;
}
.footer h3 {
  color: #f0c14b;
  margin-bottom: 15px;
}
.footer-section ul {
  list-style: none;
  padding: 0;
}
.footer-section ul li {
  margin-bottom: 10px;
}
.footer-section a {
  color: #ddd;
  text-decoration: none;
}
.footer-section a:hover {
  color: #f0c14b;
}
.footer-section i {
  margin-right: 8px;
}
.footer-bottom {
  text-align: center;
  padding-top: 20px;
  border-top: 1px solid #444;
  color: #aaa;
  font-size: 14px;
}

.user-menu-container {
  position: relative;
  display: inline-block;
}

#user-icon {
  font-size: 20px;
  cursor: pointer;
  padding: 10px;
  color: white;
}

.dropdown-menu {
  position: absolute;
  right: 0;
  top: 40px;
  background-color: #fff;
  color: #000;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
  min-width: 250px;
  display: none;
  z-index: 999;
}

.dropdown-menu h4 {
  margin-bottom: 10px;
  font-size: 18px;
  color: #111;
}

.dropdown-menu input {
  width: 100%;
  padding: 10px;
  margin-bottom: 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
}

.dropdown-menu button {
  width: 100%;
  background-color: #111;
  color: white;
  border: none;
  padding: 10px;
  font-weight: bold;
  border-radius: 5px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.dropdown-menu button:hover {
  background-color: #f0c14b;
  color: #111;
}

.dropdown-menu p {
  margin-top: 10px;
  font-size: 14px;
}

.dropdown-menu a {
  color: #6c63ff;
  text-decoration: none;
  font-weight: 500;
}


  </style>
</head>

<body>

  <header class="navbar">
  <div class="logo" ondblclick="showAdminLink()">PrimeWear</div>

  <nav class="nav-links">
    <a href="#">Home</a>
    <a href="#categories">Categories</a>
    <a href="#why">Why Us</a>
    <a href="#contact">Contact</a>

    <!-- User Icon Link to Buyer Login -->
    <a href="buyer_login.php" title="Buyer Login">
      <i class="fas fa-user"></i>
    </a>
  </nav>

  <!-- Hidden Admin Link -->
  <a href="admin_login.php" id="admin-link" class="admin-login" style="display: none; opacity: 0; transition: opacity 0.5s;">Admin Login</a>
</header>


<section class="hero">
    <h1>Welcome to <span style="color: #f0c14b">PrimeWear</span></h1>
    <p>Premium Men’s Clothing | Shoes | Accessories</p>
   <?php if ($isLoggedIn): ?>
  <a href="buyer_dashboard.php" class="shop-btn">Explore Now</a>
<?php else: ?>
  <a href="buyer_login.php" class="shop-btn">Explore Now</a>
<?php endif; ?>

  </section>

  <section class="section" id="categories">
  <div class="category-grid">
    <div class="category-card">
      <img src="uploads/cl.jpg" alt="Clothing">
      <a href="buyer_dashboard.php">Shop Women</a>
    </div>
    <div class="category-card">
      <img src="uploads/bt.jpg" alt="Shoes">
      <a href="shoes_dashboard.php">Shop Men</a>
    </div>
    <div class="category-card">
      <img src="uploads/wt.jpg" alt="Accessories">
      <a href="accessories_dashboard.php">Shop Accessories</a>
    </div>
  </div>
</section>


  <section class="why-section" id="why">
  <h2>Why Choose PrimeWear</h2>
  <div class="why-grid">
    <div class="why-item">
      <i class="fas fa-check-circle"></i>
      <h4>Quality Products</h4>
      <p>Top-tier fabrics, perfect finish.</p>
    </div>
    <div class="why-item">
      <i class="fas fa-shipping-fast"></i>
      <h4>Fast Delivery</h4>
      <p>We ship within 24 hours across India.</p>
    </div>
    <div class="why-item">
      <i class="fas fa-undo-alt"></i>
      <h4>Easy Returns</h4>
      <p>No-hassle 7-day return policy.</p>
    </div>
    <div class="why-item">
      <i class="fas fa-headset"></i>
      <h4>24x7 Support</h4>
      <p>Always here to help via chat or phone.</p>
    </div>
  </div>
</section>

  
  <section id="about-us" class="about-section">
  <div class="overlay">
    <div class="about-content">
      <h2>About Us</h2>
      <p>
        Welcome to <strong>Prasad's PrimeWear</strong> – The Men's Clothing Store built to redefine style, comfort, and affordability.
        <br><br>
        At PrimeWear, we believe in empowering modern men with a wardrobe that reflects confidence, class, and versatility. Our collection ranges from everyday wear to stylish outfits for special occasions – all crafted with premium fabrics and modern trends in mind.
        <br><br>
        With a user-friendly shopping experience, fast delivery, and exceptional customer service, we ensure that every visit leaves you satisfied. Whether you're here for clothing, shoes, or accessories – PrimeWear is your go-to fashion destination.
        <br><br>
        Thank you for choosing us. Let's make style simple, sharp, and smart – together.
      </p>
    </div>
  </div>
</section>


<section id="contact" class="contact-section">
  <h2>Contact Us</h2>
  <form action="contact_submit.php" method="post" class="contact-form">
    <input type="text" name="name" placeholder="Your Name" required />
    <input type="email" name="email" placeholder="Your Email" required />
    <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
    <button type="submit">Send Message</button>
  </form>
</section>


<footer class="footer">
  <div class="footer-container">
    <div class="footer-section">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#categories">Categories</a></li>
        <li><a href="#about">About Us</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </div>

    <div class="footer-section">
      <h3>Contact Info</h3>
      <p><i class="fas fa-phone-alt"></i> +91 9999999999</p>
      <p><i class="fas fa-envelope"></i> support@primewear.in</p>
      <p><i class="fas fa-map-marker-alt"></i> Kolhapur, Maharashtra</p>
    </div>

    <div class="footer-section">
      <h3>Follow Us</h3>
      <a href="https://instagram.com/primewearr" target="_blank"><i class="fab fa-instagram"></i> Instagram</a><br>
      <a href="https://facebook.com/primewearr" target="_blank"><i class="fab fa-facebook-f"></i> Facebook</a><br>
      <a href="https://twitter.com/primewear" target="_blank"><i class="fab fa-twitter"></i> Twitter</a>

    </div>
  </div>
  <div class="footer-bottom">
    &copy; 2025 PrimeWear | All rights reserved.
  </div>
</footer>
<!-- JS to show Admin Login and handle User Dropdown -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    // --- Admin Login Show on Double Click ---
    const logo = document.querySelector('.logo');
    const adminLink = document.getElementById('admin-link');

    if (logo && adminLink) {
      logo.addEventListener('dblclick', () => {
        adminLink.classList.add('visible');
        adminLink.style.display = 'inline-block';
        setTimeout(() => {
          adminLink.style.opacity = '1';
        }, 10);
      });

      adminLink.addEventListener('mouseleave', () => {
        adminLink.style.opacity = '0';
        setTimeout(() => {
          adminLink.classList.remove('visible');
          adminLink.style.display = 'none';
        }, 500);
      });
    }

    // --- User Icon Dropdown Toggle ---
    const userIcon = document.getElementById('user-icon');
    const dropdown = document.getElementById('user-dropdown');

    if (userIcon && dropdown) {
      userIcon.addEventListener('click', (e) => {
        e.stopPropagation(); // prevent closing on click inside
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
      });

      // Close dropdown when clicking outside
      window.addEventListener('click', (e) => {
        if (!dropdown.contains(e.target) && e.target !== userIcon) {
          dropdown.style.display = 'none';
        }
      });
    }
  });
</script>





</body>
</html>
