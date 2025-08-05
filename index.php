<?php

session_start();

$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];

$activeForm = $_SESSION['active_form'] ?? 'login';

session_unset();

function showError($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

function isActiveForm($formName, $activeForm) {
    return $formName === $activeForm ? 'active' : '';
}

?>

<!DOCTYPE html>
<html lang="hu">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MBRICKVOLT</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- 🌐 HEADER -->
  <header class="navbar">
    <img src="miniben.png" alt="logo" class="logo">
    <nav class="nav-links" id="navLinks">
      <a href="#home"><h2>Home</h2></a>
      <a href="#login"><h2>Login</h2></a>
      <a href="#webshop"><h2>Webshop</h2></a>
      <a href="#about"><h2>About</h2></a>
      <a href="#contact"><h2>Contact</h2></a>

    </nav>
    <button class="menu-toggle" id="menuToggle">&#9776;</button>
  </header>

  <!-- 📌 SZEKCIÓK -->

  <section id="home" class="section full-screen"></section>
  <section id="login" class="section full-screen">
    <div class="container">
        <div class="form-box <?= isActiveForm('login', $activeForm); ?>" id="login-form">
            <form action="login_register.php" method="post">
                <h2>Login</h2>
                <?= showError($errors['login']); ?>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
                <p>Don't have an account? <a href="#" id="show-register">Register</a></p>
            </form>
        </div>

        <div class="form-box <?= isActiveForm('register', $activeForm); ?>" id="register-form">
            <form action="login_register.php" method="post">
                <h2>Register</h2>
                <?= showError($errors['register']); ?>
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <!--
                <select name="role" required>
                    <option value="">--Select Role--</option>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
                -->
                <button type="submit" name="register">Register</button>
                <p>Already have an account? <a href="#" id="show-login">Login</a></p>
            </form>
        </div>
    </div>
  </section>
  
  <!--
  <section id="about" class="section full-screen">About us</section>
  <section id="contact" class="section full-screen">Contact</section>
  -->
  <script src="script.js"></script>
</body>
</html>
