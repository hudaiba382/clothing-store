<?php
// index.php - Hero + dropdown
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Select Country</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body,html{height:100%}
.hero{height:85vh;background-image:url('assets/hero.jpg');background-size:cover;background-position:center;position:relative; width: 100%; height: 100vh;}
.overlay-box{position:absolute;right:6%;top:22%;width:340px;padding:28px; align-items:center;}
.brand{font-family:serif;font-size:100px;opacity:0.95;margin-bottom:6px ;text-align:center;}
.form-select, .btn{background:rgba(255,255,255,0.06);color:black;border:1px solid rgba(255,255,255,0.18)}
</style>
</head>
<body>
<div class="hero">
  <div class="overlay-box">
    <div class="brand">J.</div>
    <form method="GET" action="route.php">
      <select name="country" class="form-select mb-3" required>
        <option value="">Select country</option>
        <option value="pakistan">Pakistan</option>
        <option value="canada">Canada</option>
      </select>
      <button class="btn btn-light w-100">ENTER</button>
    </form>
  </div>
</div>
</body>
</html>
