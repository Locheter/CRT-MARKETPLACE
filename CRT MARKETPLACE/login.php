<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRT Marketplace</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
<div id="loader">
  <div class="circle-spinner">
    <div></div><div></div><div></div><div></div><div></div><div></div>
  </div>
</div>

  <div class="text-center text-white position-absolute top-0 w-100 mt-5">
    <h1><span style="color: #74b9ff; font-size: 60px;">CRT</span> <strong>Marketplace</strong></h1>
    <p>Development of a Secure Web-Based Buy-and-Sell <br>Platform for CRT Students</p>
  </div><br><br>

  <div class="login-card mt-5">
    <div class="text-center mb-3">
      <h3>Welcome</h3>
      <p class="text-muted">Login or create a new account to continue</p>
    </div>

    <div class="d-flex mb-3">
      <button class="tab-btn active" id="loginTab">Login</button>
      <button class="tab-btn" id="signupTab">Sign Up</button>
    </div>

    <!-- Login Form -->
    <form id="loginForm">
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" placeholder="student@crt.edu" required>
      </div>
      <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" placeholder="Enter your password" required>
      </div>
      <button type="submit" class="btn-login w-100">Login</button>
    </form>

    <!-- Signup Form (Hidden by Default) -->
    <form id="signupForm" style="display: none;">
      <div class="mb-3">
        <label for="newEmail" class="form-label">Email</label>
        <input type="email" class="form-control" id="newEmail" placeholder="Enter your email" required>
      </div>
      <div class="mb-3">
        <label for="newPassword" class="form-label">Password</label>
        <input type="password" class="form-control" id="newPassword" placeholder="Create a password" required>
      </div>
      <button type="submit" class="btn-login w-100">Sign Up</button>
    </form>
    <a href="index.php" class="btn btn-outline-dark rounded-pill mt-3">⬅ View to Listings</a>
  </div>

  <script>
    const loginTab = document.getElementById('loginTab');
    const signupTab = document.getElementById('signupTab');
    const loginForm = document.getElementById('loginForm');
    const signupForm = document.getElementById('signupForm');

    loginTab.addEventListener('click', () => {
      loginTab.classList.add('active');
      signupTab.classList.remove('active');
      loginForm.style.display = 'block';
      signupForm.style.display = 'none';
    });

    signupTab.addEventListener('click', () => {
      signupTab.classList.add('active');
      loginTab.classList.remove('active');
      signupForm.style.display = 'block';
      loginForm.style.display = 'none';
    });
  </script>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/loader.js"></script>
</body>
</html>
