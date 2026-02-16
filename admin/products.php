<?php
require_once '../db.php';

// Fetch all admin panel products
$result = $mysqli->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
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

        .filter-group h4 {
            font-size: 14px;
            color: #555;
            text-transform: uppercase;
            margin-bottom: 15px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .filter-group h4::after {
            content: '+'; /* Expand icon */
            font-size: 18px;
            font-weight: 300;
        }

        /* Color Swatches */
        .color-options {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .color-swatch {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1px solid #ccc;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .color-swatch.selected {
            border: 4px solid #000; /* Dark border for selected color */
            transform: scale(1.1);
        }
        select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 100%;
            font-size: 14px;
            appearance: none; /* Remove browser's default dropdown style */
        }

        /* Product Grid Area */
/* =================================================================== */
/* START: FINAL AND CORRECT CSS                                      */
/* =================================================================== */

/* This ensures all cards in a row have the same height */
.product-card {
  width: 290px;
    display: flex;
    flex-direction: column;
    height: 100%; /* CRITICAL: Makes card fill the column height */
  
    border-radius: 4px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    text-align: center; /* Center-aligns all text */
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}

/* Image styling */
.product-card .image-container img {
    width: 100%;
    height: 340px; /* Adjust height as needed */
    object-fit: cover;
}

/* Name and Price container */
.product-details {
    padding: 20px 15px;
    /* This makes the details section grow, pushing the button to the bottom */
    flex-grow: 1; 
    display: flex;
    flex-direction: column;
    justify-content: center; /* Vertically centers the name and price */
}

.product-card .name {
    text-transform: uppercase;
    font-size: 14px;
    font-weight: 500;
    color: #333;
    margin: 0 0 8px 0;
}

.product-card .price {
    font-size: 16px;
    font-weight: 600;
    color: #000;
    margin: 0;
}

/* Button styling */
.add-to-bag-btn {
    display: block;
    width: 100%;
    background-color: #000;
    color: white;
    border: none;
    padding: 12px 0;
    cursor: pointer;
    font-size: 13px;
    text-transform: uppercase;
    /* This prevents the button from shrinking */
    flex-shrink: 0; 
    transition: background-color 0.2s;
}

.add-to-bag-btn:hover {
    background-color: #333;
}

/* =================================================================== */
/* END: FINAL AND CORRECT CSS                                        */
/* =================================================================== */

        
    </style>
</head>

<body>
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
        <span>🇵🇰 PK</span>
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

<div class="main-content-container">
        
        <!-- Sidebar Filters -->
        <div class="sidebar">
            <h3>SHOPPING OPTIONS</h3>
            
            <!-- Color Filter Group -->
            <div class="filter-group">
                <h4>COLOR FAMILY</h4>
                <div class="color-options" id="color-filter-options">
                    <!-- Data is included directly here -->
                    <span class="color-swatch" data-color="fawn" style="background-color: #e3d2c0;" title="Fawn"></span>
                    <span class="color-swatch" data-color="black" style="background-color: #000;" title="Black"></span>
                    <span class="color-swatch" data-color="purple" style="background-color: #6a0dad;" title="Purple"></span>
                    <span class="color-swatch" data-color="cream-gold" style="background-color: #f5f5dc;" title="Cream Gold"></span>
                    <span class="color-swatch" data-color="ivory" style="background-color: #fffff0; border: 1px solid #000;" title="Ivory"></span>
                    <span class="color-swatch" data-color="white" style="background-color: #ffffff; border: 1px solid #000;" title="White"></span>
                    <span class="color-swatch" data-color="maroon" style="background-color: #800000;" title="Maroon"></span>
                    <span class="color-swatch" data-color="blue" style="background-color: #00008b;" title="Navy Blue"></span>
                </div>
            </div>

            <!-- Size Filter Group -->
            <div class="filter-group">
                <h4>SIZE</h4>
                <select id="size-filter">
                    <option value="all">All Sizes</option>
                    <option value="S">S - Small</option>
                    <option value="M">M - Medium</option>
                    <option value="L">L - Large</option>
                    <option value="XL">XL - Extra Large</option>
                </select>
            </div>
            
            <!-- Fabric Filter Group (Extra) -->
            <div class="filter-group">
                <h4>FABRIC</h4>
                <select id="fabric-filter">
                    <option value="all">All Fabrics</option>
                    <option value="velvet">Velvet</option>
                    <option value="silk">Silk</option>
                    <option value="jamawar">Jamawar</option>
                </select>
            </div>
            
        </div>

        <!-- Product Listing Grid -->
        <div class="product-grid">
            
            <!-- Product Header & Sorting -->
            <div class="product-header">
                <p><span id="item-count">6</span> ITEMS</p>
                <div class="sort-options">
                    <label for="sort-by">SORT BY:</label>
                    <select id="sort-by">
                        <option value="new-arrivals">New Arrivals</option>
                        <option value="price-low-high">Price: Low to High</option>
                        <option value="price-high-low">Price: High to Low</option>
                    </select>
                </div>
            </div>

     
  

  

<!-- =================================================================== -->
<!-- START: CORRECT PHP/HTML STRUCTURE                                   -->
<!-- =================================================================== -->

<div class="container">
    <div class="row">
        <?php
        // Assuming $result is your data from the database
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()):
                
                // --- Your existing PHP logic to get variables ---
                $title = $row['title'] ?? 'Product Name';
                $price = $row['price'] ?? 0;
                $price_for_sorting = is_numeric($price) ? $price : 0;
                
                // Image path logic (no changes needed here)
                $raw_image_name = $row['image'] ?? null;
                $image_url = 'https://placehold.co/400x350'; // Default
                if ($raw_image_name) {
                    $cleaned_path = ltrim($raw_image_name, '/');
                    $image_url = '../' . $cleaned_path; 
                }
        ?>

                <!-- Each product is a column. Bootstrap handles the alignment. -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="product-card">
                        
                        <div class="image-container">
                            <img src="<?php echo htmlspecialchars($image_url); ?>" alt="<?php echo htmlspecialchars($title); ?>">
                        </div>
                        
                        <div class="product-details">
                            <p class="name"><?php echo htmlspecialchars($title); ?></p>
                            <p class="price">PKR <?php echo number_format($price_for_sorting); ?></p>
                        </div>
                        
                        
                    </div>
                </div>

        <?php 
            endwhile; 
        } else {
            echo "<p>No products found.</p>";
        }
        ?>
    </div><!-- End of .row -->
