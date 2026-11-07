<!DOCTYPE html>
<head>
  <meta charset="UTF-8">
  <title>🎒 Campus Lost & Found</title>
  <link rel="stylesheet" href="css/index.css">
</head>
<body>

  <nav class="navbar">
    <div class="brand">
      <span class="logo-dot"></span>
      Campus Lost & Found
    </div>
    <span class="nav-tag">For students & staff</span>
  </nav>

  <section class="hero">
    <span class="eyebrow">🎒 Campus Lost & Found Portal</span>
    <h1>Lost something? <span>Found</span> something?<br>Let's get it back home.</h1>
    <p class="page-note">One shared board for everything lost and found on campus — report an item in seconds or browse what's already been turned in.</p>
  </section>

  <div class="feature-strip">
    <div class="feature">
      <div class="feature-icon">⚡</div>
      <div>
        <h4>Report in seconds</h4>
        <p>Add a photo, location, and description — done.</p>
      </div>
    </div>
    <div class="feature">
      <div class="feature-icon">🔍</div>
      <div>
        <h4>Searchable listings</h4>
        <p>Browse everything reported, filtered by status.</p>
      </div>
    </div>
    <div class="feature">
      <div class="feature-icon">✅</div>
      <div>
        <h4>Mark items resolved</h4>
        <p>Close the loop once an item finds its owner.</p>
      </div>
    </div>
  </div>

  <main class="page-content landing">
    <p class="landing-section-title">Choose how you'd like to continue</p>

    <div class="landing-options">
      <div class="landing-card">
        <div class="landing-icon">&#128100;</div>
        <h3>Student</h3>
        <p>Already have an account? Sign in to view and report items.</p>
        <a class="btn btn-block" href="student/login.php">Login</a>
      </div>

      <div class="landing-card">
        <div class="landing-icon">&#128221;</div>
        <h3>New Here?</h3>
        <p>Create a free account to get started in under a minute.</p>
        <a class="btn btn-secondary btn-block" href="student/signup.php">Register</a>
      </div>

      <div class="landing-card">
        <div class="landing-icon">&#128737;</div>
        <h3>Admin / Operator</h3>
        <p>Manage listings, users, and resolve reports.</p>
        <a class="btn btn-secondary btn-block" href="admin/adminloginpage.php">Admin Login</a>
      </div>
    </div>
  </main>

  <footer class="site-footer">
    <p>&copy; Campus Lost & Found Portal <?php echo date("Y"); ?></p>
  </footer>

</body>
</html>
