<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login | EcoThreads</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="product.css" />
</head>
<body>
  <!-- Header -->
  <header class="header">
    <div class="container header-container">
      <!-- Logo -->
      <div class="logo">
        <div class="logo-box">
          <img src="images/EcoThreads_Logo.png" alt="EcoThreads Logo" />
        </div>
        <div class="logo-text-wrapper">
          <span class="logo-text">EcoThreads</span>
          <small class="logo-subtext">To Second Chances</small>
        </div>
      </div>

      <!-- Desktop Navigation -->
      <nav class="nav desktop-nav">
        <a href="index.html#home">Home</a>
        <a href="index.html#about">About</a>
        <a href="index.html#offers">Offers</a>
        <a href="index.html#team">Team</a>
        <a href="index.html#contact">Contact</a>
      </nav>

      <!-- Mobile Menu Button -->
      <button id="mobile-menu-button" class="mobile-menu-btn" aria-label="Toggle menu">
        <i class="fas fa-bars"></i>
      </button>


      <a href="login.html" class="profile-circle" aria-label="Login">
        <i class="fas fa-user"></i>
      </a>
    </div>
  </header>

  <!-- Register Section -->
  <section class="products-section">
    <div class="container">
      <div class="section-header">
        <h1>Register</h1>
        <p>Create your EcoThreads account</p>
      </div>
<form id="registerForm" action="register_process.php" method="POST" class="filter-section">
  <div class="filter-group">
    <label for="Username">User Name</label>
    <input type="text" id="Username" name="username" placeholder="Choose a username" required />
  </div>
  <div class="filter-group">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" placeholder="Your email" required />
  </div>
  <div class="filter-group">
    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="Password" required />
  </div>
  <div class="filter-group">
    <label for="confirmPassword">Confirm Password</label>
    <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Re-enter password" required />
  </div>
  <button type="submit" class="btn-primary">Register</button>
</form>
<p style="margin-top: 1rem;">Already have an account? <a href="login.php">Login here</a></p>
    </div>
  </section>

<script>
document.getElementById("registerForm").addEventListener("submit", function(e){
  const pass = document.getElementById("password").value;
  const confirmPass = document.getElementById("confirmPassword").value;

  if (pass !== confirmPass) {
    e.preventDefault(); // stop form from submitting
    alert("Passwords do not match!");
  }
});
</script>
</body>
</html>
