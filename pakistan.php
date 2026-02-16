<?php
require_once 'db.php';
$country = 'Pakistan';
$stmt = $mysqli->prepare('SELECT id,title,description,price,image FROM products WHERE country = ? ORDER BY created_at DESC');
$stmt->bind_param('s', $country);
$stmt->execute();
$res = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pakistan Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>

/* GLOBAL FULL-WIDTH FIX */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html, body {
    width: 100%;
    overflow-x: hidden;
}

/* Force top sections full width */
.top-bar, .info-bar, .navbar, .menu, .carousel {
    width: 100% !important;
    max-width: 100% !important;
}

/* TOP BAR */
.top-bar {
    background: #000;
    color: #fff;
    padding: 10px 0;
    text-align: center;
    font-weight: bold;
    letter-spacing: 1px;
    font-size: 14px;
}

.countdown span {
    margin: 0 5px;
    display: inline-block;
    text-align: center;
}

.label {
    font-size: 10px;
    display: block;
    margin-top: -4px;
}

/* INFO BAR */
.info-bar {
    background: #f7f4f0;
    color: #333;
    padding: 8px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
}

.left-links a, .right-text {
    margin-right: 15px;
    text-decoration: none;
    color: #444;
    letter-spacing: 1px;
}

.center-text {
    text-align: center;
    flex: 1;
}

.left-links a:hover { text-decoration: underline; }

@media(max-width: 768px) {
    .info-bar {
        flex-direction: column;
        text-align: center;
        gap: 5px;
    }
}

/* NAVBAR */
.navbar {
    background: #0e0e0e;
    color: #fff;
    padding: 15px 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.navbar-left, .navbar-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.navbar a {
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    letter-spacing: 1px;
}

.logo {
    font-size: 30px;
    font-weight: bold;
}

/* MENU */
.menu {
    background: #0e0e0e;
    display: flex;
    justify-content: center;
    gap: 30px;
    padding: 12px 0;
}

.menu a {
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    letter-spacing: 1px;
}

.menu a:hover {
    color: #c8c8c8;
}

/* CAROUSEL */
.carousel {
    width: 100% !important;
    height: 80vh;
    position: relative;
    overflow: hidden;
}

.slides {
    width: 100%;
    height: 100%;
    position: relative;
}

.slide {
    width: 100%;
    height: 100%;
    position: absolute;
    left: 100%;
    top: 0;
    transition: 0.8s;
}

.slide.active {
    left: 0;
}

.slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.video-banner {
    position: relative;
    width: 100%;
    overflow: hidden;
}

.video-banner video {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
    padding -left: 40px;
}

.skin-heading {
    font-family: "Times New Roman", serif;   /* same screenshot font */
    font-size: 52px;                         /* same big size */
    font-weight: 500;
    color: #000;
    text-align: left;                        /* left aligned like screenshot */

    margin-top: 80px;                        /* TOP: zyada space (same screenshot) */
    margin-bottom: 35px;  
    padding-left: 40px;                   /* BOTTOM: very small space */
    
    letter-spacing: 1px;                     
}


.newsletter-section {
    background: #1f1f1f;
    color: #fff;
    text-align: center;

    margin-top: 60px;        /* 👈 TOP SPACE (outside spacing) */
    margin-bottom: 60px;     /* 👈 BOTTOM SPACE */

    padding: 80px 0;         /* Inside vertical spacing */

    width: 100%;              /* 👈 Black box narrower (same screenshot) */
    margin-left: auto;       /* Center the box */
    margin-right: auto;      /* Center the box */

    border-radius: 5px;      /* Optional (looks premium) */
}

/* Top heading same font style */
.news-title {
    font-family: "Times New Roman", serif;
    font-size: 22px;
    font-weight: 600;
    letter-spacing: 1px;
    margin-bottom: 15px;
    color: white;
    margin-right: 60px;
}

/* Description text same formatting */
.news-text {
    font-size: 14px;
    line-height: 22px;
    margin-bottom: 35px;
    color: #ddd;
}

/* Form layout same screenshot jaisa */
.newsletter-form {
    display: flex;
    justify-content: center;
    gap: 10px;
}

/* Email input styling */
.newsletter-form input {
    width: 280px;
    padding: 12px 15px;
    border: none;
    outline: none;
    font-size: 14px;
}

/* Button styling */
.newsletter-form button {
    padding: 12px 25px;
    background: transparent;
    border: 2px solid #fff;
    color: #fff;
    font-size: 14px;
    cursor: pointer;
    transition: 0.3s;
}

.newsletter-form button:hover {
    background: #fff;
    color: #000;
}
              * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

 .featured-collections {
    padding: 20px 10px 30px 20px;
margin-left: 40px;
    background: #f5e9df;
}

 h2 {
    font-family: "Times New Roman", serif;   /* same screenshot font */
    font-size: 52px;                         /* same big size */
    font-weight: 400;
    color: #000;
    text-align: left;                        /* left aligned like screenshot */

    margin-top: 80px;                        /* TOP: zyada space (same screenshot) */
    margin-bottom: 35px;  
    padding-left: 40px;                   /* BOTTOM: very small space */
    
    letter-spacing: 1px;                     ss
}

.fc-container {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
    
}

.fc-item {
    background: #f7eadd;
    padding-bottom: 5px; 
    transition: 0.3s;
}

.fc-image {
    width: 100%;
    height: 450px;
    overflow: hidden;
}

.fc-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.4s ease;
}

