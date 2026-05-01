<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campus Event Management | URS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Montserrat', sans-serif; margin:0; padding:0; background-color: #f4f7f6; }
    
    /* Transparent Navbar with a dark gradient for text legibility over hero images */
    .navbar {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 30px 60px; 
      box-sizing: border-box;
      z-index: 10;
      background: linear-gradient(to bottom, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0) 100%);
    }

    .brand { display: flex; align-items: center; gap: 15px; color: white; }
    .logo-img { width: 55px; height: 55px; object-fit: contain; }
    
    .brand-text h2 { margin: 0; font-size: 1.3rem; font-weight: 800; letter-spacing: 1.5px; line-height: 1; }
    .brand-text p { margin: 5px 0 0 0; font-size: 0.75rem; font-style: italic; opacity: 0.9; letter-spacing: 0.5px; }

    .nav-links { display: flex; gap: 15px; align-items: center; }

    /* HERO SECTION: Full-screen background with overlay */
    .hero {
      height: 100vh;
      background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), url('web.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 0 20px;
    }

    .hero h1 { 
      font-size: 3.8rem; 
      margin-bottom: .5rem; 
      text-shadow: 2px 4px 15px rgba(0,0,0,0.6); 
      font-weight: 800; 
      line-height: 1.1;
      letter-spacing: -1px;
    }

    .hero p { 
      font-size: 1.4rem; 
      margin-top: 15px;
      opacity: 0.95; 
      max-width: 800px; 
      margin-left: auto; 
      margin-right: auto; 
      text-shadow: 1px 1px 5px rgba(0,0,0,0.5);
    }

    /* Button Styling */
    .btn {
      display: inline-block;
      padding: 12px 28px;
      border-radius: 50px; 
      font-size: 0.85rem;
      font-weight: 700;
      text-decoration: none;
      transition: all .3s ease;
      text-transform: uppercase;
      letter-spacing: 0.8px;
    }

    /* Primary: The bright green used in the ticket badge */
    .btn-primary { background: #5bee82; color: #05264e; border: 2px solid #5bee82; }
    .btn-primary:hover { 
        transform: translateY(-3px); 
        background: #4cd96f; 
        border-color: #4cd96f;
        box-shadow: 0 5px 15px rgba(91, 238, 130, 0.3);
    }

    .btn-secondary { border: 2px solid white; color: white; }
    .btn-secondary:hover { background: white; color: #112D4E; transform: translateY(-3px); }

    /* MOBILE RESPONSIVENESS */
    @media (max-width: 768px) {
        .navbar { flex-direction: column; gap: 20px; padding: 20px; text-align: center; }
        .brand { flex-direction: column; gap: 5px; }
        .hero h1 { font-size: 2.5rem; }
        .hero p { font-size: 1.1rem; }
    }
  </style>
</head>
<body>

  <nav class="navbar">
    <div class="brand">
      <img src="user/ursm.png" alt="URS Logo" class="logo-img"> 
        <h2>URS MORONG</h2>
        <p>Nurturing Tomorrow's Noblest</p>
      </div>
    </div>
    <div class="nav-links">
      <a href="user/login.php" class="btn btn-secondary">Student Login</a>
      <a href="user/register.php" class="btn btn-primary">Create Account</a>
    </div>
  </nav>

  <section class="hero">
    <div class="hero-content">
      <h1>CAMPUS EVENT<br>MANAGEMENT SYSTEM</h1>
      <p>Explore, Register, and Experience URS Events Easily</p>
    </div>
  </section>

</body>
</html>