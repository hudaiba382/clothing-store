<?php
$country = $_GET['country'] ?? '';
if ($country === 'pakistan') {
    header('Location: pakistan.php');
    exit;
} elseif ($country === 'canada') {
    header('Location: canada.php');
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>
