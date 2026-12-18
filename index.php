php

<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>KILAT404 - Member Portal</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
  <div class="logo">⚡ KILAT404</div>
  <span class="status">MEMBER PORTAL</span>
</header>

<main class="container">
  <section class="hero">
    <h1>WELCOME TO <span>KILAT404</span></h1>
    <p>Member & Redeem Code Portal</p>
  </section>

  <section class="panel">
    <h2>REDEEM CODE</h2>
    <form action="redeem.php" method="POST">
      <label>User ID</label>
      <input type="text" name="user_id"
        placeholder="Masukkan User ID" required>

      <label>Redeem Code</label>
      <input type="text" name="code"
        placeholder="Masukkan Redeem Code" required>

      <button type="submit">KLAIM SEKARANG</button>
    </form>
  </section>
  <footer>KILAT404 © 2026</footer>
</main>
</body>
</html>
