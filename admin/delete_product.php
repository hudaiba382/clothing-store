<?php
session_start();
require_once '../db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
if ($id) {
    // remove image file if exists
    $stmt = $mysqli->prepare('SELECT image FROM products WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (!empty($row['image']) && file_exists(__DIR__ . '/../' . $row['image'])) {
            @unlink(__DIR__ . '/../' . $row['image']);
        }
    }
    $stmt->close();

    $del = $mysqli->prepare('DELETE FROM products WHERE id = ?');
    $del->bind_param('i', $id);
    $del->execute();
    $del->close();
}
header('Location: products.php');
exit;
?>
