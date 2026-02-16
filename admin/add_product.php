<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['admin_id'])) {
header('Location: login.php');
 exit;
}

$msg = "";

// فنکشن جو فائل کو محفوظ کرتا ہے اور روٹ ریلیٹو پاتھ واپس کرتا ہے
function uploadFile($file_data) {
    if (!empty($file_data['name'])) {
        $uploadDir = "../uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = time() . "_" . basename($file_data['name']);
        // روٹ ڈائریکٹری کے حساب سے پاتھ، مثال: /uploads/170..._file.jpg
        $imagePath = "/uploads/" . $fileName; 
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($file_data['tmp_name'], $targetFile)) {
            return $imagePath;
        }
    }
    return "";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

 $title = $_POST['title'];
 $description = $_POST['description'];
 $price = $_POST['price'];
 $country = $_POST['country'];

 $imagePath = uploadFile($_FILES['image']);
    $imageHoverPath = uploadFile($_FILES['image_hover']); // نئی ہاور امیج

 $stmt = $mysqli->prepare("INSERT INTO products (title, description, price, country, image, image_hover) VALUES (?, ?, ?, ?, ?, ?)");
 $stmt->bind_param("ssssss", $title, $description, $price, $country, $imagePath, $imageHoverPath);
 $stmt->execute();
 $stmt->close();

 $msg = "Product added successfully!";
}
?>
<!doctype html>
<html>
<head>
 <meta charset="utf-8">
 <title>Add Product</title>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container col-md-6">
 <h3>Add Product</h3>

 <?php if ($msg): ?>
 <div class="alert alert-success"><?php echo $msg; ?></div>
 <?php endif; ?>
 <form method="post" enctype="multipart/form-data">

        <div class="mb-2">
            <input name="title" class="form-control" placeholder="Title" required>
        </div>
       <div class="mb-2">
 <textarea name="description" class="form-control" placeholder="Description"></textarea>
 </div>

        <div class="mb-2">
            <input name="price" class="form-control" placeholder="Price" required>
        </div>
         <div class="mb-2">
<select name="country" class="form-select" required>
 <option value="Pakistan">Pakistan</option>
 <option value="Canada">Canada</option>
 </select>
 </div>

 <!-- Main Image Input -->
 <div class="mb-2">
 <label class="form-label">Main Product Image:</label>
 <input type="file" name="image" class="form-control">
 </div>
        
 <!-- Hover Image Input (نیا) -->
 <div class="mb-2">
 <label class="form-label">Hover Image (Optional):</label>
 <input type="file" name="image_hover" class="form-control">
 </div>


        <button class="btn btn-primary">Add Product</button>
        <a href="dashboard.php" class="btn btn-secondary">Back</a>
 </form>
</div>
</body>
</html>