.fc-item:hover img {
    transform: scale(1.05);
}

.fc-text {
    padding: 8px 10px 3px 10px;  /* ANDAR wali padding kam */
}

.fc-text h3 {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 6px;
    color:black;
    text-decoration: none;
    
}

.fc-text p {
    font-size: 14px;
    color: #555;
    margin-bottom: 0;
}

/* Responsive */
@media (max-width: 992px) {
    .fc-container {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .fc-container {
        grid-template-columns: 1fr;
    }
}
/* General Reset and Base Styles */
body {
    margin: 0;
    padding: 0;
    font-family: 'Arial', sans-serif; /* General body font */
    background-color:white; /* Assuming the page background is white */
}

/* Footer Container Styles */
.site-footer {
    background-color: white; /* Very light, off-white background color from the image */
    color: #333; /* Dark text color */
    padding: 40px 0 20px 0; /* Top/bottom padding, no side padding for full width */
    font-size: 14px;
    line-height: 1.6;
}

.footer-container {
    max-width: 1200px; /* Standard max width for content */
    margin: 0 auto; /* Center the container */
    padding: 0 20px; /* Inner padding for sides */
    display: flex;
    justify-content: space-between; /* Distribute columns evenly */
    text-align: left;
}

/* Column Styles */
.footer-column {
    flex: 1; /* Equal width for all columns */
    padding: 0 15px;
    min-width: 150px; /* Ensure columns don't get too narrow */
}

/* Specific Column Adjustments to match image spacing */
.footer-column.need-help {
    flex: 1.5; /* Slightly wider for contact info */
}
.footer-column.catalogue {
    flex: 1;
}
.footer-column.customer-service {
    flex: 1.5;
}
.footer-column.company {
    flex: 1;
}
.footer-column.follow-us {
    flex: 1.5;
}

/* Title Styles */
.column-title {
    font-family: 'Georgia', serif; /* Serif font for titles */
    font-size: 16px;
    font-weight: 500; /* Not too bold */
    text-transform: uppercase;
    margin-bottom: 20px;
    color: #000; /* Slightly darker for emphasis */
    letter-spacing: 0.5px;
}

/* Link List Styles */
.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 8px;
}

.footer-links a {
    color: #555; /* Slightly lighter color for links */
    text-decoration: none;
    transition: color 0.2s;
}

.footer-links a:hover {
    color: #000;
}

/* Need Help Section Specifics */
.need-help .contact-info p {
    margin: 0 0 10px 0;
    display: flex;
    align-items: center;
}

.need-help .contact-info i {
    margin-right: 10px;
    font-size: 16px;
    color: #555;
}

.need-help .timing {
    font-size: 12px;
    margin-left: 26px; /* Align with the text after the icon */
    margin-top: -5px;
    margin-bottom: 15px !important;
}

/* Follow Us Section Specifics */
.social-icons {
    display: flex;
    gap: 15px;
    margin-top: 10px;
}

.social-icons a {
    color: #555;
    font-size: 18px;
    text-decoration: none;
    transition: color 0.2s;
}

.social-icons a:hover {
    color: #000;
}