</div><!-- End of .container -->

<!-- =================================================================== -->
<!-- END: CORRECT PHP/HTML STRUCTURE                                     -->
<!-- =================================================================== -->


<script>
  // تمام پروڈکٹ کارڈز کو منتخب کریں
const productCards = document.querySelectorAll('.product-card');

productCards.forEach(card => {
    // 1. پروڈکٹ کارڈ کے اندر موجود مین امیج اور ہاور سورس کو حاصل کریں
    const mainImage = card.querySelector('.card-img-top');
    const hoverSrc = card.getAttribute('data-hover-src');

    // مین سورس کو ایک ڈیٹا ایٹریبیوٹ میں محفوظ کریں تاکہ اسے واپس لایا جا سکے
    if (mainImage) {
        // اگر ابھی تک مین سورس محفوظ نہیں ہے، تو اسے محفوظ کر لیں
        if (!mainImage.getAttribute('data-main-src')) {
            mainImage.setAttribute('data-main-src', mainImage.src);
        }
    }

    // اگر ہاور سورس موجود ہو
    if (hoverSrc && mainImage) {
        // ماؤس انٹر ایونٹ (جب ماؤس کارڈ پر آئے)
        card.addEventListener('mouseenter', () => {
            // تصویر کو ہاور سورس پر سیٹ کریں
            mainImage.src = hoverSrc;
        });

        // ماؤس لیو ایونٹ (جب ماؤس کارڈ سے ہٹے)
        card.addEventListener('mouseleave', () => {
            // تصویر کو واپس مین سورس پر سیٹ کریں
            mainImage.src = mainImage.getAttribute('data-main-src');
        });
    }
});
 </script>
</body>
</html>
