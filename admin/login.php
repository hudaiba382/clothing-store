<?php
session_start();
require_once '../db.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $mysqli->prepare('SELECT id,password FROM users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($user = $res->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['admin_id'] = $user['id'];
            header('Location: dashboard.php');
            exit;
        }
    }
    $error = 'Invalid credentials';
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="p-4">
<div class="container col-md-4">
  <h3>Admin Login</h3>
  <?php if (!empty($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-2"><input name="username" class="form-control" placeholder="username" required></div>
    <div class="mb-2"><input name="password" type="password" class="form-control" placeholder="password" required></div>
    <button name="login" class="btn btn-primary">Login</button>
  </form>
</div>
</body></html>