/* Footer Bottom Section (Payment/Security) */
.footer-bottom {
    max-width: 1200px;
    margin: 30px auto 0 auto;
    padding: 20px 20px 0 20px;
    border-top: 1px solid #e0e0e0; /* Subtle separator line */
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.payment-logos img,
.security-logos img {
    height: 30px; /* Standard height for logos */
    margin-right: 10px;
    vertical-align: middle;
}

.payment-logos {
    display: flex;
    align-items: center;
}

.security-logos {
    display: flex;
    align-items: center;
}

/* Responsive Design (Basic for a clean layout) */
@media (max-width: 992px) {
    .footer-container {
        flex-wrap: wrap;
    }

    .footer-column {
        flex: 1 1 45%; /* Two columns per row */
        margin-bottom: 30px;
    }

    .footer-column.follow-us {
        flex: 1 1 100%; /* Follow Us takes full width on smaller screens */
    }
}

@media (max-width: 576px) {
    .footer-container {
        flex-direction: column;
    }

    .footer-column {
        flex: 1 1 100%; /* Single column layout */
        padding: 0 15px;
        margin-bottom: 20px;
    }

    .footer-bottom {
        flex-direction: column;
        align-items: flex-start;
    }

    .payment-logos {
        margin-bottom: 15px;
    }
}

</style>
</head>
<body>

<!-- Black countdown bar -->
<!-- TOP BAR -->
<div class="top-bar">
  Sale Will End In:
  <span class="countdown">
    <span>01<div class="label">Days</div></span>
    <span>18<div class="label">Hours</div></span>
    <span>17<div class="label">Minutes</div></span>
    <span>04<div class="label">Seconds</div></span>
  </span>
</div>

<!-- INFO BAR -->
<div class="info-bar">
  <div class="left-links">
    <a href="#">SIGN IN</a>
    <a href="#">TRACKING INFO</a>
    <a href="#">GIFTING</a>
  </div>

  <div class="center-text">
    Perfect gift, Every time.
    <a href="#" style="color:#d19700;">Click here to shop E-Gift Cards!</a>
  </div>

  <div class="right-text">WELCOME TO J.</div>
</div>

<!-- NAVBAR -->
<div class="navbar">
    <div class="navbar-left">
        <span>🇵🇰 </span>
    </div>

    <div class="logo">J.</div>

    <div class="navbar-right">
        <a href="#">SEARCH</a>
        <a href="#">CART</a>
        <a href="#">PKR ▼</a>
    </div>
</div>

<!-- MENU -->
<div class="menu">
    <a href="#">SYNCC</a>
    <a href="#">CAST & CREW</a>
    <a href="#">WOMEN</a>
    <a href="#">MEN</a>
    <a href="#">BOYS & GIRLS</a>
    <a href="#">FRAGRANCES</a>
    <a href="#">MAKEUP</a>
    <a href="#">SKINCARE</a>
</div>

<!-- CAROUSEL -->
<div class="carousel">
  <div class="slides">

    <div class="slide active">
      <img src="assets/car1.png">
    </div>

    <div class="slide">
      <img src="assets/car3.png">
    </div>

    <div class="slide">
      <img src="assets/car2.png">
    </div>

  </div>
</div>

    <h2>Featured Collections</h2>

 
      <section class="featured-collections">
   <div class="fc-container">

        <!-- BOX 1 -->
        <div class="fc-item">
          
                <div class="fc-image">
                          <a href="admin/products.php?country=Pakistan">

                    <img src="assets/featured30.webp" alt="">
                    </a>
                </div>
                <div class="fc-text">
                    <h3>Ceremonial Collection</h3>
                    <p>Discover the allure of our Ceremonial collection.</p>
                </div>
                </div>

        <!-- BOX 2 -->
        <div class="fc-item">
                          <div class="fc-image">
                            
                          <a href="admin/products1.php?country=Pakistan">

                    <img src="assets/featured27.webp" alt="">
                    </a>
                </div>
                <div class="fc-text">
                    <h3>Unstitched Collection</h3>
                    <p>New unstitched styles just dropped!</p>
                </a>
                </div>
          
        </div>

        <!-- BOX 3 -->
        <div class="fc-item">
          
                <div class="fc-image">
                    <a href="admin/products2.php?country=Pakistan">
                                            <img src="assets/featured29.webp" alt="">
                                            </a>

                </div>
                <div class="fc-text">
                    <h3>Sweaters</h3>
                    <p>Cool days, warmer vibes.</p>
                </div>
            
        </div>

        <!-- BOX 4 -->
        <div class="fc-item">
                        <div class="fc-image">
                    <img src="assets/featured31.webp" alt="">
                </div>
                <div class="fc-text">
                    <h3>Ready to Wear</h3>
                    <p>Transition into the season with Winter Collection.</p>
                </div>
                  </div>

    </div>
</section>


<section class="video-banner">
  <h1 class="skin-heading">Skincare</h1>


    <video autoplay muted loop playsinline>
        <source src="video/LA-Protection-2025-web.mp4" type="video/mp4">
    </video>
</section>

<section class="newsletter-section">
    <!-- <h2 class="news-title">BE THE FIRST</h2> -->
    <p class="news-text">
        New Arrivals. Exclusive Previews. First Access To Sales.<br>
        Sign Up To Stay In The Know.
    </p>

    <div class="newsletter-form">
        <input type="email" placeholder="Enter Your Email Address">
        <button>SIGN UP</button>
    </div>
</section>





 <footer class="site-footer">
        <div class="footer-container">
            
            <!-- Column 1: Need Help? -->
            <div class="footer-column need-help">
                <h4 class="column-title">Need Help?</h4>
                <div class="contact-info">
                    <p><i class="fas fa-phone-alt"></i> +922 137 170 445</p>
                    <p class="timing">(Mon - Sat: 9:30am - 10:00pm | Sun: 11am - 8pm)</p>
                    <p><i class="fas fa-envelope"></i> eshop@junaidjamshed.com</p>
                </div>
            </div>

            <!-- Column 2: CATALOGUE -->
            <div class="footer-column catalogue">
                <h4 class="column-title">CATALOGUE</h4>
                <!-- Content not visible in the image, leaving empty for structure -->
            </div>

            <!-- Column 3: Customer Service -->
            <div class="footer-column customer-service">
                <h4 class="column-title">Customer Service</h4>
                <ul class="footer-links">
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Delivery & Orders</a></li>
                    <li><a href="#">Returns & Exchanges</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Track My Order</a></li>
                    <li><a href="#">Payment Guide</a></li>
                    <li><a href="#">Fabric Glossary</a></li>
                </ul>
            </div>

            <!-- Column 4: Company -->
            <div class="footer-column company">
                <h4 class="column-title">Company</h4>
                <ul class="footer-links">
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Store Addresses</a></li>
                    <li><a href="#">Corporate</a></li>
                </ul>
            </div>

            <!-- Column 5: FOLLOW US -->
            <div class="footer-column follow-us">
                <h4 class="column-title">FOLLOW US</h4>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-pinterest-p"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

        </div>

        <!-- Payment and Security Logos Section -->
        <div class="footer-bottom">
            <div class="payment-logos">
                <!-- Placeholder for payment logos -->
                <img src="https://via.placeholder.com/50x30?text=CBL+PAY" alt="CBL Pay">
                <img src="https://via.placeholder.com/50x30?text=VISA" alt="VISA">
                <img src="https://via.placeholder.com/50x30?text=Mastercard" alt="Mastercard">
                <img src="https://via.placeholder.com/50x30?text=Raast" alt="Raast">
                <img src="https://via.placeholder.com/50x30?text=paypak" alt="paypak">
                <img src="https://via.placeholder.com/100x30?text=AMERICAN+EXPRESS" alt="AMERICAN EXPRESS">
                <img src="https://via.placeholder.com/50x30?text=UnionPay" alt="UnionPay">
            </div>
            <div class="security-logos">
                <!-- Placeholder for security logos -->
                <img src="https://via.placeholder.com/80x30?text=PCI+DSS" alt="PCI DSS">
                <img src="https://via.placeholder.com/80x30?text=SECURE" alt="Secure">
            </div>
        </div>
    </footer>


<!--  -->
<script>
// Countdown target date (set your desired date/time)
const targetDate = new Date();
targetDate.setDate(targetDate.getDate() + 1); // 1 day ahead

function updateCountdown() {
  const now = new Date().getTime();
  const diff = targetDate - now;

  if (diff <= 0) {
    document.querySelector('.countdown').innerHTML = "EXPIRED";
    return;
  }

  const days = Math.floor(diff / (1000 * 60 * 60 * 24));
  const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
  const seconds = Math.floor((diff % (1000 * 60)) / 1000);

  document.querySelector('.countdown').innerHTML = `
    <span>${days}<div class="label">Days</div></span>
    <span>${hours}<div class="label">Hours</div></span>
    <span>${minutes}<div class="label">Minutes</div></span>
    <span>${seconds}<div class="label">Seconds</div></span>
  `;
}
setInterval(updateCountdown, 1000);
updateCountdown();
let index = 0;
const slides = document.querySelectorAll('.slide');


function showSlide(i){
slides.forEach(s => s.classList.remove('active'));
slides[i].classList.add('active');
}


function nextSlide(){
index = (index + 1) % slides.length;
showSlide(index);
}


function prevSlide(){
index = (index - 1 + slides.length) % slides.length;
showSlide(index);
}


setInterval(nextSlide, 5000);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap>.min.js"></script>

</body>
</html>
