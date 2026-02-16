<?php
require_once '../db.php';

// Fetch all admin panel products
$result = $mysqli->query("SELECT * FROM canadamen ORDER BY id DESC");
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
