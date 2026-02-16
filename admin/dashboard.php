<?php
session_start();
require_once '../db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="p-4">
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Admin Dashboard</h3>
    <a href="logout.php" class="btn btn-outline-secondary">Logout</a>
  </div>
  <a href="add_product.php" class="btn btn-success mb-3">Add Product</a>
  <a href="delete_product.php" class="btn btn-primary mb-3">Manage Products</a>
</div>
</body></html>
