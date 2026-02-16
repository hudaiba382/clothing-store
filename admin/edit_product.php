<?php
session_start();
require_once '../db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: products.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    $country = $_POST['country'] ?? '';
    $imagePath = '';

    if (!empty($_FILES['image']['name'])) {
        $targetDir = __DIR__ . '/../uploads/';
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $fn = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fn;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imagePath = 'uploads/' . $fn;
        }
    }

    if ($imagePath) {
        $stmt = $mysqli->prepare('UPDATE products SET title=?, description=?, price=?, country=?, image=? WHERE id=?');
        $stmt->bind_param('sssssi', $title, $description, $price, $country, $imagePath, $id);
    } else {
        $stmt = $mysqli->prepare('UPDATE products SET title=?, description=?, price=?, country=? WHERE id=?');
        $stmt->bind_param('ssssi', $title, $description, $price, $country, $id);
    }
    $stmt->execute();
    $stmt->close();
    $msg = 'Product updated.';
}

// fetch product
$stmt = $mysqli->prepare('SELECT * FROM products WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$product = $res->fetch_assoc();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Edit Product</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="p-4">
<div class="container col-md-6">
  <h3>Edit Product</h3>
  <?php if (!empty($msg)): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <div class="mb-2"><input name="title" class="form-control" value="<?php echo htmlspecialchars($product['title']); ?>" required></div>
    <div class="mb-2"><textarea name="description" class="form-control"><?php echo htmlspecialchars($product['description']); ?></textarea></div>
    <div class="mb-2"><input name="price" class="form-control" value="<?php echo htmlspecialchars($product['price']); ?>" required></div>
    <div class="mb-2">
      <select name="country" class="form-select" required>
        <option value="Pakistan" <?php if($product['country']=='Pakistan') echo 'selected'; ?>>Pakistan</option>
        <option value="Canada" <?php if($product['country']=='Canada') echo 'selected'; ?>>Canada</option>
      </select>
    </div>
    <div class="mb-2"><input type="file" name="image" class="form-control"></div>
    <?php if (!empty($product['image'])): ?><div class="mb-2"><img src="<?php echo htmlspecialchars($product['image']); ?>" style="height:80px"></div><?php endif; ?>
    <button class="btn btn-primary">Save</button>
    <a href="products.php" class="btn btn-secondary">Back</a>
  </form>
</div>
</body></html>
