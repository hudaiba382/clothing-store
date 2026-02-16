<?php
require_once 'db.php';
$country = 'Canada';
$stmt = $mysqli->prepare('SELECT id,title,description,price,image FROM products WHERE country = ? ORDER BY created_at DESC');
$stmt->bind_param('s', $country);
$stmt->execute();
$res = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Canada Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

<style>
        

        /* Main Content */
        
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
 
  /* Container jo content ko center mein rakhega aur vertical spacing dega */
        .collection-intro {
            text-align: center;
            /* Top aur Bottom se bahut zyada spacing */
            padding: 80px 30px; 
            margin: 0 auto;
        }

        /* Single paragraph jismein dono lines hain */
        .collection-text {
            /* Text block ki chaurai ko adjust kiya */
            max-width: 650px; 
            margin: 0 auto;
            
            /* Font size: Thoda chota */
            font-size: 18px; 
            /* Color: Dark greyish-black */
            color: #444444; 
            
            /* Font weight: Bohut subtle / light */
            font-weight: 600; 
            
            /* Line height: Har line ke beech ka gap */
            line-height: 2.0; 
            
            /* Dono lines ke beech ka gap 'br' tag se aayega */
        }
        /* Main Container (Flexbox) */
.product-container {
    display: flex; /* Items ko line mein laane ke liye */
    justify-content: center; /* Items ko center mein rakhe */
    gap: 20px; /* Items ke beech mein space */
    max-width: 1200px; /* Max width set karein */
    margin: 0 auto; /* Container ko page ke center mein rakhe */
}

/* Individual Product Item Styling */
.product-item {
    flex: 1; /* Har item ko barabar space dein */
    text-align: center;
    /* Optional: Agar aap har item ko border dena chahte hain jaisa ki mere previous response mein tha */
    /* border: 1px solid #ddd; 
    padding: 10px; */
}

.product-item img {
    width: 100%; /* Image width container jitna ho */
    height: auto;
    display: block; /* Image ke neeche ki extra space hatane ke liye */
    margin-bottom: 20px; /* Image aur title ke beech mein space */
}

/* Heading Styling */
.product-item h3 {
    font-size: 18px;
    font-weight: bold;
    color: #333;
    margin-bottom: 15px;
    letter-spacing: 0.5px; /* Thoda spacing jaisa original image mein hai */
}

/* Description Text Styling */
.product-item p {
    font-size: 14px;
    color: #666;
    line-height: 1.5;
    padding: 0 10px; /* Side padding de dein */
}

/* Responsive Design (Agar screen choti ho) */
@media (max-width: 768px) {
    .product-container {
        flex-direction: column; /* Choti screen par items ko vertical (ek ke neeche ek) kar dein */
        gap: 40px;
    }

    .product-item img {
        max-width: 80%; /* Choti screen par image size kam karein */
        margin-left: auto;
        margin-right: auto;
    }
}
:root{
    --accent:#b83b2b; /* red underline color like screenshot */
    --text:#141414;
  }

  *{box-sizing:border-box}
  body{
    margin:0;
    font-family: "Helvetica Neue", Arial, sans-serif;
    background:#fff;
    color:var(--text);
    -webkit-font-smoothing:antialiased;
    -moz-osx-font-smoothing:grayscale;
  }

  .container{
    width: 92%;
    max-width: 1400px;
    margin: 58px auto; /* top spacing like screenshot */
  }

  /* Heading area - centered title with thin chevrons at sides */
  .heading-row{
    position: relative;
    text-align:center;
    margin-bottom: 22px;
  }

  /* thin chevrons (Option A) */
  .heading-row .nav-chev{
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 36px;
    height: 36px;
    display:flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
    color:var(--text);
    font-size: 20px;
    line-height:1;
    user-select:none;
    background: transparent;
    border: none;
  }
  .heading-row .nav-chev.prev{ left: 2px; }
  .heading-row .nav-chev.next{ right: 2px; }

  /* Title */
  .heading-row h2{
    margin:0;
    font-size: 20px;
    letter-spacing: 2px;
    font-weight: 600;
    text-transform: uppercase;
  }

  /* view-all centered under title with thin underline in accent color */
  .view-all{
    display:block;
    margin: 6px auto 0;
    font-size: 13px;
    color:var(--accent);
    font-weight:600;
    text-decoration:none;
    padding-bottom:2px;
    width: fit-content;
    border-bottom: 2px solid var(--accent);
  }

  /* Swiper wrapper spacing to match screenshot */
  .slider-wrap{
    padding-top: 18px;
    padding-bottom: 40px;
  }

  .swiper-slide{
    text-align:center;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:flex-start;
  }

  /* Large product images like screenshot */
  .product-image{
    width: 300px;       /* desktop large image */
    height: 300px;
    object-fit: contain;
    display:block;
    margin: 0 auto;
  }

  /* Product name (very small, uppercase) */
  .product-name{
    margin-top: 18px;
    font-size: 12px;
    font-weight:600;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #222;
  }

  .product-price{
    margin-top:6px;
    font-size: 13px;
    color:#333;
  }

  /* Thin default swiper arrows hidden (we use our heading chevrons) */
  .swiper-button-next, .swiper-button-prev{
    display:none;
  }

  /* Responsive: adjust image size and slides per view */
  @media (max-width: 1200px){
    .product-image{ width:220px; height:220px; }
  }
  @media (max-width: 900px){
    .container{ width:94%; margin-top:36px; }
    .product-image{ width:180px; height:180px; }
    .heading-row h2{ font-size:18px; }
  }
  @media (max-width: 600px){
    .heading-row .nav-chev{ width:28px; height:28px; font-size:16px; }
    .product-image{ width:140px; height:140px; }
    .product-name{ font-size:11px; }
    .product-price{ font-size:12px; }
  }
  /* Product wrapper for hover overlay */
