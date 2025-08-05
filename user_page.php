<?php
session_start();

// Ha nincs bejelentkezve, visszadob login oldalra
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MBRICKVOLT – Felhasználói oldal</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="user-page">

  <!-- 🌐 HEADER -->
  <header class="navbar">
    <img src="miniben.png" alt="logo" class="logo">
    <nav class="nav-links" id="navLinks">
      <a href="logout.php"><h2>Logout</h2></a>
    </nav>
    <button class="menu-toggle" id="menuToggle">&#9776;</button>
  </header>

  <!-- 📌 SZEKCIÓK -->
  <section id="home" class="section full-screen">
    <div style="text-align: center;">
      <h1>Üdvözlünk, <?= htmlspecialchars($_SESSION['name']) ?>!</h1>
      <p>Örülünk, hogy itt vagy a <strong>MBRICKVOLT</strong> felhasználói oldalán.</p>
    </div>
  </section>

  <script src="script.js"></script>
</body>
</html>
