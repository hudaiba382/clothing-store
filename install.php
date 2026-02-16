<?php
// Run this once to create DB, tables and default admin (admin/admin123)
require_once 'config.php';

// connect as root
$root = new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($root->connect_errno) die("Connect error: " . $root->connect_error);

// create database
$sql = "CREATE DATABASE IF NOT EXISTS `".DB_NAME."` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (!$root->query($sql)) die("DB create error: " . $root->error);
$root->close();

// connect to created DB
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_errno) die("DB connect error: " . $mysqli->connect_error);

// create tables
$queries = [];

// users (admin)
$queries[] = "CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// countries
$queries[] = "CREATE TABLE IF NOT EXISTS countries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  country_name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// products
$queries[] = "CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  price VARCHAR(50),
  country VARCHAR(100),
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

foreach ($queries as $q) {
    if (!$mysqli->query($q)) die("Table error: " . $mysqli->error);
}

// insert default countries
$ins = $mysqli->prepare("INSERT IGNORE INTO countries (country_name) VALUES (?)");
$defaults = ['Pakistan','Canada'];
foreach ($defaults as $c) {
    $ins->bind_param('s', $c);
    $ins->execute();
}
$ins->close();

// create default admin if not exists (username: admin, password: admin123)
$username = 'admin';
$check = $mysqli->prepare("SELECT id FROM users WHERE username = ?");
$check->bind_param('s', $username);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    $check->close();
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $ins2 = $mysqli->prepare("INSERT INTO users (username,password) VALUES (?,?)");
    $ins2->bind_param('ss', $username, $hash);
    $ins2->execute();
    $ins2->close();
} else {
    $check->close();
}

echo "Install complete. Default admin -> username: admin  password: admin123\n";
echo "Please delete or protect install.php after running for security.\n";
?>
