<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>NepShop - Your Online Store</title>
  <link rel="stylesheet" href="css/index.css">
</head>
<body>

  <div class="page-wrapper">

    <!-- Navigation Bar -->
    <header>
      <div class="logo">NepShop</div>
      <nav>
        <a href="#">Home</a>
        <a href="#">About</a>
        <a href="#">Contact</a>
      </nav>
      

      <!-- Dark Mode Toggle Button -->
      <button class="dark-mode-toggle" aria-label="Toggle Dark Mode" title="Toggle Dark Mode">
        🌙
      </button>

      <!-- User Icon Button -->
      <button class="user-icon-button" aria-label="User Account">
        👤
      </button>
    </header>

    <!-- Main Content -->
<!-- Main Content -->
<main class="main-content" style="font-family: 'Poppins', sans-serif;">

  <!-- Hero / Welcome Section -->
  <section class="welcome-section" 
    style="background: linear-gradient(135deg, #8e2de2, #4a00e0); 
           color: white; 
           padding: 50px 15px 40px; 
           text-align: center; 
           position: relative;">
           
    <h2 style="font-size: 1.8rem; margin-bottom: 6px; position: relative;">
      Welcome to NepShop
      <span style="display: block; height: 1px; width: 70px; background: white; margin: 12px auto 0; border-radius: 4px;"></span>
    </h2>

    <p style="font-size: 0.95rem; max-width: 550px; margin: 12px auto; line-height: 1.45;">
      Discover the best deals on fashion, electronics, and more. Shop smart and enjoy a seamless online shopping experience with NepShop.
    </p>



  </section>

  <!-- Info Section Cards -->
  <div class="info-sections" 
       style="display: flex; flex-wrap: wrap; justify-content: center; gap: 15px; 
              padding: 30px 15px; max-width: 900px; margin: auto;">
              
    <!-- About Card -->
    <section id="about" class="info-box" 
             style="background: white; padding: 18px; border-radius: 10px; 
                    box-shadow: 0 4px 12px rgba(0,0,0,0.06); 
                    flex: 1 1 260px; transition: transform 0.3s, box-shadow 0.3s;">
      <h3 style="color: #4a00e0; font-size: 1.1rem; margin-bottom: 8px;">🛍️ About NepShop</h3>
      <p style="color: #444; line-height: 1.4; font-size: 0.85rem;">
        NepShop is your trusted online store for clothing, shoes, gadgets, and accessories. We bring quality products at affordable prices, making shopping easier and more reliable.
      </p>
    </section>

    <!-- Contact Card -->
    <section id="contact" class="info-box" 
             style="background: white; padding: 18px; border-radius: 10px; 
                    box-shadow: 0 4px 12px rgba(0,0,0,0.06); 
                    flex: 1 1 260px; transition: transform 0.3s, box-shadow 0.3s;">
      <h3 style="color: #4a00e0; font-size: 1.1rem; margin-bottom: 8px;">📞 Contact Us</h3>
      <p style="color: #444; margin-bottom: 8px; line-height: 1.4; font-size: 0.85rem;">
        Need help with orders, returns, or products? Reach out to our support team for quick assistance.
      </p>
      <ul style="list-style: none; padding-left: 0; color: #555; line-height: 1.6; font-size: 0.85rem;">
        <li><i class="fas fa-envelope"></i> support@nepshop.com</li>
        <li><i class="fab fa-facebook"></i> fb.com/nepshop</li>
        <li><i class="fab fa-instagram"></i> @nepshop</li>
      </ul>
    </section>
  </div>
</main>



    <!-- Footer -->
    <footer>
      <p>© 2025 NepShop. All Rights Reserved.</p>
      
        
      </div>
    </footer>

  </div>
  
  <!-- Authentication Popup Modal -->
<div id="authModal" class="modal">
  <div class="modal-content">
    <span class="close-btn" id="closeModal">&times;</span>

    <!-- Tabs -->
    <div class="tabs">
      <button class="tab-link active" id="loginTab">Login</button>
      <button class="tab-link" id="signupTab">Signup</button>
    </div>

  <!-- Login Form --><!-- Login Form -->
<div id="loginForm" class="form-section active" style="width: 280px; font-family: Arial, sans-serif;">
  <h2>Login</h2>
  
  <form action="user/login.php" method="POST">
    <input type="email" name="email" placeholder="Email" required 
           style="width: 100%; padding: 8px; box-sizing: border-box; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
    
    <div style="position: relative; width: 100%;">
      <input type="password" name="password" id="loginPassword" placeholder="Password" required 
             style="width: 100%; padding: 8px 30px 8px 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px;">
      <span id="togglePassword" 
            style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); cursor: pointer; user-select: none; font-size: 18px;">
        🙈
      </span>
    </div>

    <button type="submit" style="margin-top: 15px; width: 100%; padding: 10px; border-radius: 4px; border:none; background-color: #007bff; color: white; cursor: pointer;">
      Login
    </button>
  </form>
</div>


<!-- Signup Form -->
<div id="signupForm" class="form-section">
  <h2>Signup</h2>
  
  <!-- Added form wrapper -->
   <form action="user/signup.php" method="POST">
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    
    <!-- Default role will be set in PHP as 0 (user) -->
    <button type="submit">Signup</button>
  </form>
</div>


<script>
  
</script>



   <!-- Linking the JS file -->
   <script src="js/index.js"></script>
  </body>
  </html>