.product-box{
  position: relative;
  width: 300px;
  height: 300px;
}

/* Overlay */
.hover-overlay{
  position: absolute;
  top:0;
  left:0;
  width:100%;
  height:100%;
  
  opacity:0;
  display:flex;
  align-items:center;
  justify-content:center;
  transition:0.3s ease;
}

/* Add to cart button */
.add-btn{
  background:#ffffff;
  padding:10px 22px;
  font-size:13px;
  color:#000;
  font-weight:600;
  border:none;
  cursor:pointer;
  border-radius:2px;
  text-transform:uppercase;
}

/* On hover - show overlay */
.product-box:hover .hover-overlay{
  opacity:1;
}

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

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #ffffff;
            color: #1f2937;
            line-height: 1.6;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Top Bar */
        .top-bar {
            border-bottom: 1px solid black;
            padding: 0.75rem 0;
            background-color: black;
        }

        .top-bar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.875rem;
        }

        .account-section {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .account-section span:first-child {
            color: #374151;
        }

        .flag-icon {
            color: #dc2626;
            font-weight: bold;
            font-size: 1.125rem;
        }

        .top-right-section {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .top-right-section button {
            background: none;
            border: none;
            cursor: pointer;
            color: #374151;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
            transition: color 0.3s;
        }

        .top-right-section button:hover {
            color: #000000;
        }

        /* Logo Section */
        .logo-section {
          
            padding: 2rem 0;
            text-align: center;
        }

        .logo-text {
            font-size: 3rem;
            font-weight: bold;
            font-family: Georgia, serif;
            color: #000000;
            margin-bottom: 0.25rem;
        }

        .logo-subtitle {
            font-size: 0.75rem;
            color: #1f2937;
            letter-spacing: 0.05em;
        }

        /* Navigation Menu */
        nav {
            
        }

        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 2rem;
            padding: 1rem 0;
            flex-wrap: wrap;
        }

        nav a {
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #000000;
            transition: color 0.3s;
        }

        nav a:hover {
            color: #4b5563;
        }

        nav a.highlight {
            color: #dc2626;
        }

        nav a.highlight:hover {
            color: #b91c1c;
        }
 body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7f7f7; /* Light gray background */
            color: #333;
        }

        /* Main container: to hold sidebar and product grid together */
        .main-content-container {
            display: flex;
            max-width: 1300px;
            margin: 20px auto;
            padding: 0 15px;
        }

        /* Sidebar Filters */
        .sidebar {
            width: 280px;
            padding-right: 20px;
            flex-shrink: 0;
        }

        .sidebar h3 {
            font-size: 16px;
            color: #000;
            padding-bottom: 15px;
            margin-bottom: 20px;
            border-bottom: 2px solid #000; /* Dark border */
            text-transform: uppercase;
            font-weight: 600;
        }

        .filter-group {
            margin-bottom: 30px;
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }
</style>
</head>
<body >
        <div class="wrapper">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="container">
                <div class="top-bar-content">
                   <!-- <div class="top-right-section">
                        <button>Search</button>
                        <button>Cart 🛒</button>
                    </div> -->
                </div>
            </div>
        </div>

        <!-- Logo Section -->
        <div class="logo-section">
            <div class="container">
                 <div class="account-section">
                        <span>Account</span>
                        <span class="flag-icon">🍁</span>
                    </div>
                    
                <div class="logo-text">J.</div>
                <div class="logo-subtitle">Jinnah Jamshed</div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav>
            <div class="container">
                <ul>
                    <li><a href="#" class="highlight">New Arrivals</a></li>
                    <li><a href="#">Almirah</a></li>
                    <li><a href="#">Women</a></li>
                    <li><a href="#">Men</a></li>
                    <li><a href="#">Boys & Girls</a></li>
                    <li><a href="#">Cast & Crew</a></li>
                    <li><a href="#">Fragrance</a></li>
                    <li><a href="#">Catalog</a></li>
                    <li><a href="#" class="highlight">Special Discount</a></li>
                </ul>
            </div>
        </nav>




    
        <!-- Main Content -->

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

    <div class="collection-intro">
        <p class="collection-text">
            The Collection of a unique fusion of contemporary class and timeless fashion.
            Bringing you a range of subtly ornate designs paired with plethora of colors stand 
            out contrasting against exclusively luxe fabrics.
        </p>
    </div>



     <div class="product-container">
        <div class="product-item">
            <a href="admin/canadamen.php?country=canada">
            <img src="assets\Wasim_Akram_bf802942-12a8-4d52-a1f6-851bdea69fd6_460x.webp" alt="Women Kurti">
            </a>
            <h3> WASIM AKRAM SERIES'24</h3>
            <p>Stunningly printed and patterned Kurtis will get you ready on-the-go. Exhibiting your sense of style, sophistication and flair for fun.</p>
        </div>

        <div class="product-item">
            <img src="assets/Boys_Girls_99ea45bc-f53e-4054-a8ff-5ccaae13292f_460x.webp" alt="Wasim Akram Series">
            <h3>KID'S COMFORT & STYLE</h3>
            <p>This Collection encapsulates the charm of Wasim Akram's personality, curated with neutral warm tones & an exceptional quality blended fabric alone with an Italian collar that will suit men who value both comfort and style.</p>
        </div>

        <div class="product-item">
            <img src="assets/3_-_Copy_ed71a038-ff19-4160-9136-4268d8488b5b_460x.webp" alt="Kid's Comfort & Style">
            <h3>OMEN KURTI</h3>
            <p>With its exuberant color range, Kids' collection is made to be breathable and perfectly cozy for the joyous little fellas.</p>
        </div>
    </div>

  <div class="container">
    <!-- Heading with thin arrows at sides and view all underlined -->
    <div class="heading-row">
      <button class="nav-chev prev" id="chev-prev" aria-label="previous">‹</button>
      <h2>FRAGRANCE COLLECTION</h2>
      <button class="nav-chev next" id="chev-next" aria-label="next">›</button>
      <a class="view-all" href="#">View all</a>
    </div>

    <!-- Slider -->
    <div class="slider-wrap">
      <div class="swiper mySwiper">
        <div class="swiper-wrapper">

          <!-- Slide items (use your real product images) -->
          <!-- <div class="swiper-slide">
            <img class="product-image" src="img/nj.webp" alt="Mika Noir">
            <div class="product-name">Mika Noir</div>
            <div class="product-price">$44.00</div>
          </div> -->

          <div class="swiper-slide">
              <div class="product-box">

            <img class="product-image" src="assets/perfume1.webp" alt="Deep Blue">
                <div class="hover-overlay">
      <button class="add-btn">Add to cart</button>
    </div>
    </div>
            <div class="product-name">Deep Blue</div>
            <div class="product-price">$20.00</div>
          </div>

          <div class="swiper-slide">
            <div>
            <img class="product-image" src="assets/perfume2.webp" alt="Khumar Red">
            <div class="hover-overlay">
      <button class="add-btn">Add to cart</button>
    </div>
            </div>
            
            <div class="product-name">Khumar Red</div>
            <div class="product-price">From $25.00</div>
          </div>

          <div class="swiper-slide">
            <div class="product-box">
            <img class="product-image" src="assets/perfume3.webp" alt="5 Pour Homme">
            <div class="hover-overlay">
      <button class="add-btn">Add to cart</button>
    </div>
    </div>
            <div class="product-name">5 - Pour Homme</div>
            <div class="product-price">$10.00</div>
          </div>

          <div class="swiper-slide">
            <div class="product-box">
            <img class="product-image" src="assets/perfume4.webp" alt="Citrus Oasis">
            <div class="hover-overlay">
      <button class="add-btn">Add to cart</button>
    </div>
    </div>
            <div class="product-name">Citrus Oasis</div>
            <div class="product-price">$25.00</div>
          </div>

          <div class="swiper-slide">
            <div class="product-box">
            <img class="product-image" src="assets/perfume5.webp" alt="Serene Strokes">
            <div class="hover-overlay">
      <button class="add-btn">Add to cart</button>
    </div>
    </div>
            <div class="product-name">Serene Strokes</div>
            <div class="product-price">$35.00</div>
          </div>

        </div>
      </div>
    </div>
  </div>

<section class="newsletter-section">
    <h2 class="news-title">BE THE FIRST</h2>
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
                  </div>
    </footer>




  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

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

</script>
<script>
      // Initialize Swiper
    const swiper = new Swiper('.mySwiper', {
      loop: true,
      spaceBetween: 80,          // wide spacing like screenshot
      centeredSlides: false,
      slidesPerView: 4,
      breakpoints: {
        0:   { slidesPerView: 1, spaceBetween: 20 },
        480: { slidesPerView: 2, spaceBetween: 30 },
        768: { slidesPerView: 2, spaceBetween: 40 },
        900: { slidesPerView: 3, spaceBetween: 50 },
        1200:{ slidesPerView: 4, spaceBetween: 80 }
      }
    });

    // Hook custom thin chevrons to control slider
    document.getElementById('chev-prev').addEventListener('click', () => swiper.slidePrev());
    document.getElementById('chev-next').addEventListener('click', () => swiper.slideNext());

setInterval(nextSlide, 5000);

</script>
  

</body>
</html>
s
